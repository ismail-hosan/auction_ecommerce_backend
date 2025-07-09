<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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
            'title'                => ['required', 'string'],
            'images'                => ['array', 'required'],
            'images.*'              => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description'          => ['required', 'string'],
            'category_id'          => ['nullable', 'exists:categories,id'],
            'subcategory_id'       => ['nullable', 'exists:sub_categories,id'],
            'country'              => ['required', 'string'],
            'city'                 => ['required', 'string'],
            'address'              => ['required', 'string'],
            'type'                 => ['required', 'in:auction,sale'],
            'product_prop_title'   => ['nullable', 'array'],
            'product_prop_title.*' => ['required', 'string', 'max:100'],
            'product_prop_value'   => ['nullable', 'array'],
            'product_prop_value.*' => ['required', 'string'],
            'ship_within'          => ['required', 'numeric'],

        ];

        if (request()->type == 'sale') {
            $vali['price']      = ['required', 'numeric'];
            $vali['care_guide'] = ['required', 'string'];
        } else {
            $vali['starting_price'] = ['required', 'numeric'];
            $vali['auction_end_at'] = ['required', 'date'];
        }

        return $vali;
    }
}
