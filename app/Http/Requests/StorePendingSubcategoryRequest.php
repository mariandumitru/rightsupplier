<?php

namespace App\Http\Requests;

use App\Models\Category;
use App\Models\Company;
use App\Models\Subcategory;
use App\Services\Demand\DemandServiceInterface;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StorePendingSubcategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'company_id'      => ['required', 'integer', Rule::exists(Company::class, 'id')],
            'category_id'     => ['required', 'integer', Rule::exists(Category::class, 'id')],
            'name'            => ['required', 'string', 'min:2', Rule::unique(Subcategory::class)],
            'description'     => ['nullable', 'string'],
            'type'            => ['required', 'string', Rule::in(['demand', 'offer'])],
            'quantity'        => ['required_if:type,demand', 'integer'],
            'budget'          => ['required_if:type,demand'],
            'certifications'  => ['nullable', 'string'],
            'specifications'  => ['nullable', 'string'],
            'urgency_level'   => ['required_if:type,demand', Rule::in(DemandServiceInterface::URGENCIES)],
            'order_frequency' => ['required_if:type,demand', Rule::in(DemandServiceInterface::ORDER_FREQUENCIES)],
        ];
    }
}
