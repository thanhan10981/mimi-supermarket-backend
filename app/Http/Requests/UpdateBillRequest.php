<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBillRequest extends FormRequest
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
    public function rules()
{
    return [
        'customer_name' => 'sometimes|string|max:255',
        'customer_phone' => 'sometimes|string|max:20',
        'service_name' => 'sometimes|string|max:255',
        'staff_name' => 'sometimes|string|max:255',
        'total' => 'sometimes|integer|min:0',
        'paid' => 'sometimes|integer|min:0',
        'status' => 'sometimes|in:PAID,UNPAID,PARTIAL',
    ];
}


}
