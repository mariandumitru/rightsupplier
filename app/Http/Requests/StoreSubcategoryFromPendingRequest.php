<?php

namespace App\Http\Requests;

use App\Models\Category;
use App\Models\Company;
use App\Models\PendingSubcategory;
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
            'description'            => ['nullable', 'string'],
            'type_description'       => ['nullable', 'string'],
            'type'                   => ['required', 'string'],
            'image_url'              => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'The name has already been taken.',
        ];
    }
}
