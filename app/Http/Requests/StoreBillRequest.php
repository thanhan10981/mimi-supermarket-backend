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
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
{
    return [
        'code' => ['required', 'string', 'max:50', 'unique:bills,code'],
        'customer_name' => ['required', 'string', 'max:255'],
        'customer_phone' => ['nullable', 'string', 'max:30'],
        'service_name' => ['required', 'string', 'max:255'],
        'staff_name' => ['nullable', 'string', 'max:255'],
        'total' => ['required', 'integer', 'min:0'],
        'paid' => ['nullable', 'integer', 'min:0'],
        'status' => ['nullable', 'in:PAID,PARTIAL,UNPAID'],
    ];
}

}
