<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MembershipRequest extends FormRequest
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
        $rules = [
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'interval'       => 'required|in:month,year',
            'user_type'      => 'required|in:user,vendor',
            'status'         => 'required|boolean',
        ];

        if ($this->user_type == 'user') {
            $rules['user_package_type'] = 'required|in:basic,standard,advanced';
            $rules['vendor_listings_count'] = 'required|integer|min:1';
        } elseif ($this->user_type == 'vendor') {
            $rules['vendor_package_type'] = 'required|in:basic,standard,advanced';

            if ($this->vendor_package_type != 'advanced') {
                $rules['photos_allowed'] = 'required|integer|min:1';
            }
        }

        return $rules;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'currency' => $this->currency ?? 'USD',
            'status' => $this->status ?? 1,
            'sort_order' => $this->sort_order ?? 0,
        ]);
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'user_package_type.required' => 'Please select a package type for user.',
            'vendor_package_type.required' => 'Please select a package type for vendor.',
            'vendor_listings_count.required' => 'Number of vendor listings is required for user membership.',
            'photos_allowed.required' => 'Number of photos allowed is required for vendor membership (except advanced package).',
        ];
    }
}
