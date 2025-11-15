<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotifyUserJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 2;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public User $user,
        public string $type,
        public array $data
    ) {
        $this->onQueue('notifications');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            switch ($this->type) {
                case 'document_completed':
                    $this->sendDocumentCompletedNotification();
                    break;

                case 'document_failed':
                    $this->sendDocumentFailedNotification();
                    break;

                case 'classification_needs_review':
                    $this->sendReviewNeededNotification();
                    break;

                case 'classification_reviewed':
                    $this->sendClassificationReviewedNotification();
                    break;

                default:
                    Log::warning('Unknown notification type', [
                        'type' => $this->type,
                        'user_id' => $this->user->id,
                    ]);
            }

            Log::info('Notification sent', [
                'type' => $this->type,
                'user_id' => $this->user->id,
            ]);

        } catch (\Exception $e) {
            Log::error('NotifyUserJob failed', [
                'type' => $this->type,
                'user_id' => $this->user->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Send document completed notification
     */
    private function sendDocumentCompletedNotification(): void
    {
        // TODO: Send email using Mail facade
        // Mail::to($this->user)->send(new DocumentProcessedMail($this->data));

        // TODO: Push notification via WebSockets/Pusher
        // broadcast(new DocumentProcessedEvent($this->data));

        Log::info('Document completed notification', [
            'user_id' => $this->user->id,
            'document_id' => $this->data['document_id'] ?? null,
        ]);
    }

    /**
     * Send document failed notification
     */
    private function sendDocumentFailedNotification(): void
    {
        Log::info('Document failed notification', [
            'user_id' => $this->user->id,
            'document_id' => $this->data['document_id'] ?? null,
        ]);
    }

    /**
     * Send review needed notification
     */
    private function sendReviewNeededNotification(): void
    {
        // Only notify reviewers and admins
        if (!$this->user->isReviewer() && !$this->user->isAdmin()) {
            return;
        }

        Log::info('Review needed notification', [
            'user_id' => $this->user->id,
            'classification_id' => $this->data['classification_id'] ?? null,
        ]);
    }

    /**
     * Send classification reviewed notification
     */
    private function sendClassificationReviewedNotification(): void
    {
        Log::info('Classification reviewed notification', [
            'user_id' => $this->user->id,
            'classification_id' => $this->data['classification_id'] ?? null,
        ]);
    }
}
