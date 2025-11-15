<?php

namespace App\Listeners;

use App\Events\DocumentUploaded;
use App\Jobs\ProcessDocumentJob;
use App\Models\Task;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class ProcessUploadedDocument implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(DocumentUploaded $event): void
    {
        $document = $event->document;

        Log::info('Processing uploaded document', [
            'document_id' => $document->id,
            'filename' => $document->filename,
        ]);

        // Find or create processing task
        $task = Task::firstOrCreate(
            [
                'document_id' => $document->id,
                'type' => 'classification',
            ],
            [
                'status' => 'pending',
                'priority' => 5,
                'attempts' => 0,
            ]
        );

        // Dispatch job to process document
        ProcessDocumentJob::dispatch($task);
    }
}
