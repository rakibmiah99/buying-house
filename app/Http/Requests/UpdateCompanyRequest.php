<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCompanyRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'about' => ['required', 'string'],
            'address' => ['required', 'string'],
            'contact' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'product_and_services' => ['nullable', 'array'],
            'product_and_services.*' => ['required', 'string', 'max:255'],
            'banner' => ['nullable', 'image', 'max:4096'],
            'remove_banner' => ['nullable', 'boolean'],
        ];
    }
}
