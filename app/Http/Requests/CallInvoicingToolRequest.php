<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CallInvoicingToolRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if (Auth::guest()) {
            return false;
        }

        /** @var User $user */
        $user = Auth::user();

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
            'billing_profile_id' => ['required', 'integer', Rule::exists('billing_profiles', 'id')],
            'product_type'       => 'required|string',
            'price'              => 'required|numeric|min:0',
            'currency'           => 'required|string|size:3',
        ];
    }
}
