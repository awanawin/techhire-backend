<?php

namespace App\Providers;

use App\Models\ApplicantProfile;
use App\Models\ApplicantSkill;
use App\Models\Application;
use App\Models\ApplicationFile;
use App\Models\InterviewInvitation;
use App\Policies\ActivityPolicy;
use Filament\Actions\MountableAction;
use Filament\Notifications\Livewire\Notifications;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\VerticalAlignment;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\ValidationException;
use Spatie\Activitylog\Models\Activity;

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
        RateLimiter::for('login', fn ($request) => [
            Limit::perMinute(5)->by(strtolower((string) $request->input('email')) . '|' . $request->ip()),
            Limit::perMinute(30)->by($request->ip()),
        ]);
        RateLimiter::for('registration', fn ($request) => Limit::perMinute(5)->by($request->ip()));
        Gate::before(function ($user, $ability, $arguments) {
            $model = $arguments[0] ?? null;
            $class = is_object($model) ? get_class($model) : $model;
            if (in_array($user->role, ['ADMIN', 'SUPER_ADMIN']) && in_array($class, [Application::class, ApplicationFile::class, ApplicantProfile::class, ApplicantSkill::class, InterviewInvitation::class])) {
                return false;
            }

            return null;
        });
        Gate::policy(Activity::class, ActivityPolicy::class);
        Page::formActionsAlignment(Alignment::Right);
        Notifications::alignment(Alignment::End);
        Notifications::verticalAlignment(VerticalAlignment::End);
        Page::$reportValidationErrorUsing = function (ValidationException $exception) {
            Notification::make()
                ->title($exception->getMessage())
                ->danger()
                ->send();
        };
        MountableAction::configureUsing(function (MountableAction $action) {
            $action->modalFooterActionsAlignment(Alignment::Right);
        });
    }
}
