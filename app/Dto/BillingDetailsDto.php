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
        $this->cui          = $this->data['cui'];
        $this->company_name = $this->data['company_name'];
        $this->full_address = $this->data['full_address'];
        $this->phone        = $this->data['phone'];
        $this->post_code    = $this->data['post_code'];
        $this->reg_com      = $this->data['reg_com'];
        $this->caen         = $this->data['caen'];
        $this->iban         = $this->data['iban'];
        $this->email        = $this->data['email'];
        $this->contact      = $this->data['contact'];
        $this->vatPayer     = $this->data['vatPayer'];
        $this->address      = $this->data['address'];
        $this->state        = $this->data['state'];
        $this->city         = $this->data['city'];
        $this->country      = $this->data['country'];
    }
}
