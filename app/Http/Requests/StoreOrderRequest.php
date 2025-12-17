<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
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
            'customer_name' => ['required', 'string', 'max:255'],
            'table_number'  => ['required', 'integer', 'min:1'],
            'items'         => ['required', 'array', 'min:1'], 
            'items.*.id'    => ['required', 'exists:products,id'], 
            'items.*.qty'   => ['required', 'integer', 'min:1'],
            'items.*.note'  => ['nullable', 'string', 'max:100'],
        ];
    }
}
