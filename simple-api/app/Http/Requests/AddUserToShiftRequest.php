<?php

namespace App\Http\Requests;

use App\Http\Requests\ApiRequest;
class AddUserToShiftRequest extends ApiRequest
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
            'user_id' => 'required|integer|exists:users,id'
        ];
    }

    public function messages()
    {
        return [
            'user_id.required' => 'Поле обязательно',
            'user_id.integer' => 'Поле должно быть числом',
            'user_id.exists' => 'Пользователь с таким id не найденн',
        ];
    }
}
