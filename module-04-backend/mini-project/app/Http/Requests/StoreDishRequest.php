<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDishRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $merge = [];

        if ($this->has('name') && is_string($this->input('name'))) {
            $merge['name'] = trim($this->input('name'));
        }

        if ($this->has('area') && is_string($this->input('area'))) {
            $merge['area'] = trim($this->input('area'));
        }

        if ($this->has('price')) {
            $price = $this->input('price');
            if (is_string($price)) {
                $trimmed = trim($price);
                if (preg_match('/^-?\d+$/', $trimmed) === 1) {
                    $merge['price'] = (int) $trimmed;
                } else {
                    $merge['price'] = $trimmed;
                }
            }
        }

        if (!empty($merge)) {
            $this->merge($merge);
        }
    }

    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:255'],
            'restaurant_id' => ['required', 'integer', 'exists:restaurants,id'],
            'restaurant'    => ['sometimes', 'string', 'max:255'],
            'price'         => ['required', 'integer', 'min:100'],
            'is_fasting'    => ['sometimes', 'boolean'],
            'area'          => ['sometimes', 'string', Rule::in(config('addiseats.zones', []))],
        ];
    }
}
