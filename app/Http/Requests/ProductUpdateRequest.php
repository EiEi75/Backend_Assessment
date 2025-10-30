<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductUpdateRequest extends FormRequest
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
        $id = $this->route('id');
        return [
            'name'=>'sometimes|string|max:255',
            'sku'=>"sometimes|string|max:100|unique:products,sku,{$id}",
            'price'=>'sometimes|numeric|min:0',
            'stock'=>'sometimes|integer|min:0',
        ];
    }
}
