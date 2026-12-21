<?php

namespace App\Http\Requests;

use App\Enums\InputType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class CheckItemRequest extends FormRequest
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
            'label' => '項目名',
            'input_type' => '種類',
            'min_value' => '下限',
            'max_value' => '上限',
            'unit' => '単位',
            'sort_order' => '順番',
        ];
    }

    public function messages(): array
    {
        return [
            'min_value.required_if' => '種類が数値のときは、下限を入力してください',
            'max_value.required_if' => '種類が数値のときは、上限を入力してください',
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);

        // チェック式のとき、数値用の欄を空に
        if ($this->input('input_type') === InputType::Check->value) {
            $this->merge([
                'min_value' => null,
                'max_value' => null,
                'unit' => null,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:100'],
            'input_type' => ['required', Rule::enum(InputType::class)],
            'min_value' => ['nullable', 'required_if:input_type,number', 'numeric'],
            'max_value' => ['nullable', 'required_if:input_type,number', 'numeric', 'gte:min_value'],
            'unit' => ['nullable', 'string', 'max:20'],
            'sort_order' => ['required', 'integer', 'min:1'],
            'is_active' => ['boolean'],
        ];
    }
}
