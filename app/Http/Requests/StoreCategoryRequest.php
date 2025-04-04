<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'name'           => ['required', 'string', Rule::unique('categories', 'name')],
            'name_ro'        => ['required', 'string', Rule::unique('categories', 'name_ro')],
            'category_image' => ['required', 'image'],
            'description'    => ['nullable', 'string'],
            'description_ro' => ['nullable', 'string'],
            'position'       => ['nullable', 'integer', 'min:1'],
        ];
    }
}
