<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use App\Enums\Product;
use App\Traits\AuthUser;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePaymentRestrictionRequest extends FormRequest
{
    use AuthUser;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->authUser();
        if (!$user) {
            return false;
        }

        return $user->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'payment_method' => ['required', 'string', Rule::in(PaymenTMethod::values())],
            'product'        => ['required', 'string', Rule::in(Product::generalValues())],
            'is_allowed'     => ['required', 'boolean'],
            'start_at'       => ['required', 'date', 'before:end_at'],
            'end_at'         => ['nullable', 'date', 'after:start_at'],
        ];
    }
}
