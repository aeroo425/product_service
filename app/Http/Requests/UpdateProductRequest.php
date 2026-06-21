<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
        'sku'        => 'sometimes|filled|string|unique:products,sku,' . $this->route('id'),
        'name'       => 'sometimes|filled|string|max:100|unique:products,name,' . $this->route('id'),
        'category'   => 'sometimes|string|max:100',
        'brand'      => 'nullable|string|max:100',
        'buy_price'  => 'sometimes|numeric|min:0',
        'sell_price' => 'sometimes|numeric|min:0',
        'unit'       => 'sometimes|string|max:50',
    ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'message' => 'Validasi gagal',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
