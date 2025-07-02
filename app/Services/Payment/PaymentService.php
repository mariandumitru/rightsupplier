<?php

namespace App\Services\Payment;

use App\Models\Company;
use App\Models\User;
use App\Services\Credit\CreditServiceInterface;
use App\Services\File\FileServiceInterface;
use App\Services\Lead\LeadsServiceInterface;
use App\Services\Purchase\PurchaseServiceInterface;
use App\Services\Stripe\StripeService;
use App\Traits\AuthUser;
use Exception;
use Stripe\BillingPortal\Session;
use Stripe\Exception\ApiErrorException;
use Stripe\PaymentIntent;
use Stripe\PaymentMethod;

class PaymentService extends StripeService implements PaymentServiceInterface
{
    use AuthUser;

    public function __construct(
        private readonly LeadsServiceInterface    $leadsService,
        private readonly FileServiceInterface     $fileService,
        private readonly PurchaseServiceInterface $purchaseService,
        private readonly CreditServiceInterface   $creditService,
    )
    {
        parent::__construct();
    }

    use AuthUser;

    /**
     * @throws ApiErrorException
     */
    public function createPaymentIntent(array $validated): PaymentIntent
    {
        $user           = $this->authUser();
        $stripeCustomer = $this->createStripeCustomer($user);

        return $this->createIntent($stripeCustomer, $validated);
    }

    public function addCredits(Company $company, int $amount): void
    {
        $company->update(['credits' => $company->credits + $amount]);
    }

    public function getCreditsAmount(int $price): int
    {
        return self::PRICE_CREDITS_MAP[$price];
    }

    /**
     * @throws ApiErrorException
     */
    public function retrievePaymentIntent(string $intentId): PaymentIntent
    {
        return $this->stripeClient->paymentIntents->retrieve($intentId);
    }

    /**
     * @throws ApiErrorException
     */
    public function retrievePaymentMethod(string $id): PaymentMethod
    {
        return $this->stripeClient->paymentMethods->retrieve($id);
    }

    /**
     * @throws ApiErrorException
     * @throws Exception
     */
    public function createInvoice(User $user, PaymentIntent $paymentIntent, string $productName): void
    {
        $product = $this->stripeClient
            ->products
            ->create(
                [
                    'name' => $productName . '-test',
                ]
            );

        $price = $this->stripeClient
            ->prices
            ->create(
                [
                    'product'     => $product->id,
                    'unit_amount' => $paymentIntent->amount,
                    'currency'    => 'eur',
                ]
            );

        $invoice = $this->stripeClient
            ->invoices
            ->create(
                [
                    'customer'          => $user->stripe_id,
                    'auto_advance'      => false,
                    'collection_method' => 'charge_automatically',
                    'currency'          => 'eur',
                ]
            );

        $this->stripeClient
            ->invoiceItems
            ->create(
                [
                    'customer' => $user->stripe_id,
                    'price'    => $price->id,
                    'invoice'  => $invoice->id,
                ]
            );

        $finalizedInvoice = $this->stripeClient
            ->invoices
            ->finalizeInvoice($invoice->id, []);

    }

    public function createPortalSession(User $user): Session
    {
        return $this->stripeClient->billingPortal->sessions->create(
            [
                'customer'   => $user->stripe_id,
                'return_url' => route('pages.dashboard'),
            ]
        );
    }

