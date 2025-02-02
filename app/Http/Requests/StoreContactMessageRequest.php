<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'full_name'            => ['required', 'string'],
            'company'              => ['nullable', 'string'],
            'email'                => ['required', 'email'],
            'subject'              => ['required', 'string'],
            'message'              => ['required', 'string'],
            'favourite_restaurant' => ['nullable', 'string'], //keep it for bots as honeypot, do not store messages with this input filled
        ];
    }
}
