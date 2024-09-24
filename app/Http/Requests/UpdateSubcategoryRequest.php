<?php

namespace App\Http\Requests;

use App\Traits\AuthUser;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateSubcategoryRequest extends FormRequest
{
    use AuthUser;

    public function authorize(): bool
    {
        return Auth::check() and $this->authUser()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'id'                => ['required', 'integer', 'exists:subcategories,id'],
            'category_id'       => ['required', 'integer', 'exists:categories,id'],
            'name'              => ['nullable', 'string'],
            'name_ro'           => ['nullable', 'string'],
            'description'       => ['nullable', 'string'],
            'description_ro'    => ['nullable', 'string'],
            'subcategory_image' => ['nullable', 'image'],
        ];
    }
}
