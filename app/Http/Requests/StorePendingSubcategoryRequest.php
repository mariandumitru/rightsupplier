<?php

namespace App\Http\Requests;

use App\Models\Company;
use App\Models\Subcategory;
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
            'company_id'  => ['required', 'integer', Rule::exists(Company::class, 'id')],
            'name'        => ['required', 'string', 'min:2', Rule::unique(Subcategory::class, 'name')],
            'description' => ['nullable', 'string'],
            'type'        => ['required', 'string', Rule::in(['demand', 'offer'])],
        ];
    }
}