    public function executePayment(array $validated): array
    {
        $paymentIntent = $this->createPaymentIntent($validated);

        switch ($paymentIntent->status) {
            case PaymentIntent::STATUS_REQUIRES_ACTION:
                session()->flash('trigger_3d_secure', $paymentIntent->client_secret);

                if ($validated['purchase_type'] === 'leads') {
                    return [
                        'route'   => 'lead.checkout',
                        'params'  => ['leadId' => $validated['lead_id']],
                        'with'    => 'price',
                        'message' => 'Payment intent needs additional action to be finished.',
                    ];
                }

                if ($validated['purchase_type'] === 'credits') {
                    $price = $validated['price'];

                    return [
                        'route'   => sprintf('credits.checkout-%s', $price),
                        'with'    => 'price',
                        'message' => $price,
                    ];
                }
            case PaymentIntent::STATUS_SUCCEEDED:
                $this->retrievePaymentMethod($paymentIntent->payment_method);
                if ($validated['purchase_type'] === 'leads') {
                    $this->leadsService->updateStatus($validated['lead_id']);
                    $this->purchaseService->create($validated);

                    //$this->fileService->generateInvoicePdf($paymentIntent, $paymentMethod);

                    $route = 'leads.unlocked.index';

                    if (!$this->authUser()->billingProfile()->exists()) {
                        $route = 'billing-profile.create';
                    }

                    return [
                        'route'   => $route,
                        'params'  => [],
                        'with'    => 'success',
                        'message' => 'Credits purchased successfully.',
                    ];
                }

                if ($validated['purchase_type'] === 'credits') {
                    $price  = $validated['price'];
                    $amount = $this->creditService->getCreditsAmount($price);
                    $this->creditService->addCredits($this->authUserCompany(), $amount);

                    //$this->fileService->generateInvoicePdf($paymentIntent, $paymentMethod);

                    return [
                        'route'   => 'leads.unlocked.index',
                        'with'    => 'success',
                        'message' => 'Credits purchased successfully.',
                    ];
                }

                return [
                    'route'   => 'leads.unlocked.index',
                    'with'    => 'success',
                    'message' => 'Payment made successfully.',
                ];

            default:
                return [
                    'route'   => 'payment.failed',
                    'with'    => 'error',
                    'message' => 'Unable to execute payment.',
                ];
        }
    }

    /**
     * @throws Exception
     */
    public function finishLeadPayment(string $paymentIntentId, int $leadId): array
    {
        $paymentIntent = $this->retrievePaymentIntent($paymentIntentId);

        if ($paymentIntent->status === PaymentIntent::STATUS_SUCCEEDED) {
            $this->leadsService->updateStatus($leadId);
            $paymentMethod = $this->retrievePaymentMethod($paymentIntent->payment_method);

            //$this->fileService->generateInvoicePdf($paymentIntent, $paymentMethod);

            return [
                'route'   => 'leads.unlocked.index',
                'with'    => 'success',
                'message' => 'Payment successful and leads updated.',
            ];
        }

        return [
            'route'   => 'process-payment.fail',
            'with'    => 'error',
            'message' => 'Payment failed or requires additional action.',
        ];
    }

    /**
     * @throws ApiErrorException
     */
    public function finishCreditPayment(string $paymentIntentId, int $price): array
    {
        $paymentIntent = $this->retrievePaymentIntent($paymentIntentId);

        if ($paymentIntent->status === PaymentIntent::STATUS_SUCCEEDED) {
            $company = $this->authUserCompany();
            $amount  = $this->getCreditsAmount($price);
            $this->creditService->addCredits($company, $amount);
            $this->retrievePaymentMethod($paymentIntent->payment_method);

            //$this->fileService->generateInvoicePdf($paymentIntent, $paymentMethod);

            return [
                'route'   => 'leads.locked.index',
                'with'    => 'success',
                'message' => 'Credits purchased successfully.',
            ];
        }

        return [
            'route'   => 'process-payment.fail',
            'with'    => 'error',
            'message' => 'Payment failed or requires additional action.',
        ];
    }

    /**
     * @throws ApiErrorException
     */
    private function createIntent(User $stripeCustomer, array $validated): PaymentIntent
    {
        $description = $validated['purchase_type'] === 'credits' ?
            $this->creditService->getPurchasedCreditPack($validated['price']) :
            $this->leadsService->getPurchasedLeadType($validated['price']);

        return $this->stripeClient->paymentIntents->create(
            [
                'customer'            => $stripeCustomer->stripe_id,
                'amount'              => $validated['price'] * 100, // in cents
                'currency'            => 'eur',
                'payment_method'      => $validated['payment_method'],
                'confirm'             => true,
                'confirmation_method' => 'automatic',
                'return_url'          => route('payment.complete'),
                'receipt_email'       => $stripeCustomer->email,
                'description'         => $description,
                'metadata'            => $description === 'Lead purchase' ? ['lead_id' => $validated['lead_id']] : [],
            ]
        );
    }
}
