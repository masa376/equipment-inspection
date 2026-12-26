@props(['inspection', 'withSummary' => true])

@if ($inspection->severity)
    @php
        $color = match ($inspection->severity) {
            '要対応' => 'bg-red-100 text-red-700',
            '要観察' => 'bg-yellow-100 text-yellow-800',
            '正常'   => 'bg-green-100 text-green-700',
            default  => 'bg-gray-100 text-gray-600',
        };
    @endphp

    <div>
        <span class="inline-block whitespace-nowrap rounded px-2 py-1 text-xs font-medium {{ $color }}"
            title="{{ $inspection->ai_summary }}">
            {{ $inspection->final_severity ? '担当' : 'AI' }}：{{ $inspection->severity }}
        </span>

        @if ($withSummary)
            <p class="mt-1 text-sm text-gray-600">{{ $inspection->summary }}</p>
        @endif
    </div>
@else
    <span class="text-xs text-gray-400">ー</span>
@endif