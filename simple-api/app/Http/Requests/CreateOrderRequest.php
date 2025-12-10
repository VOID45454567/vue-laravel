<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateOrderRequest extends FormRequest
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
            'work_shift_id' => 'required|integer|exists:work_shifts,id',
            'number_of_persons' => 'nullable|integer',
            'table_id' => 'required|integer|exists:tables,id',
        ];
    }

    public function messages()
    {
        return [
            'work_shift_id.required' => 'Обязательно',
            'work_shift_id.integer' => 'Число',
            'work_shift_id.exists' => 'Смены с таким id нету',
            'table_id.required' => 'Обязательно',
            'table_id.integer' => 'Число',
            'table_id.exists' => 'Столика с таким id нету',
            'order_items.required' => 'Позиции в заказе обязательны',
            'order_items.array' => 'массив',
            'order_items.min' => 'минимум 1 позиция',
            'order_items.*.menu_item_id' => 'Одина или несколько позиций не найденны'
        ];
    }
}
