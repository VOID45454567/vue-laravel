<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class LoginRequest extends FormRequest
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
            'login' => [
                'string',
                Rule::exists('users', 'login')
            ],
            'password' => 'string|min:6|max:20',
        ];
    }

    public function messages()
    {
        return [
            'login.string' => 'Поле :attribute должно быть строкой',
            'login.unique' => 'Такого пользователя нет',
            'password.string' => 'Поле :attribute должно быть строкой',
            'password.min' => ':attribute меньше требуемого',
            'password.max' => ':attribute выше требуемого',
        ];
    }

    public function attributes()
    {
        return [
            'login' => 'Логин',
            'password' => 'Пароль',
        ];
    }
}
