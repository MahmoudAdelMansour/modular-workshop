<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductsRequest extends FormRequest
{
    public function rules()
    {
        return [
            'namde' => ['nullable'],
            'description' => ['nullable'],
            'price' => ['nullable'],
            'variants' => ['nullable'],
            'image' => ['nullable'],
        ];
    }

    public function authorize()
    {
        return true;
    }
}
