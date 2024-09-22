<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreSubcategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'category_id'       => ['required', 'integer', Rule::exists(Category::class, 'id')],
            'name'              => ['required', 'string', 'min:2', Rule::unique('subcategories', 'name')],
            'name_ro'           => ['required', 'string', 'min:2', Rule::unique('subcategories', 'name_ro')],
            'description'       => ['nullable', 'string'],
            'description_ro'       => ['nullable', 'string'],
            'subcategory_image' => ['required', 'image'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'The name has already been taken.',
        ];
    }
}
