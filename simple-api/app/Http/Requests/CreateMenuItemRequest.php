<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateMenuItemRequest extends FormRequest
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
        return [
            'name' => 'required|string|unique:menu_items,name',
            'price' => 'required|decimal:2'
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Обязательно',
            'name.string' => 'Строка',
            'name.unique' => 'Такой уже есть',
            'price.required' => 'Обязательно',
            'price.decimal' => 'Плавающая точка',
        ];
    }
}
