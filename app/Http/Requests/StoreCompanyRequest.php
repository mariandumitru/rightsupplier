<?php

namespace App\Http\Requests;

use App\Services\User\UserServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreCompanyRequest extends FormRequest
{
    use AuthUser;

    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        $required = $this->authUser()->hasRole(UserServiceInterface::ROLE_SELLER) ? 'required' : 'nullable';

        return [
            'name'        => [$required, 'string', 'max:256'],
            'email'       => ['required', 'email', 'unique:companies'],
            //'phone'       => ['required', 'regex:/^(?:\+|\b00)[1-9]\d{8,}$/'],
            'phone'       => ['required', 'integer', 'regex:/^[0-9]+$/', 'min:9'],
            'phone_code'  => ['required_with:phone', 'string'],
            'country'     => ['required', 'string', 'max:256'],
            'city'        => ['required', 'string', 'max:256'],
            'state'       => ['nullable', 'string', 'max:256'],
            'address'     => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'website'     => ['nullable', 'string'],
            'locations'   => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Phone number format is invalid. Add country prefix without parentheses, dashes, or dots.',
        ];
    }
}
