<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Dish;
use App\Rules\TeleBirrNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreOrderRequest extends FormRequest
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
        $maxLines = config('addiseats.max_lines_per_order', 30);

        return [
            'area'             => ['required', 'string', Rule::in(config('addiseats.zones', []))],
            'phone'            => ['required', 'string', new TeleBirrNumber()],
            'lines'            => ['required', 'array', 'min:1', "max:{$maxLines}"],
            'lines.*.dish_id'  => ['required', 'integer', 'exists:dishes,id'],
            'lines.*.qty'      => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * Configure the validator instance with an after() check.
     * Rejects an order whose dishes come from more than one area.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $lines = $this->input('lines', []);
            if (!is_array($lines) || empty($lines)) {
                return;
            }

            $dishIds = array_filter(array_column($lines, 'dish_id'));
            if (empty($dishIds)) {
                return;
            }

            $dishes = Dish::whereIn('id', $dishIds)->get();
            $areas = $dishes->pluck('area')->unique()->values();

            if ($areas->count() > 1) {
                $validator->errors()->add(
                    'lines',
                    'All dishes in an order must be from restaurants in the same area. Found dishes across: ' . $areas->join(', ')
                );
            }
        });
    }
}
