<?php

namespace App\Dto;

class BillingDetailsDto
{
    public ?string $cui          = null;
    public ?string $company_name = null;
    public ?string $full_address = null;
    public ?string $phone        = null;
    public ?string $post_code    = null;
    public ?string $reg_com      = null;
    public ?string $caen         = null;
    public ?string $iban         = null;
    public ?string $email        = null;
    public ?string $contact      = null;
    public bool    $vatPayer     = false;
    public ?string $address      = null;
    public ?string $state        = null;
    public ?string $city         = null;
    public ?string $country      = null;

    public function __construct(private array $data)
    {
        $data         = $this->data['found'];
        $generalData  = $data['date_generale'];
        $supplierData = $data['supplier'];
        $vatData      = $data['inregistrare_scop_Tva'];
        $addressData  = $data['adresa_sediu_social'];

        $this->cui          = $generalData["cui"] ?? null;
        $this->company_name = $generalData["denumire"] ?? null;
        $this->full_address = $generalData["adresa"] ?? null;
        $this->post_code    = $generalData["codPostal"] ?? null;
        $this->reg_com      = $generalData["nrRegCom"] ?? null;
        $this->caen         = $generalData["cod_CAEN"] ?? null;
        $this->iban         = $generalData["iban"] ?? null;

        $this->phone   = $supplierData["phone"] ?? null;
        $this->email   = $supplierData["email"] ?? null;
        $this->contact = $supplierData["contact"] ?? null;

        $this->vatPayer = $vatData['scpTVA'];

        $this->country = 'Romania';
        $this->city    = $addressData['sdenumire_Localitate'];
        $this->state   = $addressData['sdenumire_Judet'] ?? null;
        $this->address = sprintf('%s, %s', $addressData['sdenumire_Strada'], $addressData['snumar_Strada'] ?? '');
    }
}
