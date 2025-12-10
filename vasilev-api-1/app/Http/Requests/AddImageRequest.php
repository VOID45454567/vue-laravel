<?php

namespace App\Http\Requests;


class AddImageRequest extends ApiRequest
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
            'photo' => 'required|file|image|mimes:png,jpg,jpeg|max:5120',
            'adsId' => 'required|int|exists:advertisings,id'
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Поле :attribute обязательно для заполнения.',
            'title.string' => 'Поле :attribute должно быть строкой.',
            'title.max' => 'Длина названия не должна превышать 120 символов.',
            'description.string' => 'Поле :attribute должно быть строкой.',
            'description.max' => 'Длина описания не должна превышать 255 символов.',
            'photo.required' => 'Файл изображения обязателен для загрузки.',
            'photo.file' => 'Загруженный файл должен быть валидным файлом.',
            'photo.image' => 'Загруженный файл должен быть изображением.',
            'photo.mimes' => 'Изображение должно быть в формате: png, jpg или jpeg.',
            'photo.max' => 'Размер изображения не должен превышать 5MB.',
            'adsId.required' => 'Поле :attribute обязательно',
            'adsId.int' => 'Поле :attribute должно быть строкой',
            'adsId.exists' => 'Предлжоения с таким ID не найденно',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'title' => 'Название',
            'description' => 'Описание',
            'photo' => 'Изображение',
            'adsId' => 'ID предложения'
        ];
    }
}