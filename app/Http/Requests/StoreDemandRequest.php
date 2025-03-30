<?php

namespace App\Http\Requests;

use App\Models\Category;
use App\Models\Company;
use App\Models\Subcategory;
use App\Services\Demand\DemandServiceInterface;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDemandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_id'      => ['nullable', 'integer', Rule::exists(Company::class, 'id')],
            'category_id'     => ['required', 'integer', Rule::exists(Category::class, 'id')],
            'subcategory_id'  => ['required', 'integer', Rule::exists(Subcategory::class, 'id')],
            'description'     => ['nullable', 'string'],
            'quantity'        => ['nullable', 'integer'],
            'budget'          => ['nullable', 'integer'],
            'certifications'  => ['nullable', 'string'],
            'specifications'  => ['nullable', 'string'],
            'urgency_level'   => ['nullable', 'string', Rule::in(DemandServiceInterface::URGENCIES)],
            'order_frequency' => ['nullable', 'string', Rule::in(DemandServiceInterface::ORDER_FREQUENCIES)],
            'keyword'         => ['nullable', 'string'],
        ];
    }
}
