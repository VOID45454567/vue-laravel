<?php

namespace App\Http\Requests;

class StoreTagRequest extends ApiRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    // public function authorize(): bool
    // {
    //     return true;
    // }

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

    public function messages(): array
    {
        return [
            'name.required' => 'поле :attribute обязательно',
            'name.max' => 'Навзание не длинне 60 символов',
            'name.unique' => 'Имя уже используется'
        ];
    }
}
