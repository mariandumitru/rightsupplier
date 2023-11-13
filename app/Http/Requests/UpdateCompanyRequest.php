<?php

namespace App\Http\Requests;

use App\Models\Company;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && !is_null(Auth::user()->company);
    }

    public function rules(): array
    {
        $user    = Auth::user();
        $company = $user->company;

        return [
            'company_id'  => ['required', 'integer', Rule::exists(Company::class, 'id')],
            'name'        => ['nullable', 'string', Rule::unique('companies')->ignore($company)],
            'email'       => ['nullable', 'email', Rule::unique('companies', 'name')->ignore($company->email)],
            'phone'       => ['nullable', 'regex:/^([0-9\s\-\+\(\)]*)$/', 'min:10'],
            'country'     => ['nullable', 'string', 'max:256'],
            'city'        => ['nullable', 'string', 'max:256'],
            'state'       => ['nullable', 'string', 'max:256'],
            'address'     => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'website'     => ['nullable', 'url'],
            'tax_id'      => ['nullable', 'string', 'min:8', 'max:10'],
            'vat_id'      => ['nullable', 'string'],
            'mcc'         => ['nullable', 'string'],
        ];
    }
}
