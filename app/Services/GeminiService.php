<?php

namespace App\Services;

use App\Models\Inspection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    public function analyzeInspection(string $note): array
    {
        $fallback = ['severity' => '未判定', 'summary' => 'AI判定に失敗しました'];

        $prompt = <<<PROMPT
あなたは医療機器の保守管理担当者です。次の始業点検の結果（項目ごとの結果と備考）を読み、重要度を判定して要約してください。

【判定基準】
- 要対応：次のいずれかに当てはまるもの
    ・患者や職員の安全に関わる異常（不要な被ばく、火傷、転倒、感染など）
    ・検査や撮影の品質に直接影響する異常
    ・放置すると重大な故障や停止につながる兆候
    （例：照射野ランプの不点灯（照射野を正しく絞れず、被ばく低減ができない）、MRIのヘリウム残量の急減、異音や異臭を伴う異常）
- 要観察：使用や安全に直ちに影響はないが、経過を記録して見守る必要があるもの
    （例：外装の軽い傷、表示の一時的なちらつき）
- 正常：使用に問題なし

「撮影は可能」と書かれていても、安全や被ばくに関わる場合は「要対応」とすること。
判断に迷う場合は、安全側（重いほう）に判定すること。

要約は50文字以内。
出力は {"severity": "...", "summary": "..."} のJSONのみ。

{$note}
PROMPT;

        try {
            $model = config('services.gemini.model');

            $response = Http::timeout(60)
                ->withHeaders(['x-goog-api-key' => config('services.gemini.key')])
                ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                    'contents' => [['parts' => [['text' => $prompt]]]],
                    'generationConfig' => ['responseMimeType' => 'application/json', 'thinkingConfig' => ['thinkingLevel' => 'low'],
                    ],
                ]);

            if ($response->failed()) {
                Log::error('Gemini API error', ['body' => $response->body()]);

                return $fallback;
            }

            $text = $response->json('candidates.0.content.parts.0.text');
            $result = json_decode($text, true);

            // AIの出力を鵜呑みにしない
            if (! is_array($result)
                || ! isset($result['severity'], $result['summary'])
                || ! in_array($result['severity'], Inspection::SEVERITIES, true)) {
                return $fallback;
            }

            return $result;
        } catch (\Throwable $e) {
            Log::error('Gemini API exception', ['message' => $e->getMessage()]);

            return $fallback;
        }
    }
}
