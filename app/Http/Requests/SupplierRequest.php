<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SupplierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|min:3|max:255',
            'contact_email' => 'required|email|max:255|unique:suppliers,contact_email,' . $this->supplier,
            'phone' => 'nullable|string|regex:/^[0-9+\-\s()]*$/|max:20',
            'address' => 'nullable|string|max:500',
            'company_name' => 'required|string|min:3|max:255',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'The supplier name is required.',
            'name.string' => 'The supplier name must be a string.',
            'name.min' => 'The supplier name must be at least 3 characters.',
            'name.max' => 'The supplier name may not be greater than 255 characters.',
            'contact_email.required' => 'The contact email is required.',
            'contact_email.email' => 'The contact email must be a valid email address.',
            'contact_email.max' => 'The contact email may not be greater than 255 characters.',
            'phone.string' => 'The phone number must be a string.',
            'phone.max' => 'The phone number may not be greater than 20 characters.',
            'address.string' => 'The address must be a string.',
            'address.max' => 'The address may not be greater than 500 characters.',
            'company_name.required' => 'The company name is required.',
            'company_name.string' => 'The company name must be a string.',
            'company_name.min' => 'The company name must be at least 3 characters.',
            'company_name.max' => 'The company name may not be greater than 255 characters.'
        ];
    }
}
