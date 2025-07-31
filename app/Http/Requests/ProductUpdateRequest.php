<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $vali = [
            'title' => ['sometimes', 'string', 'max:255'],
            'images' => ['sometimes', 'array'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['sometimes', 'string'],
            'category_id' => ['sometimes', 'exists:categories,id'],
            'subcategory_id' => ['sometimes', 'exists:sub_categories,id'],
            'country' => ['sometimes', 'string'],
            'shipping_cost' => ['sometimes', 'numeric'],
            'city' => ['sometimes', 'string'],
            'address' => ['sometimes', 'string'],
            'ship_within' => ['sometimes', 'numeric', 'min:1'],
            'product_prop_title' => ['sometimes', 'array'],
            'product_prop_title.*' => ['sometimes', 'string', 'max:100'],
            'product_prop_value' => ['sometimes', 'array'],
            'product_prop_value.*' => ['sometimes', 'string'],
        ];

        return $vali;
    }
}