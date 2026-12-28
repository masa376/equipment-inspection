@use('App\Enums\InputType')
@use('Illuminate\Support\Str')

@php
    $weekdays = ['日', '月', '火', '水', '木', '金', '土'];
    $days = range(1, $start->daysInMonth);
    $fontPath = resource_path('fonts/NotoSansJP-Regular.ttf');
@endphp

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <style>
        @font-face {
            font-family: 'NotoSansJP';
            font-weight: normal;
            src: url('{{ $fontPath }}') format('truetype');
        }
        @font-face {
            font-family: 'NotoSansJP';
            font-weight: bold;
            src: url('{{ $fontPath }}') format('truetype');
        }
        @page { margin: 12mm 10mm; }
        body { font-family: 'NotoSansJP'; font-size: 8px; color: #222; }
        h1 { font-size: 14px; margin: 0 0 6px; }
        .meta { font-size: 9px; margin-bottom: 6px; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { border: 0.5px solid #555; text-align: center; padding: 3px 2px; }
        th { background: #f0f0f0; font-weight: normal; }
        .day { width: 22px; }
        .judge { width: 40px; }
        .staff { width: 44px; }
        .note { width: 150px; }
        .range { font-size: 7px; color: #666; }
        tr.weekend td { background: #f5f5f5; }
        .sun { color: #c00; }
        .sat { color: #06c; }
        .ng { color: #c00; }
        td.note-cell { text-align: left; font-size: 7px; line-height: 1.4; word-break: break-all(); overflow-wrap: break-word; }
        tr { page-break-inside: avoid; }
        .sign { margin-top: 12px; text-align: right; font-size: 10px; }
        .sign span { display: inline-block; width: 120px; border-bottom: 0.5px; solid #222; }
    </style>
</head>
<body>
    <h1>{{ $equipment->name }} ({{ $equipment->modality->label() }}) 始業点検表 {{ $start->format('Y年n月') }}</h1>
    <p class="meta">
        設置場所：{{ $equipment->location ?? 'ー' }}
            出力日時：{{ now()->format('Y/m/d H:i') }}
    </p>

    <table>
        <thead>
            <tr>
                <th class="day">日</th>
                <th class="day">曜日</th>
                @foreach ($checkItems as $item)
                    <th>
                        {{ $item->label }}
                        @if ($item->input_type === InputType::Number)
                            ({{ $item->unit }}) <br>
                            <span class="range">{{ $item->min_value }}～{{ $item->max_value }}</span>
                        @endif
                    </th>
                @endforeach
                <th class="judge">総合判定</th>
                <th class="staff">担当</th>
                <th class="note">備考</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($days as $day)
                @php
                    $date = $start->day($day);
                    $inspection = $inspections->get($day);
                @endphp
                <tr class="{{ $date->isWeekend() ? 'weekend' : '' }}">
                    {{-- 日・曜日 --}}
                    <td>{{ $day }}</td>
                    <td class="{{ $date->isSunday() ? 'sun' : ($date->isSaturday() ? 'sat' : '') }}">
                        {{ $weekdays[$date->dayOfWeek] }}
                    </td>

                    {{-- 項目ごとの結果 --}}
                    @foreach ($checkItems as $item)
                        @php
                            $result = $inspection?->results->firstWhere('check_item_id', $item->id);
                        @endphp
                        <td class="{{ $result && ! $result->is_ok ? 'ng' : '' }}">
                            @if ($result)
                                @if ($item->input_type === InputType::Check)
                                    {{ $result->value === '1' ? 'o' : 'x' }}
                                @else
                                    {{ $result->value }}
                                @endif
                            @endif
                        </td>
                    @endforeach

                    {{-- 総合判定・担当・備考 --}}
                    <td class="{{ $inspection && ! $inspection->is_ok ? 'ng' : '' }}">
                        @if ($inspection)
                            {{ $inspection->is_ok ? 'o' : 'x' }}
                        @endif
                    </td>
                    <td>{{ Str::afterLast($inspection?->user->name ?? '', ' ') }}</td>
                    <td class="note-cell">{!! nl2br(e($inspection?->note ?? '')) !!}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="sign">確認者：<span></span> 印</p>
</body>
</html>