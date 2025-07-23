<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $vali = [
            'title' => ['required', 'string', 'max:255'],
            'images' => ['array', 'required'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'subcategory_id' => ['required', 'exists:sub_categories,id'],
            'country' => ['required', 'string'],
            'city' => ['required', 'string'],
            'address' => ['required', 'string'],
            'stock' => ['required', 'integer', 'min:0'],
            'type' => ['required', 'in:auction,sale'],
            'bid' => ['nullable', 'numeric', 'min:0'],
            'ship_within' => ['required', 'numeric', 'min:1'],
            'winner_id' => ['nullable', 'exists:users,id'],
            'status' => ['nullable', 'in:active,inactive,pending'],
            'product_prop_title' => ['nullable', 'array'],
            'product_prop_title.*' => ['required', 'string', 'max:100'],
            'product_prop_value' => ['nullable', 'array'],
            'product_prop_value.*' => ['required', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'care_guide' => ['nullable', 'string'],
            'starting_price' => ['nullable', 'numeric', 'min:0'],
            'auction_end_at' => ['nullable', 'date', 'after:now'],
        ];

        // if ($this->type == 'sale') {
        //     $vali['price'] = ['required', 'numeric', 'min:0'];
        //     $vali['care_guide'] = ['required', 'string'];
        // } else {
        //     $vali['starting_price'] = ['required', 'numeric', 'min:0'];
        //     $vali['auction_end_at'] = ['required', 'date', 'after:now'];
        // }

        return $vali;
    }
}