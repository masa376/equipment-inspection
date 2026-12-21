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

    public function attributes(): array
    {
        return [
            'equipment_id' => '装置',
            'performed_on' => '実施日',
            'kind' => '種類',
            'vendor' => '業者名',
            'description' => '内容',
        ];
    }

    public function messages(): array
    {
        return [
            'performed_on.before_or_equal' => '実施日には、今日以前の日付を指定してください',
        ];
    }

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
