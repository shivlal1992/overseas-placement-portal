<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiAnalytics
{
    public static function send(string $event, array $data = []): void
    {
        try {
            Http::timeout(2)
                ->withHeaders([
                    'X-Metrics-Key' => env('METRICS_API_KEY', ''),
                ])
                ->post(rtrim(env('AI_METRICS_BASE', 'http://127.0.0.1:8025'), '/').'/ingest', [
                    'event'   => $event,
                    'payload' => $data,
                    'ts'      => now()->toIso8601String(),
                ]);
        } catch (\Throwable $e) {
            // swallow; analytics must never break the UX
        }
    }

    /* ===== NEW: convenience helpers that post to /metrics/record (flat fields) ===== */

    public static function recordMatchEvent(string $event, int $matchesGenerated, ?float $accuracyPct = null): void
    {
        self::postRecord([
            'event'              => $event,
            'matches_generated'  => $matchesGenerated,
            'accuracy_pct'       => $accuracyPct,
            'ts'                 => now()->toIso8601String(),
        ]);
    }

    public static function recordLatency(string $event, int $latencyMs): void
    {
        self::postRecord([
            'event'       => $event,
            'latency_ms'  => $latencyMs,
            'ts'          => now()->toIso8601String(),
        ]);
    }

    private static function postRecord(array $payload): void
    {
        try {
            $base = rtrim(config('services.ai_metrics.url') ?? env('AI_METRICS_BASE', 'http://127.0.0.1:8025'), '/');
            $key  = config('services.ai_metrics.key') ?? env('METRICS_API_KEY', '');

            $req = Http::timeout(5);
            if (!empty($key)) {
                $req = $req->withHeaders(['X-Metrics-Key' => $key]);
            }

            $req->post($base . '/metrics/record', $payload);
        } catch (\Throwable $e) {
            Log::warning('AI metrics post failed', ['error' => $e->getMessage()]);
        }
    }

   public static function recordSummary(string $event, int $latencyMs, ?int $matchesGenerated, ?float $accuracyPct): void
{
    self::postRecord([
        'event'              => $event,
        'latency_ms'         => $latencyMs,
        'matches_generated'  => $matchesGenerated,
        'accuracy_pct'       => $accuracyPct,
        'ts'                 => now()->toIso8601String(),
    ]);
}
}
