<?php

namespace App\Http\Requests;


class UpdateAdvertisingRequest extends ApiRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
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
            'title' => 'max:150',
            'text' => 'string',
            'contractor_id' => 'exists:users,id',
            'tags' => 'array|min:1',
            'tags.*' => 'exists:tags,id'
        ];
    }
    public function messages()
    {
        return [
            'title.string' => 'Заголовок должен быть строкой',
            'title.max' => 'Заголовок не должен превышать 150 символов',

            'text.string' => 'Текст должен быть строкой',

            'fromDate.date_format' => 'Дата начала должна быть в формате дд.мм.гггг',
            'fromDate.after' => 'Дата начала должна быть не раньше завтрашнего дня',

            'untilDate.date_format' => 'Дата окончания должна быть в формате дд.мм.гггг',
            'untilDate.after' => 'Дата окончания должна быть позже даты начала',

            'tags.array' => 'Теги должны быть переданы в виде массива',
            'tags.min' => 'Необходимо выбрать хотя бы один тег',
            'tags.*.exists' => 'Один или несколько выбранных тегов не существуют'
        ];
    }
}
