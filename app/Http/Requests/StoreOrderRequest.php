<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "customer_name" => ["required", "alpha:ascii", "max:75"],
            "items" => ["array", "min:1"],
            "items.*.product_id" => ["required", "exists:products,id"],
            "items.*.quantity" => ["required", "numeric:strict", "min:1"],
        ];
    }
}
