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
        return [
            'title'          => ['required', 'string'],
            'category_id'    => ['nullable', 'exists:categories,id'],
            'image'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'stock'          => ['required', 'integer'],
            'description'    => ['required', 'string'],
            'country'        => ['required', 'string'],
            'city'           => ['required', 'string'],
            'address'        => ['required', 'string'],
            'type'           => ['required', 'in:auction,sale'],
            'ship_within'    => ['required', 'integer'],
            'price'          => ['required', 'numeric'],
            'starting_price' => ['required', 'numeric'],
        ];
    }
}
