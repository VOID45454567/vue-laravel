<?php

namespace App\Http\Requests;

class StoreAdvertisingRequest extends ApiRequest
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
            'title' => 'required|max:150',
            'text' => 'required|string',
            'fromDate' => 'required|date|date_format:d.m.Y|after:today',
            'untilDate' => 'required|date|date_format:d.m.Y|after:fromDate',
            'userId' => 'required|integer|exists:users,id',
            'contractorId' => 'unique:advertisings,contractor_id|exists:users,id',
            'tags' => 'required|array|min:1',
            'tags.*' => 'exists:tags,id'
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Заголовок обязателен для заполнения',
            'title.string' => 'Заголовок должен быть строкой',
            'title.max' => 'Заголовок не должен превышать 150 символов',

            'text.required' => 'Текст обязателен для заполнения',
            'text.string' => 'Текст должен быть строкой',

            'fromDate.required' => 'Дата начала обязательна для заполнения',
            'fromDate.date_format' => 'Дата начала должна быть в формате дд.мм.гггг',
            'fromDate.after' => 'Дата начала должна быть не раньше завтрашнего дня',

            'untilDate.required' => 'Дата окончания обязательна для заполнения',
            'untilDate.date_format' => 'Дата окончания должна быть в формате дд.мм.гггг',
            'untilDate.after' => 'Дата окончания должна быть позже даты начала',

            'tags.required' => 'Необходимо выбрать хотя бы один тег',
            'tags.array' => 'Теги должны быть переданы в виде массива',
            'tags.min' => 'Необходимо выбрать хотя бы один тег',
            'tags.*.exists' => 'Один или несколько выбранных тегов не существуют'
        ];
    }
}
