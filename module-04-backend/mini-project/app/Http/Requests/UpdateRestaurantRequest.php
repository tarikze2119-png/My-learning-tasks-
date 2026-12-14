<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\TeleBirrNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRestaurantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('phone')) {
            $this->merge([
                'phone' => TeleBirrNumber::normalize((string) $this->input('phone')),
            ]);
        }
    }

    public function rules(): array
    {
        $restaurant = $this->route('restaurant');
        $restaurantId = is_object($restaurant) ? $restaurant->id : $restaurant;

        return [
            'name'  => ['sometimes', 'string', 'max:255'],
            'slug'  => ['sometimes', 'string', 'max:255', Rule::unique('restaurants', 'slug')->ignore($restaurantId)],
            'area'  => ['sometimes', 'string', Rule::in(config('addiseats.zones', []))],
            'phone' => ['sometimes', 'string', new TeleBirrNumber()],
        ];
    }
}
