<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientFromTempDemandsRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'unique:users'],
            'phone'       => ['nullable', 'numeric', 'min:9'],
            'phone_code'  => ['required_with:phone', 'string'],
            'country'     => ['nullable', 'string', 'max:256'],
            'city'        => ['nullable', 'string', 'max:256'],
            'state'       => ['nullable', 'string', 'max:256'],
            'address'     => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'website'     => ['nullable', 'string'],
            'locations'   => ['nullable', 'string'],
            'password'    => ['required', 'confirmed', 'regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@()$%^&*=_{}[\]:;"\'|\\<>,.\/~`±§+-]).{8,30}$/'],
        ];
    }
}
