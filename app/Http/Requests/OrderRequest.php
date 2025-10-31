<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    public function rules()
    {
        return [
            'address' => ['nullable'],
            'items' => ['nullable'],
            'user_id' => ['nullable', 'exists:users'],
            'total' => ['nullable'],
            'dicount' => ['nullable'],
        ];
    }

    public function authorize()
    {
        return true;
    }
}
