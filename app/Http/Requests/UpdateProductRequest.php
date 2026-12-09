<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
            "category_id" => ["exists:categories,id"],
            "name" => ["string", "max:100"],
            "stock" => ["numeric:strict", "min:1"],
            "price" => ["integer:strict", "min:1"],
            "description" => ["string", "max:2000"],
            "image_url" => ["string", "url:http,https", "max:250"],
        ];
    }
}
