<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $vali = [
            'title' => ['sometimes', 'string'],
            'images' => ['sometimes', 'array'],
            'images.*' => ['sometimes', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['sometimes', 'string'],
            'category_id' => ['sometimes', 'exists:categories,id'],
            'subcategory_id' => ['sometimes', 'exists:sub_categories,id'],
            'country' => ['sometimes', 'string'],
            'city' => ['sometimes', 'string'],
            'address' => ['sometimes', 'string'],
            'product_prop_title' => ['nullable', 'array'],
            'product_prop_title.*' => ['required_with:product_prop_title', 'string', 'max:100'],
            'product_prop_value' => ['nullable', 'array'],
            'product_prop_value.*' => ['required_with:product_prop_value', 'string'],
            'ship_within' => ['sometimes', 'numeric'],
            'care_guide' => ['sometimes', 'string'],

        ];

        return $vali;
    }
}