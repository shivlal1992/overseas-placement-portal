<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\JobPost;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function welcome()
    {
        $totalCandidates = User::where('role', 'user')->count();
        $activeJobs = JobPost::where('status', 'Active')->count();
        $placements = JobApplication::where('status', 'Selected')->count();
        
            // 1) Try to read the exact object the admin page caches
    $platform = Cache::get('ai_metrics.dashboard');

    // 2) If it isn’t there yet, fetch once and cache exactly like admin does
    if (!$platform) {
        $platform = [
            'accuracy_pct'     => null,
            'avg_response_sec' => null,
            'matches'          => null,
            'source'           => null,
        ];

        try {
            $base = rtrim(config('services.ai_metrics.url'), '/');  // e.g. http://127.0.0.1:8025
            $key  = config('services.ai_metrics.key');

            $req = Http::timeout(10);
            if (!empty($key)) {
                $req = $req->withHeaders(['X-Metrics-Key' => $key]);
            }

            $resp = $req->get($base . '/metrics/ai', [
                'from' => now()->subDays(30)->toDateString(),
                'to'   => now()->toDateString(),
            ]);

            if ($resp->ok()) {
                $data = $resp->json() ?? [];
                $platform = [
                    'accuracy_pct'     => isset($data['match_accuracy'])      ? (float) $data['match_accuracy']      : null,
                    'avg_response_sec' => isset($data['avg_response_time_s']) ? (float) $data['avg_response_time_s'] : null,
                    'matches'          => isset($data['matches_generated'])   ? (int)   $data['matches_generated']   : null,
                    'source'           => $data['source'] ?? 'ai_analytics',
                ];
                Cache::put('ai_metrics.dashboard', $platform, 30);
            }
        } catch (\Throwable $__) {
            // ignore; we'll fall back below
        }
    }

    // 3) Use the same accuracy value; fall back safely
    $matchAccuracy = isset($platform['accuracy_pct']) && $platform['accuracy_pct'] !== null
        ? (float) $platform['accuracy_pct']
        : 95.0;


        return view('welcome', compact('totalCandidates', 'activeJobs', 'placements', 'matchAccuracy'));
    }
}
