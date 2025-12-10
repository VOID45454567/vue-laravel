<?php

namespace App\Http\Requests;


class SingupRequest extends ApiRequest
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
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'midName' => 'required|string|max:255',
            'role' => 'in:ADMIN,USER',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ];
    }

    public function messages(): array
    {
        return [
            'firstName.required' => 'Поле Имя обязательно для заполнения',
            'firstName.string' => 'Поле Имя должно быть строкой',
            'firstName.max' => 'Поле Имя не должно превышать 255 символов',
            'lastName.required' => 'Поле Фамилия обязательно для заполнения',
            'lastName.string' => 'Поле Фамилия должно быть строкой',
            'lastName.max' => 'Поле Фамилия не должно превышать 255 символов',
            'midName.required' => 'Поле Отчество обязательно для заполнения',
            'midName.string' => 'Поле Отчество должно быть строкой',
            'midName.max' => 'Поле Отчество не должно превышать 255 символов',
            'role.required' => 'Поле Роль обязательно для заполнения',
            'role.in' => 'Роль должна быть ADMIN или USER',
            'email.required' => 'Поле Email обязательно для заполнения',
            'email.email' => 'Введите корректный email адрес',
            'email.unique' => 'Этот email уже зарегистрирован',
            'password.required' => 'Поле Пароль обязательно для заполнения',
            'password.min' => 'Пароль должен содержать минимум 6 символов',
        ];
    }
}