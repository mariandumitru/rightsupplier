<?php

namespace App\Http\Requests;

use App\Models\Category;
use App\Models\Company;
use App\Models\Subcategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOfferingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_id'          => ['nullable', 'integer', Rule::exists(Company::class, 'id')],
            'category_id'         => ['required', 'integer', Rule::exists(Category::class, 'id')],
            'subcategories_ids'   => ['nullable', 'array'],
            'subcategories_ids.*' => ['required_with:subcategories_ids', 'integer', Rule::exists(Subcategory::class, 'id')],
            'keyword'             => ['nullable', 'string'],
        ];
    }
}
