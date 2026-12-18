<?php

namespace App\Http\Requests;

use App\Enums\MaintenanceKind;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MaintenanceRecordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'equipment_id' => ['required', 'integer', 'exists:equipment,id'],
            'performed_on' => ['required', 'date', 'before_or_equal:today'],
            'kind' => ['required', Rule::enum(MaintenanceKind::class)],
            'vendor' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:2000'],
        ];
    }
}
