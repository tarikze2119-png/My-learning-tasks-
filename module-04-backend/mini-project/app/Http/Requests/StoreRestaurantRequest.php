<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\TeleBirrNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreRestaurantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $merge = [];
        if ($this->has('phone')) {
            $merge['phone'] = TeleBirrNumber::normalize((string) $this->input('phone'));
        }
        if ($this->has('name') && !$this->has('slug')) {
            $merge['slug'] = Str::slug((string) $this->input('name'));
        }
        if (!empty($merge)) {
            $this->merge($merge);
        }
    }

    public function rules(): array
    {
        return [
            'name'  => ['required', 'string', 'max:255'],
            'slug'  => ['required', 'string', 'max:255', 'unique:restaurants,slug'],
            'area'  => ['required', 'string', Rule::in(config('addiseats.zones', []))],
            'phone' => ['required', 'string', new TeleBirrNumber()],
        ];
    }
}
