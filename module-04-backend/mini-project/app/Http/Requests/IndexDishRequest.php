<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexDishRequest extends FormRequest
{
    private const SORTABLE = [
        'price', '-price',
        'name', '-name',
        'created_at', '-created_at',
        'id', '-id',
    ];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $merge = [];

        if ($this->has('area') && is_string($this->input('area'))) {
            $merge['area'] = trim($this->input('area'));
        }

        if ($this->has('q') && is_string($this->input('q'))) {
            $merge['q'] = trim($this->input('q'));
        }

        if ($this->has('fasting') && is_string($this->input('fasting'))) {
            $val = strtolower(trim($this->input('fasting')));
            if ($val === 'true') {
                $merge['fasting'] = '1';
            } elseif ($val === 'false') {
                $merge['fasting'] = '0';
            }
        }

        if (!empty($merge)) {
            $this->merge($merge);
        }
    }

    public function rules(): array
    {
        return [
            'area'      => ['sometimes', 'nullable', 'string', Rule::in(config('addiseats.zones', []))],
            'max_price' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'fasting'   => ['sometimes', 'nullable', 'boolean'],
            'q'         => ['sometimes', 'nullable', 'string', 'max:255'],
            'sort'      => ['sometimes', 'nullable', 'string', Rule::in(self::SORTABLE)],
            'per_page'  => ['sometimes', 'nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    /**
     * Return sanitized filter parameters for Dish::scopeFilter().
     *
     * @return array<string, mixed>
     */
    public function filters(): array
    {
        $validated = $this->validated();
        $filters = [];

        if (!empty($validated['area'])) {
            $filters['area'] = $validated['area'];
        }

        if (array_key_exists('max_price', $validated) && $validated['max_price'] !== null) {
            $filters['max_price'] = (int) $validated['max_price'];
        }

        if (array_key_exists('fasting', $validated) && $validated['fasting'] !== null) {
            $filters['fasting'] = filter_var($validated['fasting'], FILTER_VALIDATE_BOOLEAN);
        }

        if (!empty($validated['q'])) {
            $filters['q'] = $validated['q'];
        }

        if (!empty($validated['sort'])) {
            $filters['sort'] = $validated['sort'];
        }

        return $filters;
    }

    /**
     * Return validated per_page count (default 15).
     */
    public function perPage(): int
    {
        return (int) ($this->validated('per_page') ?? 15);
    }
}
