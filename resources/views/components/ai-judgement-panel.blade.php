@props(['inspection'])

@php
    $severity = $inspection->severity;
    $isChanged = filled($inspection->final_severity);

    $styles = match ($severity) {
        '要対応' => [
            'box'     => 'border-red-600 bg-red-50',
            'label'   => 'bg-red-600 text-white',
            'summary' => 'text-red-900',
            'icon'    => '⚠',
            'action'  => '使用前に、担当者・メーカーへの確認を検討してください。',
        ],
        '要観察' => [
            'box'     => 'border-yellow-500 bg-yellow-50',
            'label'   => 'bg-yellow-500 text-white',
            'summary' => 'text-yellow-900',
            'icon'    => '!',
            'action'  => '経過を記録し、次回の点検で状態を確認してください。',
        ],
        default => null,
    };
@endphp

<div class="mb-4">
    @if ($styles)
        <div role="alert" class="rounded border-l-8 p-4 shadow {{ $styles['box'] }}">
            <div class="flex flex-wrap items-center gap-3">
                <span class="rounded px-3 py-1 text-lg font-bold {{ $styles['label'] }}">
                    {{ $styles['icon'] }} {{ $severity }}
                </span>
                <p class="text-lg font-bold {{ $styles['summary'] }}">{{ $inspection->ai_summary }}</p>
            </div>
            <p class="mt-2 text-sm text-gray-700">{{ $styles['action'] }}</p>
        </div>
    @elseif ($severity)
        <p class="text-sm text-gray-500">判定：{{ $severity }}（{{ $inspection->ai_summary }}）</p>
    @endif

    {{-- 判定の出どころ --}}
    <p class="mt-2 text-xs text-gray-500">
        @if ($isChanged)
            AI判定：{{ $inspection->ai_severity ?? 'なし' }} → 担当者判定：<span class="font-bold text-gray-700">{{ $inspection->final_severity }}</span>
            （{{ $inspection->severityChanger?->name ?? '不明' }}・{{ $inspection->severity_changed_at->format('Y/m/d H:i') }}）
        @elseif ($severity)
            ※ AIによる参考判定です。最終的な判断は担当者が行ってください。
        @endif
    </p>

    {{-- 判定の変更フォーム（入力エラー時は開いたまま） --}}
    <details class="mt-2" {{ $errors->hasAny(['severity', 'reason']) ? 'open' : '' }}>
        <summary class="cursor-pointer text-sm text-blue-600 hover:underline">判定を変更する</summary>

        <form method="POST" action="{{ route('inspections.severity.update', $inspection) }}"
            class="mt-2 grid gap-3 rounded bg-white p-4 shadow sm:grid-cols-4 sm:items-end">
            @csrf
            @method('PATCH')

            <div>
                <label for="severity" class="block text-sm text-gray-600">変更後の判定</label>
                <select name="severity" id="severity" class="mt-1 w-full rounded border border-gray-300 px-2 py-2 text-sm">
                    @foreach (\App\Models\Inspection::SEVERITIES as $option)
                        <option value="{{ $option }}" @selected(old('severity', $severity) === $option)>{{ $option }}</option>
                    @endforeach
                </select>
                @error('severity')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="reason" class="block text-sm text-gray-600">変更の理由</label>
                <input id="reason" type="text" name="reason" value="{{ old('reason') }}"
                    class="mt-1 w-full rounded border border-gray-300 px-2 py-2 text-sm">
                @error('reason')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">変更する</button>
        </form>
    </details>
</div>
