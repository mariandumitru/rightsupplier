<?php

namespace App\Dto\Invoice\Partials;

class ProductDto
{
    public string $name;
    public string $code;
    public string $description;
    public string $measuringUnit;
    public string $active;
    public string $group;
    public string $hasSgr;
    public string $image;
    public string $productType;
    public string $price;
    public string $currency;
    public string $vatName;
    public string $vatPercentage;
    public string $vatIncluded;

    public function __construct(private array $data)
    {
        $this->name          = $this->data["name"];
        $this->code          = $this->data["code"] ?? '';
        $this->description   = $this->data["description"] ?? '';
        $this->measuringUnit = $this->data["measuringUnit"] ?? '';
        $this->active        = $this->data["active"] ?? '';
        $this->group         = $this->data["group"] ?? '';
        $this->hasSgr        = $this->data["hasSgr"] ?? '';
        $this->image         = $this->data["image"] ?? '';
        $this->productType   = $this->data["productType"] ?? '';
        $this->price         = $this->data["price"] ?? '';
        $this->currency      = $this->data["currency"] ?? '';
        $this->vatName       = $this->data["vatName"] ?? '';
        $this->vatPercentage = $this->data["vatPercentage"] ?? '';
        $this->vatIncluded   = $this->data["vatIncluded"] ?? '';
    }

    public function toArray(): array
    {
        return [
            'name'          => $this->name,
            'code'          => $this->code,
            'description'   => $this->description,
            'measuringUnit' => $this->measuringUnit,
            'active'        => $this->active,
            'group'         => $this->group,
            'hasSgr'        => $this->hasSgr,
            'image'         => $this->image,
            'productType'   => $this->productType,
            'price'         => $this->price,
            'currency'      => $this->currency,
            'vatName'       => $this->vatName,
            'vatPercentage' => $this->vatPercentage,
            'vatIncluded'   => $this->vatIncluded,
        ];
    }
}



