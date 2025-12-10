<?php

namespace App\Http\Requests;

use App\Http\Requests\ApiRequest;
use Illuminate\Validation\Rule;

class CreateShiftRequest extends ApiRequest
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
            'start' => [
                'required',
                'date',
                Rule::date()->format('Y-m-d H:i'),
                Rule::date()->todayOrAfter(),
            ],
            'end' => [
                'required',
                'date',
                Rule::date()->format('Y-m-d H:i'),
                'after:start'
            ],
            'active' => 'nullable|boolean:strict'

        ];
    }

    public function messages()
    {
        return [
            'start.required' => 'Поле обязательно',
            'start.date' => 'Должно быть датой',
            'start.date_format' => 'Формат Y-M-D H:I',
            'start.after' => 'Не раньше чем сегодня',
            'end.required' => 'Поле обязательно',
            'end.date' => 'Должно быть датой',
            'end.date_format' => 'Формат Y-M-D H:I',
            'end.after' => 'Не раньше чем начало',
            'active.boolean' => 'true/false',
        ];
    }
}
