<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    /**
     * Визначає, чи дозволено користувачу робити цей запит.
     */
    public function authorize(): bool
    {
        // Змініть на true, інакше отримаєте помилку 403 (Forbidden)
        return true;
    }

    /**
     * Правила валідації.
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year' => 'required|integer|min:1000|max:' . date('Y'),
            'description' => 'nullable|string',
        ];
    }
}
