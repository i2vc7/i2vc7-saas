<?php

namespace App\Listeners;

use App\Events\ClassificationReviewed;
use App\Jobs\NotifyUserJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class NotifyReviewCompletion implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(ClassificationReviewed $event): void
    {
        $classification = $event->classification;
        $document = $classification->document;

        Log::info('Classification reviewed, sending notifications', [
            'classification_id' => $classification->id,
            'reviewed_by' => $classification->reviewed_by,
        ]);

        // Notify the user who uploaded the document
        NotifyUserJob::dispatch(
            $document->user,
            'classification_reviewed',
            [
                'classification_id' => $classification->id,
                'document_id' => $document->id,
                'document_name' => $document->filename,
                'reviewed_by' => $classification->reviewer->name,
            ]
        );
    }
}
