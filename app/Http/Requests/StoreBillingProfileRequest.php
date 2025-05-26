<?php

namespace App\Http\Requests;

use App\Enums\EntityType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreBillingProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'entity_type'          => ['required', 'string', Rule::in(EntityType::all())],
            'registration_number'  => ['nullable', 'string'],
            'vat_number'           => ['nullable', 'string'],
            'company_name'         => ['nullable', 'string'],
            'legal_representative' => ['nullable', 'string'],
            'iban'                 => ['nullable', 'string'],
            'bank_name'            => ['nullable', 'string'],
            'checkout_route'       => ['nullable', 'string'],
        ];
    }
}
