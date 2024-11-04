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
        return [
            'name'        => ['required', 'string', 'max:256'],
            'email'       => ['required', 'email', 'unique:companies'],
            'phone'       => ['nullable', 'numeric', 'min:9'],
            'phone_code'  => ['required_with:phone', 'string'],
            'country'     => ['nullable', 'string', 'max:256'],
            'city'        => ['nullable', 'string', 'max:256'],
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
