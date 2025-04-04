<?php

namespace App\Http\Requests;

use App\Models\Category;
use App\Models\Company;
use App\Models\PendingSubcategory;
use App\Services\Demand\DemandServiceInterface;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreSubcategoryFromPendingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'pending_subcategory_id' => ['required', 'integer', Rule::exists(PendingSubcategory::class, 'id')],
            'category_id'            => ['required', 'integer', Rule::exists(Category::class, 'id')],
            'company_id'             => ['required', 'integer', Rule::exists(Company::class, 'id')],
            'name'                   => ['required', 'string', 'min:2', Rule::unique('subcategories', 'name')],
            'name_ro'                => ['required', 'string', 'min:2', Rule::unique('subcategories', 'name_ro')],
            'type'                   => ['required', 'string'],
            'image_url'              => ['required', 'image'],
            'description'            => ['nullable', 'string'],
            'type_description'       => ['nullable', 'string'],
            'quantity'               => ['nullable', 'integer'],
            'budget'                 => ['nullable', 'integer'],
            'certifications'         => ['nullable', 'string'],
            'specifications'         => ['nullable', 'string'],
            'urgency_level'          => ['nullable', 'string', Rule::in(DemandServiceInterface::URGENCIES)],
            'order_frequency'        => ['nullable', 'string', Rule::in(DemandServiceInterface::ORDER_FREQUENCIES)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'The name has already been taken.',
        ];
    }
}
