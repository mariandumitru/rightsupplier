<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        $categoryId = $this->route('id');

        return [
            'position'       => ['nullable', 'integer', 'min:1'],
            'name'           => ['nullable', 'string', Rule::unique('categories', 'name')->ignore($categoryId)],
            'name_ro'        => ['nullable', 'string', Rule::unique('categories', 'name_ro')->ignore($categoryId)],
            'description'    => ['nullable', 'string'],
            'description_ro' => ['nullable', 'string'],
            'category_image' => ['nullable', 'image'],
        ];
    }
}
