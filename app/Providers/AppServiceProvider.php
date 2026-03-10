<?php

namespace App\Providers;

use App\Repositories\Contracts\ApplicationRepositoryInterface;
use App\Repositories\Contracts\JobAnnouncementRepositoryInterface;
use App\Repositories\Contracts\JobRequirementRepositoryInterface;
use App\Repositories\Eloquent\ApplicationRepository;
use App\Repositories\Eloquent\JobAnnouncementRepository;
use App\Repositories\Eloquent\JobRequirementRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(JobRequirementRepositoryInterface::class, JobRequirementRepository::class);
        $this->app->bind(JobAnnouncementRepositoryInterface::class, JobAnnouncementRepository::class);
        $this->app->bind(ApplicationRepositoryInterface::class, ApplicationRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
