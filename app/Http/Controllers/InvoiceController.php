<?php

namespace App\Http\Controllers;

use App\Dto\Invoice\ResponseInvoiceDto;
use App\Enums\Currency;
use App\Enums\Product;
use App\Http\Requests\CallInvoicingToolRequest;
use App\Models\BillingProfile;
use App\Models\User;
use App\Services\Invoice\InvoicingServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    use AuthUser;

    public function index(): View
    {
        $invoices = $this->authUser()->getMedia('invoices')->sortByDesc('created_at')->slice(0, 5);

        return view('invoices.index', ['invoices' => $invoices]);
    }

    public function createForSpv(): View
    {
        $suppliers    = User::role('seller')->with(['billingProfile'])->get();
        $productTypes = Product::cases();
        $currencies   = Currency::allValues();

        return view('admin.invoice.create', [
            'currencies'   => $currencies,
            'suppliers'    => $suppliers,
            'productTypes' => $productTypes,
        ]);
    }

    public function callOblioClient(InvoicingServiceInterface $invoicingService, CallInvoicingToolRequest $request): JsonResponse
    {
        $validated      = $request->validated();
        $billingProfile = BillingProfile::find($validated['billing_profile_id']);

        try {
            /** @var ResponseInvoiceDto $responseInvoiceDto */
            $responseInvoiceDto = $invoicingService->createInvoice($billingProfile, $validated);

            if ($responseInvoiceDto->status !== 200) {
                Log::error('OblioClient Error: ' . $responseInvoiceDto->statusMessage);

                return response()->json(['message' => $responseInvoiceDto->statusMessage], $responseInvoiceDto->status);
            }

            return response()->json(['message' => 'Invoice created successfully.']);
        } catch (\Exception $e) {
            Log::error('Invoice creation failed: ' . $e->getMessage());

            return response()->json(['message' => 'Invoice creation failed: ' . $e->getMessage()], 500);
        }
    }
}
