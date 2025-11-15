<?php

namespace App\Providers;

use App\Events\ClassificationNeedsReview;
use App\Events\ClassificationReviewed;
use App\Events\DocumentUploaded;
use App\Events\TaskCompleted;
use App\Listeners\CreateAuditLog;
use App\Listeners\NotifyReviewCompletion;
use App\Listeners\NotifyTaskCompletion;
use App\Listeners\ProcessUploadedDocument;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        DocumentUploaded::class => [
            ProcessUploadedDocument::class,
            CreateAuditLog::class,
        ],

        TaskCompleted::class => [
            NotifyTaskCompletion::class,
        ],

        ClassificationReviewed::class => [
            NotifyReviewCompletion::class,
            CreateAuditLog::class,
        ],

        ClassificationNeedsReview::class => [
            // Additional listeners can be added here
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
