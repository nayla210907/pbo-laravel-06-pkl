<?php

namespace App\Providers;

use App\Models\Company;
use App\Models\Evaluation;
use App\Models\Logbook;
use App\Models\Mentor;
use App\Models\Registration;
use App\Models\Student;
use App\Policies\CompanyPolicy;
use App\Policies\EvaluationPolicy;
use App\Policies\LogbookPolicy;
use App\Policies\MentorPolicy;
use App\Policies\RegistrationPolicy;
use App\Policies\StudentPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Student::class, StudentPolicy::class);
        Gate::policy(Company::class, CompanyPolicy::class);
        Gate::policy(Mentor::class, MentorPolicy::class);
        Gate::policy(Registration::class, RegistrationPolicy::class);
        Gate::policy(Logbook::class, LogbookPolicy::class);
        Gate::policy(Evaluation::class, EvaluationPolicy::class);
    }
}
