<?php

namespace App\Http\Requests\Admin;

use App\Enums\CottageStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCottageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:191'],
            'category' => ['required', 'string', Rule::in(['beachfront', 'family', 'cabana', 'pavilion'])],
            'description' => ['required', 'string', 'max:2000'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'day_rate' => ['required', 'numeric', 'min:0'],
            'overnight_rate' => ['required', 'numeric', 'min:0'],
            'amenities' => ['nullable', 'string', 'max:500'],
            'photos' => ['nullable', 'array', 'max:10'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'status' => ['required', Rule::enum(CottageStatus::class)],
        ];
    }
}
