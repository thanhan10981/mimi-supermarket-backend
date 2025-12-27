<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBillRequest extends FormRequest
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
        'customer_name' => 'required|string',
        'staff_name' => 'required|string',
        'paid' => 'required|integer|min:0',

        'items' => 'required|array|min:1',
        'items.*.product_id' => 'required|integer',
        'items.*.product_name' => 'required|string',
        'items.*.price' => 'required|integer|min:0',
        'items.*.quantity' => 'required|integer|min:1',
    ];
}
}
