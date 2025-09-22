<?php

namespace App\Http\Requests;

use App\Models\Company;
use App\Models\Lead;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PayPerLeadRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'lead_id'        => ['required', 'integer', Rule::exists(Lead::class, 'id')],
            'payment_method' => ['required', 'string'],
            'price'          => ['required', 'integer'],
            'buyer_id'       => ['required', 'integer', Rule::exists(Company::class, 'id')],
            'categories_ids' => ['required', 'json'],
        ];
    }
}
