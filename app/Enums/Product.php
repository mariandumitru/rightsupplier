<?php

namespace App\Enums;

enum Product: string
{
    case GROWTH_PACK = "Growth Pack";
    case Pro_Pack = "Pro Pack";
    case Starter_Pack = "Starter Pack";
    case LEAD_1_3 = "Lead 1-3";
    case Lead_4_6 = "Lead 4-6";
    case Lead_7_10 = "Lead 7-10";
    case Lead_OVER_10 = "Lead 10+";

    case Credits = "Credits";
    case Lead = "Lead";

    public static function allValues(): array
    {
        return [
            self::GROWTH_PACK->value,
            self::Pro_Pack->value,
            self::Starter_Pack->value,
            self::LEAD_1_3->value,
            self::Lead_4_6->value,
            self::Lead_7_10->value,
            self::Lead_OVER_10->value,
        ];
    }

    public static function getProductDetails(array $data): array
    {
        return match ($data['product_type']) {
            self::GROWTH_PACK->value => self::getGrowthPack($data),
            self::Pro_Pack->value => self::getProPack($data),
            self::Starter_Pack->value => self::getStarterPack($data),
            self::LEAD_1_3->value => self::getLeadOneThree($data),
            self::Lead_4_6->value => self::getLeadFourSix($data),
            self::Lead_7_10->value => self::getLeadSevenTen($data),
            self::Lead_OVER_10->value => self::getLeadOverTen($data),
            default => [],
        };
    }

    public static function getLeadTypeByPrice(int $price): string
    {
        return match ($price) {
            LeadPrice::Tier1->value => self::LEAD_1_3->value,
            LeadPrice::Tier2->value => self::Lead_4_6->value,
            LeadPrice::Tier3->value => self::Lead_7_10->value,
            LeadPrice::Tier4->value => self::Lead_OVER_10->value,
        };
    }

    private static function getStarterPack(array $data): array
    {
        return [
            "name"          => "Starter Pack",
            "code"          => "rs_starter",
            "description"   => "Pachet credite Starter (50 credite)",
            "measuringUnit" => "buc",
            "active"        => "1",
            "group"         => null,
            "hasSgr"        => 0,
            "image"         => "",
            "productType"   => "-",
            "price"         => (float) $data["price"],
            "currency"      => $data["currency"],
            "vatName"       => null,
            "vatPercentage" => 0,
            "vatIncluded"   => false,
        ];
    }

    private static function getGrowthPack(array $data): array
    {
        return [
            "name"          => "Growth Pack",
            "code"          => "rs_growth",
            "description"   => "Pachet credite Growth (100 credite)",
            "measuringUnit" => "buc",
            "active"        => "1",
            "group"         => null,
            "hasSgr"        => 0,
            "image"         => "",
            "productType"   => "-",
            "price"         => (float) $data["price"],
            "currency"      => $data["currency"],
            "vatName"       => null,
            "vatPercentage" => 0,
            "vatIncluded"   => false,
        ];
    }

    private static function getProPack(array $data): array
    {
        return [
            "name"          => "Pro Pack",
            "code"          => "rs_pro",
            "description"   => "Pachet credite Pro (500 credite)",
            "measuringUnit" => "buc",
            "active"        => "1",
            "group"         => null,
            "hasSgr"        => 0,
            "image"         => "",
            "productType"   => "-",
            "price"         => (float) $data["price"],
            "currency"      => $data["currency"],
            "vatName"       => null,
            "vatPercentage" => 0,
            "vatIncluded"   => false,
        ];
    }

    private static function getLeadOneThree(array $data): array
    {
        return [
            "name"          => "Lead 1-3",
            "code"          => "rs_1-3",
            "description"   => "Deblocare lead cu numari imperecheri cuprins intre 1 si 3",
            "measuringUnit" => "buc",
            "active"        => "1",
            "group"         => null,
            "hasSgr"        => 0,
            "image"         => "",
            "productType"   => "-",
            "price"         => (float) $data["price"],
            "currency"      => $data["currency"],
            "vatName"       => null,
            "vatPercentage" => 0,
            "vatIncluded"   => false,
        ];
    }

    private static function getLeadFourSix(array $data): array
    {
        return [
            "name"          => "Lead 4-6",
            "code"          => "rs_4-6",
            "description"   => "Deblocare lead cu numari imperecheri cuprins intre 4 si 6",
            "measuringUnit" => "buc",
            "active"        => "1",
            "group"         => null,
            "hasSgr"        => 0,
            "image"         => "",
            "productType"   => "-",
            "price"         => (float) $data["price"],
            "currency"      => $data["currency"],
            "vatName"       => null,
            "vatPercentage" => 0,
            "vatIncluded"   => false,
        ];
    }

    private static function getLeadSevenTen(array $data): array
    {
        return [
            "name"          => "Lead 7-10",
            "code"          => "rs_7-10",
            "description"   => "Deblocare lead cu numari imperecheri cuprins intre 7 si 10",
            "measuringUnit" => "buc",
            "active"        => "1",
            "group"         => null,
            "hasSgr"        => 0,
            "image"         => "",
            "productType"   => "-",
            "price"         => (float) $data["price"],
            "currency"      => $data["currency"],
            "vatName"       => null,
            "vatPercentage" => 0,
            "vatIncluded"   => false,
        ];
    }

    private static function getLeadOverTen(array $data): array
    {
        return [
            "name"          => "Lead 10+",
            "code"          => "rs_10+",
            "description"   => "Deblocare lead cu numari imperecheri mai mare decat 10",
            "measuringUnit" => "buc",
            "active"        => "1",
            "group"         => null,
            "hasSgr"        => 0,
            "image"         => "",
            "productType"   => "-",
            "price"         => (float) $data["price"],
            "currency"      => $data["currency"],
            "vatName"       => null,
            "vatPercentage" => 0,
            "vatIncluded"   => false,
        ];
    }
}
