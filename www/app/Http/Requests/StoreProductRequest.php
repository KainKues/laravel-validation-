<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // разрешаем запрос
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3'],
            'price' => ['required', 'numeric', 'gt:0'],
            'sku' => [
                'required',
                'unique:products,sku',
            ],
            'category' => [
                'required',
                'in:electronics,food,other'
            ],
        ];
    }

    public function messages(): array{
        return [
            'price.required' => 'Поле "цена" не заполнено',
            'price.numeric' => 'Неверный формат записи',
            'price.gt' => 'Цена не может быть отрицательной',
        ];
    }
}