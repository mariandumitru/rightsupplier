<?php

namespace App\Http\Requests;

use App\Services\Demand\DemandServiceInterface;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateDemandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'description'     => ['nullable', 'string'],
            'quantity'        => ['nullable', 'integer', 'min:1'],
            'budget'          => ['nullable', 'integer'],
            'certifications'  => ['nullable', 'string'],
            'specifications'  => ['nullable', 'string'],
            'urgency_level'   => ['nullable', 'string', Rule::in(DemandServiceInterface::URGENCIES)],
            'order_frequency' => ['nullable', 'string', Rule::in(DemandServiceInterface::ORDER_FREQUENCIES)],
        ];
    }
}
