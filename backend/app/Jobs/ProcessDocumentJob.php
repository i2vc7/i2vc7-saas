<?php

namespace App\Jobs;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProcessDocumentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [60, 120, 300]; // Retry after 1, 2, 5 minutes

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Task $task
    ) {
        // Set queue priority based on task priority
        $this->onQueue($task->priority >= 7 ? 'high' : 'default');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Mark task as processing
            $this->task->markAsProcessing();

            $document = $this->task->document;

            // Get file path
            $filePath = Storage::disk('private')->path($document->file_path);

            if (!file_exists($filePath)) {
                throw new \Exception('Document file not found: ' . $document->file_path);
            }

            // Prepare payload for AI worker
            $payload = [
                'task_id' => $this->task->id,
                'document_id' => $document->id,
                'file_path' => $filePath,
                'file_type' => $document->file_type,
                'expected_type' => $this->task->payload['expected_type'] ?? null,
                'callback_url' => url('/api/webhooks/classification'),
                'webhook_secret' => config('services.ai_worker.webhook_secret'),
            ];

            // Send to AI worker via HTTP or Queue
            // Option 1: HTTP API call to Python worker
            $response = Http::timeout(30)->post(
                config('services.ai_worker.url') . '/process',
                $payload
            );

            if (!$response->successful()) {
                throw new \Exception('AI worker request failed: ' . $response->body());
            }

            // Option 2: Push to Redis queue for Python worker to consume
            // This would be handled by pushing to a Redis list that Python consumes

            Log::info('Document sent to AI worker', [
                'task_id' => $this->task->id,
                'document_id' => $document->id,
            ]);

        } catch (\Exception $e) {
            Log::error('ProcessDocumentJob failed', [
                'task_id' => $this->task->id,
                'error' => $e->getMessage(),
                'attempt' => $this->attempts(),
            ]);

            // If final attempt, mark as failed
            if ($this->attempts() >= $this->tries) {
                $this->task->markAsFailed($e->getMessage());
                $this->task->document->update(['status' => 'failed']);
            }

            throw $e;
        }
    }

    /**
     * Handle job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('ProcessDocumentJob permanently failed', [
            'task_id' => $this->task->id,
            'error' => $exception->getMessage(),
        ]);

        $this->task->markAsFailed($exception->getMessage());
        $this->task->document->update(['status' => 'failed']);
    }
}
