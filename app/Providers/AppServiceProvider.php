<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Applicant;
use App\Models\Application;
use App\Services\ExperienceScoreService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register ExperienceScoreService
        $this->app->singleton(ExperienceScoreService::class, function ($app) {
            return new ExperienceScoreService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Event listener: Auto-create applicant profile when user registered
        User::created(function ($user) {
            if ($user->isApplicant()) {
                Applicant::create([
                    'user_id' => $user->id,
                    'phone' => '',
                    'address' => '',
                    'date_of_birth' => null,
                    'education' => '',
                    'skills' => '',
                ]);
            }
        });

        // Event listener: Auto-calculate score when application created
        Application::created(function ($application) {
            // Make sure user has applicant profile
            if (!$application->user->applicant) {
                Applicant::create([
                    'user_id' => $application->user->id,
                    'phone' => '',
                    'address' => '',
                    'date_of_birth' => null,
                    'education' => '',
                    'skills' => '',
                ]);
                // Refresh the relationship
                $application->user->load('applicant');
            }

            $scoreService = app(ExperienceScoreService::class);
            $score = $scoreService->calculateScore($application);
            
            $application->update([
                'experience_score' => $score
            ]);
        });
    }
}