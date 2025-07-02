<?php

namespace App\Dto\Invoice\Partials;

class ProductDto
{
    public string $name;
    public string $code;
    public string $description;
    public string $price;
    public string $measuringUnit;
    public string $vatName;
    public string $vatPercentage;
    public string $vatIncluded;
    public string $quantity;
    public string $productType;
    public string $management;
}
