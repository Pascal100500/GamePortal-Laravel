<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'short_description' => [
                'required',
                'string',
                'max:255',
            ],

            'full_description' => [
                'required',
                'string',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
                'max:100000',
            ],

            'age_limit' => [
                'required',
                'integer',
                'min:3',
                'max:18',
            ],

            'image_url' => [
                'nullable',
                'string',
                'max:255',
            ],

            'screenshot1' => [
                'nullable',
                'string',
                'max:255',
            ],

            'screenshot2' => [
                'nullable',
                'string',
                'max:255',
            ],

            'screenshot3' => [
                'nullable',
                'string',
                'max:255',
            ],

            'is_on_sale' => [
                'nullable',
                'boolean',
            ],

            'is_top_game' => [
                'nullable',
                'boolean',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Введите название игры.',
            'title.max' => 'Название игры не должно превышать 255 символов.',

            'short_description.required' => 'Введите краткое описание.',
            'short_description.max' => 'Краткое описание не должно превышать 255 символов.',

            'full_description.required' => 'Введите полное описание игры.',

            'price.required' => 'Введите цену игры.',
            'price.numeric' => 'Цена должна быть числом.',
            'price.min' => 'Цена не может быть меньше 0.',
            'price.max' => 'Цена не может быть больше 100000.',

            'age_limit.required' => 'Укажите возрастное ограничение.',
            'age_limit.integer' => 'Возраст должен быть целым числом.',
            'age_limit.min' => 'Минимальный возраст — 3 года.',
            'age_limit.max' => 'Максимальный возраст — 18 лет.',

            'category_id.required' => 'Выберите категорию.',
            'category_id.exists' => 'Выбранной категории не существует.',
        ];
    }
}