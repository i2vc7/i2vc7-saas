<?php

namespace App\Listeners;

use App\Events\TaskCompleted;
use App\Jobs\NotifyUserJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class NotifyTaskCompletion implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(TaskCompleted $event): void
    {
        $task = $event->task;
        $document = $task->document;

        Log::info('Task completed, sending notifications', [
            'task_id' => $task->id,
            'document_id' => $document->id,
        ]);

        // Notify the user who uploaded the document
        NotifyUserJob::dispatch(
            $document->user,
            'document_completed',
            [
                'task_id' => $task->id,
                'document_id' => $document->id,
                'document_name' => $document->filename,
            ]
        );

        // If classification requires review, notify reviewers
        if ($task->classification && $task->classification->requires_review) {
            $company = $document->company;
            $reviewers = $company->users()
                ->whereIn('role', ['reviewer', 'admin'])
                ->get();

            foreach ($reviewers as $reviewer) {
                NotifyUserJob::dispatch(
                    $reviewer,
                    'classification_needs_review',
                    [
                        'classification_id' => $task->classification->id,
                        'document_id' => $document->id,
                        'document_name' => $document->filename,
                        'confidence_score' => (float) $task->classification->confidence_score,
                    ]
                );
            }
        }
    }
}
