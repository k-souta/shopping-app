<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFavoriteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', Rule::exists('categories', 'id')->where('user_id', $this->user()->id)],
            'shop_name' => ['nullable', 'string', 'max:255'],
            'shop_url' => ['nullable', 'string', 'max:2000', 'url'],
            'shop_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'shop_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'shop_price' => ['nullable', 'integer', 'min:0'],
            'shop_recorded_at' => ['nullable', 'date'],
            'is_starred' => ['nullable', 'boolean'],
        ];
        if ($this->filled('shop_price')) {
            $rules['shop_recorded_at'] = ['required', 'date'];
        }
        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => '商品名を入力してください。',
            'category_id.required' => 'カテゴリを選択してください。',
            'category_id.exists' => '選択したカテゴリは無効です。',
            'shop_price.min' => '価格は0以上で入力してください。',
            'shop_recorded_at.required' => '価格を入力した場合は記録日時を入力してください。',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('shop_price') && !$this->filled('shop_recorded_at')) {
            $this->merge(['shop_recorded_at' => now()->format('Y-m-d\TH:i')]);
        }
    }
}
