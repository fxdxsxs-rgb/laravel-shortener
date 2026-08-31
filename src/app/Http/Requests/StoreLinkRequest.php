<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'original_url' => [
                'required',
                'url:http,https',
                'max:' . config('shortener.url_max_length'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'original_url.required' => 'Введите URL.',
            'original_url.url' => 'Введите корректный HTTP(S) URL.',
            'original_url.max' => 'URL слишком длинный.',
        ];
    }
}
