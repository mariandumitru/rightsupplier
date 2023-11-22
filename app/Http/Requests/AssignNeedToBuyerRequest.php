<?php

namespace App\Http\Requests;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AssignNeedToBuyerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', Rule::exists(Category::class, 'id')],
            'products' => ['required', 'array'],
            'products.*' => ['required_with:products', 'string', Rule::exists(Product::class, 'name')],
            'description' => ['required', 'string'],
            'establishment_status' => ['string', Rule::in(['coming_soon', 'recently_opened','established'])]
        ];
    }
}
