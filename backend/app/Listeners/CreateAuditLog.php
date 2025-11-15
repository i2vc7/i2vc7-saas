<?php

namespace App\Listeners;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Log;

class CreateAuditLog
{
    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        // This is a generic audit log listener
        // You can register it for multiple events

        try {
            $auditData = $this->extractAuditData($event);

            if ($auditData) {
                AuditLog::create($auditData);

                Log::debug('Audit log created', [
                    'action' => $auditData['action'],
                    'model_type' => $auditData['model_type'],
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to create audit log', [
                'event' => get_class($event),
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Extract audit data from event
     */
    private function extractAuditData(object $event): ?array
    {
        $data = [
            'user_id' => auth()->id(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ];

        // Map events to audit actions
        switch (get_class($event)) {
            case \App\Events\DocumentUploaded::class:
                $data['action'] = 'uploaded';
                $data['model_type'] = \App\Models\Document::class;
                $data['model_id'] = $event->document->id;
                $data['changes'] = [
                    'new' => [
                        'filename' => $event->document->filename,
                        'file_type' => $event->document->file_type,
                    ],
                ];
                break;

            case \App\Events\ClassificationReviewed::class:
                $data['action'] = 'reviewed';
                $data['model_type'] = \App\Models\Classification::class;
                $data['model_id'] = $event->classification->id;
                $data['changes'] = [
                    'old' => ['requires_review' => true],
                    'new' => [
                        'requires_review' => false,
                        'reviewed_at' => $event->classification->reviewed_at,
                    ],
                ];
                break;

            default:
                return null;
        }

        return $data;
    }
}
