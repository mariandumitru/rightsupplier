<?php

namespace App\Http\Requests;

use App\Traits\AuthUser;
use Illuminate\Foundation\Http\FormRequest;

class SendEmailsRequest extends FormRequest
{
    use AuthUser;

    public function authorize(): bool
    {
        return $this->authUser()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'emails'   => ['required', 'array'],
            'emails.*' => ['required', 'email'],
            'subject'  => ['required', 'string'],
            'message'  => ['required', 'string'],
        ];
    }
}
