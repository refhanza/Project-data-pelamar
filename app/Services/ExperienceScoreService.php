<?php

namespace App\Services;

use App\Models\Application;

class ExperienceScoreService
{
    /**
     * Calculate experience score for an application
     */
    public function calculateScore(Application $application): int
    {
        // Get user's total experience years from all experience records
        $userExperienceYears = $application->user->experiences()->sum('years') ?? 0;
        $jobMinExperience = $application->job->min_experience ?? 0;

        // Base scoring algorithm
        if ($userExperienceYears >= $jobMinExperience) {
            // User meets minimum requirement
            $baseScore = 60;
            
            // Bonus points for exceeding minimum
            $exceeding = $userExperienceYears - $jobMinExperience;
            $bonusScore = min($exceeding * 5, 40); // Max 40 bonus points
            
            return min($baseScore + $bonusScore, 100);
        } else {
            // User doesn't meet minimum requirement
            $shortfall = $jobMinExperience - $userExperienceYears;
            $penalty = $shortfall * 10; // 10 points penalty per year short
            
            return max(30 - $penalty, 0); // Minimum 0 points
        }
    }

    /**
     * Calculate score for a user (alternative method)
     */
    public function calculateUserScore($user, $job): int
    {
        $userExperienceYears = $user->experiences()->sum('years') ?? 0;
        $jobMinExperience = $job->min_experience ?? 0;

        if ($userExperienceYears >= $jobMinExperience) {
            $baseScore = 60;
            $exceeding = $userExperienceYears - $jobMinExperience;
            $bonusScore = min($exceeding * 5, 40);
            
            return min($baseScore + $bonusScore, 100);
        } else {
            $shortfall = $jobMinExperience - $userExperienceYears;
            $penalty = $shortfall * 10;
            
            return max(30 - $penalty, 0);
        }
    }
}