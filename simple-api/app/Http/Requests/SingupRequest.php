<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use App\Http\Requests\ApiRequest;

class SingupRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'midname' => 'nullable|string|max:255',
            'login' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'login')
            ],
            'password' => 'required|string|min:6|max:20',
            'role_id' => [
                'required',
                'integer',
                Rule::exists('roles', 'id')
            ],
            'avatar' => 'nullable|file|image|mimes:jpg,png,jpeg|max:2048'
        ];
    }

    public function messages()
    {
        return [
            '*.required' => 'Поле :attribute обязательно для заполнения',
            '*.string' => 'Поле :attribute должно быть строкой',
            'login.unique' => 'Такой логин уже занят',
            'password.min' => 'Пароль должен быть не менее :min символов',
            'password.max' => 'Пароль должен быть не более :max символов',
            'roleId.exists' => 'Выбранная роль не существует',
            'avatar.image' => 'Файл должен быть изображением',
            'avatar.mimes' => 'Допустимые форматы изображения: :values',
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'Имя',
            'surname' => 'Фамилия',
            'midname' => 'Отчество',
            'login' => 'Логин',
            'password' => 'Пароль',
            'roleId' => 'Роль',
            'avatar' => 'Аватар'
        ];
    }
}