<?php

namespace App\Services;

use App\Models\User;
use App\Models\JobPost;

class MatchHeuristic
{
    /**
     * Central heuristic: same formula as candidate dashboard.
     * Returns an int 0..100.
     */
    public static function compute(User $user, JobPost $job): int
    {
        // ----- candidate normalized -----
        $candSkills = collect(preg_split('/[,\n]+/', (string)($user->additional_skills ?? ''), -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn($s) => strtolower(trim($s)))->filter()->unique();

        $candLangs = collect(preg_split('/[,\n]+/', (string)($user->languages_known ?? ''), -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn($s) => strtolower(trim($s)))->filter()->unique();

        $candCountry = strtolower(trim((string)($user->country ?? '')));

        $candExpYears = is_numeric($user->total_work_experience ?? null)
            ? max(0.0, round(((float)$user->total_work_experience) / 12.0, 1)) // months→years
            : null;

        $pref = strtolower(trim((string)($user->preferred_job_role ?? '')));

        // ----- job normalized -----
        $jobSkills = collect(preg_split('/[,\n]+/', (string)($job->skills ?? ''), -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn($s) => strtolower(trim($s)))->filter()->unique();

        $jobTitle   = strtolower(trim((string)($job->job_title ?? '')));
        $jobCountry = strtolower(trim((string)($job->country ?? '')));

        // ----- weights -----
        $W_SKILL = 60.0;
        $W_EXP   = 25.0;
        $W_LOC   = 10.0;
        $W_LANG  = 5.0;

        // skills (0..60)
        $skillScore = 0.0;
        if ($jobSkills->isNotEmpty() && $candSkills->isNotEmpty()) {
            $overlap = $jobSkills->intersect($candSkills)->count();
            $skillScore = ($overlap / max(1, $jobSkills->count())) * $W_SKILL;
        }

        // experience (0..25)
        $expScore = 0.0;
        $reqYears = is_numeric($job->experience_years ?? null) ? (float)$job->experience_years : null;
        if ($reqYears !== null && $candExpYears !== null && $reqYears > 0) {
            $expScore = min(1.0, $candExpYears / $reqYears) * $W_EXP;
        }

        // location (0..10)
        $locScore = 0.0;
        if ($jobCountry !== '' && $candCountry !== '' && $jobCountry === $candCountry) {
            $locScore = $W_LOC;
        }

        // languages (0..5)
        $langScore = 0.0;
        $jobLangs = collect(preg_split('/[,\n]+/', (string)($job->languages ?? ''), -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn($s) => strtolower(trim($s)))->filter()->unique();
        if ($jobLangs->isNotEmpty() && $candLangs->isNotEmpty() && $jobLangs->intersect($candLangs)->isNotEmpty()) {
            $langScore = $W_LANG;
        }

        // base total without any freebies
        $total = $skillScore + $expScore + $locScore + $langScore;

        // preferred-title alignment penalty/bonus
        if ($pref !== '') {
            if ($jobTitle === $pref) {
                $total = min(100.0, $total + 8.0);          // exact match bonus
            } elseif (str_contains($jobTitle, $pref)) {
                $total = min(100.0, $total + 4.0);          // partial bonus
            } else {
                $total = max(0.0, $total * 0.60);           // mismatch penalty
            }
        }

        return (int) round(min(100.0, max(0.0, $total)));
    }
}
