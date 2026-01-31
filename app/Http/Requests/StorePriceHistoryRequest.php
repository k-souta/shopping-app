<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePriceHistoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'price' => ['required', 'integer', 'min:0'],
            'recorded_at' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'price.required' => '価格を入力してください。',
            'price.min' => '価格は0以上で入力してください。',
            'recorded_at.required' => '記録日時を入力してください。',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (!$this->filled('recorded_at')) {
            $this->merge(['recorded_at' => now()->format('Y-m-d\TH:i')]);
        }
    }
}
