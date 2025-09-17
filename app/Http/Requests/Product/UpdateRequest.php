<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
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
        $productId = $this->route('product')->id; // get current product ID from route

        return [
            'name'      => 'required|string|max:255',
            'sku'       => 'required|string|max:100|unique:products,sku,' . $productId,
            'quantity'  => 'required|integer|min:0',
            'price'     => 'required|numeric|min:0',
            'is_active' => 'sometimes|boolean',
        ];
    }
}
