<?php

namespace App\Livewire;

use App\Models\BillingProfile;
use App\Models\Lead;
use App\Models\PaymentRestriction;
use App\Models\User;
use App\Services\Lead\LeadsServiceInterface;
use App\Services\Verification\CompanyVerificationServiceInterface;
use App\Traits\AuthUser;
use Illuminate\View\View;
use Livewire\Component;

class LockedLeadsTable extends Component
{
    use AuthUser;

    public ?User $billingProfileFor        = null;
    public array $billingProfileFields     = [];
    public bool  $billingProfileAutofilled = false;
    public int   $leadId                   = 0;

    public array $billingProfileFieldsOrder = [
        ['entity_type', 'Entity Type'],
        ['registration_number', 'Registration Number (CIF)'],
        ['vat_number', 'VAT Number (CUI)'],
        ['company_name', 'Company Name'],
        ['legal_representative', 'Legal Representative'],
        ['vat_payer', 'VAT Payer'],
        ['iban', 'IBAN'],
        ['bank_name', 'Bank Name'],
        ['full_address', 'Full Address'],
        ['phone', 'Phone'],
        ['post_code', 'Post Code'],
        ['caen', 'CAEN'],
        ['address', 'Address'],
        ['state', 'State'],
        ['city', 'City'],
        ['country', 'Country'],
    ];

    public function openBillingProfileModal(User $user, int $leadId): void
    {
        $this->billingProfileFor = $user;
        $this->leadId            = $leadId;

        if ($user->billingProfile) {
            $this->billingProfileFields = $user->billingProfile->toArray();
            unset($this->billingProfileFields['id'], $this->billingProfileFields['created_at'], $this->billingProfileFields['updated_at']);
        } else {
            $this->resetBillingProfileFields();
        }

        $this->billingProfileAutofilled = false;
    }


    public function resetBillingProfileFields(): void
    {
        $this->billingProfileFields     = [
            'entity_type'          => '',
            'registration_number'  => '',
            'vat_number'           => '',
            'company_name'         => '',
            'legal_representative' => '',
            'vat_payer'            => '',
            'iban'                 => '',
            'bank_name'            => '',
            'full_address'         => '',
            'phone'                => '',
            'post_code'            => '',
            'caen'                 => '',
            'address'              => '',
            'state'                => '',
            'city'                 => '',
            'country'              => '',
        ];
        $this->billingProfileAutofilled = false;
    }

    public function autofillBillingProfile(CompanyVerificationServiceInterface $verifier): void
    {
        $cui = $this->billingProfileFields['vat_number'];
        try {
            $data = $verifier->getAnafData($this->billingProfileFor, $cui);
            foreach ($this->billingProfileFields as $key => $_) {
                if (isset($data[$key])) {
                    $this->billingProfileFields[$key] = $data[$key];
                }
            }
            $this->billingProfileAutofilled = true;
        } catch (\Throwable $e) {

            $fields['user_id']              = $this->billingProfileFor->id;
            $fields['vat_number']           = $cui;
            $fields['entity_type']          = 'company';
            $fields['company_name']         = $this->billingProfileFor->company->name ?? '';
            $fields['legal_representative'] = $this->billingProfileFor->getFullName();

            BillingProfile::create($fields);
            $this->closeBillingProfileModal();

            $this->dispatch('notify', type: 'error', message: 'Autofill failed: ' . $e->getMessage());

            $lead = Lead::find($this->leadId);

            $this->redirectRoute('lead.checkout', ['lead' => $lead]);
        }
    }

    public function saveBillingProfile(): void
    {
        $fields            = $this->billingProfileFields;
        $fields['user_id'] = $this->billingProfileFor->id;

        BillingProfile::create($fields);

        $this->closeBillingProfileModal();
        $lead = Lead::find($this->leadId);

        $this->redirectRoute('lead.checkout', ['lead' => $lead]);
    }

    public function updateBillingProfile(): void
    {
        $user              = $this->billingProfileFor;
        $fields            = $this->billingProfileFields;
        $fields['user_id'] = $user->id;

        $billingProfile = $user->billingProfile;

        if ($billingProfile) {
            $billingProfile->update($fields);
            $this->dispatch('notify', type: 'success', message: 'Billing profile updated.');
        } else {
            BillingProfile::create($fields);
            $this->dispatch('notify', type: 'success', message: 'Billing profile created.');
        }

        $this->closeBillingProfileModal();
    }


    public function closeBillingProfileModal(): void
    {
        $this->billingProfileFor = null;
        $this->resetBillingProfileFields();
    }

    public function render(LeadsServiceInterface $service): View
    {
        $company        = $this->authUserCompany();
        $user           = $this->authUser();
        $billingProfile = $user->billingProfile;

        return view(
            'livewire.locked-leads-table',
            [
                'billingProfile' => $billingProfile,
                'user'           => $user,
                'company'        => $company,
                'leads'          => $service->getLeadsByStatus($company, 'locked'),
            ]
        );
    }
}
