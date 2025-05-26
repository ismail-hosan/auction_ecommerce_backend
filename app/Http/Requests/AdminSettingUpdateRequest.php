<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminSettingUpdateRequest extends FormRequest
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
            'title' => ['required', 'min:2'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,webp,jpeg'],
            'favicon' => ['nullable', 'image', 'mimes:png,jpg'],
            'phone_code' => ['required'],
            'phone_number' => ['required', 'string'],
            'email' => ['required', 'email'],
            'footer_text' => ["nullable", "string"],
            'address' => ["nullable", "string"],
            'office_time' => ["nullable", "string"],
            'copyright' => ["nullable", "string"],
            'support_number' => ["nullable", "string"],
        ];
    }

    public function messages()
    {
        return [
            'logo.image' => 'The System logo must be an image',
        ];
    }
}
