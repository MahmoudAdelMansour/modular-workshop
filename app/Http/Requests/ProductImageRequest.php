<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductImageRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => ['nullable'],
            'description' => ['nullable'],
            'order' => ['nullable'],
            'product_id' => ['nullable', 'exists:products'],
        ];
    }

    public function authorize()
    {
        return true;
    }
}
