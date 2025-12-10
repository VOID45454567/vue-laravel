<?php

namespace App\Http\Requests;
class TagUpdateRequest extends ApiRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|max:60|unique:tags,name'
        ];
    }
    public function messages()
    {
        return [
            'name.required' => 'Назание обязательно',
            'name.max' => 'Навзание не длинне 60 символов',
            'name.unique' => 'Этот тег уже есть'
        ];
    }
}
