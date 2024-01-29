<?php

namespace App\Http\Requests;

use App\Models\Category;
use App\Models\Company;
use App\Models\Subcategory;
use App\Services\Company\CompanyServiceInterface;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreDemandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'category_id'          => ['required', 'integer', Rule::exists(Category::class, 'id')],
            'company_id'          => ['required', 'integer', Rule::exists(Company::class, 'id')],
            'subcategory_id'       => ['required', 'integer', Rule::exists(Subcategory::class, 'id')],
            'description'          => ['required', 'string'],
            'quantity'             => ['nullable', 'integer'],
            'establishment_status' => ['string', Rule::in(CompanyServiceInterface::ESTABLISHMENT_STATUSES)],
        ];
    }
}
