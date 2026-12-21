<?php

namespace App\Http\Requests;

use App\Enums\InputType;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class InspectionRequest extends FormRequest
{
    private ?Collection $checkItems = null;

    public function authorize(): bool
    {
        return true;
    }

    // この装置の使用中の点検項目（1回だけ取り出して使い回す）
    public function checkItems(): Collection
    {
        return $this->checkItems ??= $this->route('equipment')
            ->checkItems()
            ->where('is_active', true)
            ->get();
    }

    public function rules(): array
    {
        $rules = [
            'results' => ['required', 'array'],
            'note' => ['nullable', 'string', 'max:1000'],
        ];

        foreach ($this->checkItems() as $item) {
            $rules["results.{$item->id}"] = $item->input_type === InputType::Check
                ? ['required', 'in:0,1']
                : ['required', 'numeric'];
        }

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'note' => '備考',
        ];
    }

    public function messages(): array
    {
        return [
            'results.*.required' => 'この項目を入力してください',
            'results.*.in' => 'OKかNGを選んでください',
            'results.*.numeric' => '数値で入力してください',
        ];
    }

    // 通常入力チェック後、追加チェック
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $hasNg = $this->checkItems()->contains(
                    fn ($item) => ! $item->isOk($this->input("results.{$item->id}"))
                );

                if ($hasNg && blank($this->input('note'))) {
                    $validator->errors()->add('note', 'NGの項目があるときは、備考に内容を書いてください');
                }
            },
        ];
    }
}
