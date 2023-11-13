<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AssignCategoriesToSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'categories' => ['required', 'array'],
            'categories.*' => ['required', 'integer',  Rule::exists(Category::class, 'id')]
        ];
    }
}
