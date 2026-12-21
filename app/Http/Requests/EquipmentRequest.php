<?php

namespace App\Http\Requests;

use App\Enums\Modality;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class EquipmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function attributes(): array
    {
        return [
            'name' => '装置名',
            'modality' => 'モダリティ',
            'location' => '設置場所',
            'manufacturer' => 'メーカー',
            'model_number' => '型番',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'modality' => ['required', Rule::enum(Modality::class)],
            'location' => ['nullable', 'string', 'max:100'],
            'manufacturer' => ['nullable', 'string', 'max:100'],
            'model_number' => ['nullable', 'string', 'max:100'],
            'is_active' => ['boolean'],
        ];
    }
}
