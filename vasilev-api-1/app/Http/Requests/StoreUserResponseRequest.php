<?php

namespace App\Http\Requests;



class StoreUserResponseRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'price' => 'required',
            'userId' => 'required|integer|exists:users,id',
            'advertisingId' => 'required|integer|exists:advertisings,id',
            'marked' => 'boolean'
        ];
    }

    public function messages(): array
    {
        return [
            'price.required' => 'Цена обязательна',
            'userId.required' => 'ID пользователя обязателен',
            'userId.integer' => 'ID пользователя должен быть числом',
            'advertisingId.required' => 'ID заявки обязателен',
            'advertisingId.integer' => 'ID заявки должен быть числом',
            'advertisingId.exists' => 'Заявка не найдена',
            'marked.required' => 'Метка обязательна',
            'marked.boolean' => 'Метка должна быть true или false',
            'userId.exists' => 'Пользователя с данным id не найденн',
            'userId.unique' => 'Вы можете оставить отклик только 1 раз'
        ];
    }
}