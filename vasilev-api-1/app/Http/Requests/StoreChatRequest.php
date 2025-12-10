<?php

namespace App\Http\Requests;


class StoreChatRequest extends ApiRequest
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
            'text' => 'required',
            'responseId' => 'required|exists:responses,id'
        ];
    }
    public function messages()
    {
        return [
            'text.required' => 'Текст обязателен',
            'responseId.required' => 'Id обязателен',
            'responseId.exists' => 'Такого ответа не сущесвует',
        ];
    }


}
