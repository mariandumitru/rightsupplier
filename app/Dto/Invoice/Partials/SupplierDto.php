<?php

namespace App\Dto\Invoice\Partials;

use App\Dto\BillingDetailsDto;

class SupplierDto
{
    public string $cif;
    public string $name;
    public string $rc; //	Numar Registru Comert
    public string $code; //	Cod client
    public string $address;
    public string $state;
    public string $city;
    public string $country;
    public string $iban;
    public string $bank;
    public string $email;
    public string $phone;
    public string $contact;
    public bool   $vatPayer;
    public bool   $save; //	Sa schimbe sau nu datele clientului, ia valorile 0 sau 1. Valoarea implicita este 0
    public bool   $autocomplete; //	Daca este completat parametrul "cif" cu o firma din Romania, datele se preiau automat, ia valorile 0 sau 1. Valoarea implicita este 0

    public function __construct(private ?BillingDetailsDto $billingDetailsDto = null)
    {
        $this->cif          = $this->billingDetailsDto?->cui ?? '';
        $this->name         = $this->billingDetailsDto?->company_name ?? '';
        $this->rc           = $this->billingDetailsDto?->reg_com ?? '';
        $this->code         = '';
        $this->address      = $this->billingDetailsDto?->address ?? '';
        $this->state        = $this->billingDetailsDto?->state ?? '';
        $this->city         = $this->billingDetailsDto?->city ?? '';
        $this->country      = $this->billingDetailsDto?->country ?? 'Romania';
        $this->iban         = $this->billingDetailsDto?->iban ?? '';
        $this->bank         = '';
        $this->email        = $this->billingDetailsDto?->email ?? '';
        $this->phone        = $this->billingDetailsDto?->phone ?? '';
        $this->contact      = $this->billingDetailsDto?->contact ?? '';
        $this->vatPayer     = $this->billingDetailsDto?->vatPayer;
        $this->save         = true;
        $this->autocomplete = true;
    }

    public function toArray(): array
    {
        return [
            'cif'          => $this->cif,
            'name'         => $this->name,
            'rc'           => $this->rc,
            'code'         => $this->code,
            'address'      => $this->address,
            'state'        => $this->state,
            'city'         => $this->city,
            'country'      => $this->country,
            'iban'         => $this->iban,
            'bank'         => $this->bank,
            'email'        => $this->email,
            'phone'        => $this->phone,
            'contact'      => $this->contact,
            'vatPayer'     => (int) $this->vatPayer,
            'save'         => (int) $this->save,
            'autocomplete' => (int) $this->autocomplete,
        ];
    }
}
