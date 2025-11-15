<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Classification;
use App\Models\ExtractedData;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    /**
     * Receive classification results from AI worker
     */
    public function handleClassification(Request $request): JsonResponse
    {
        // Validate webhook signature/token if needed
        // if (!$this->validateWebhookSignature($request)) {
        //     return response()->json(['message' => 'Invalid signature'], 401);
        // }

        $validated = $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'status' => 'required|in:success,failed',
            'document_type' => 'nullable|string',
            'confidence_score' => 'nullable|numeric|min:0|max:1',
            'extracted_text' => 'nullable|array',
            'extracted_data' => 'nullable|array',
            'extracted_data.*.field_name' => 'required_with:extracted_data|string',
            'extracted_data.*.field_value' => 'required_with:extracted_data',
            'extracted_data.*.field_type' => 'nullable|string',
            'extracted_data.*.confidence' => 'nullable|numeric|min:0|max:1',
            'metadata' => 'nullable|array',
            'error_message' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $task = Task::findOrFail($validated['task_id']);

            if ($validated['status'] === 'success') {
                // Create classification record
                $classification = Classification::create([
                    'task_id' => $task->id,
                    'document_id' => $task->document_id,
                    'document_type' => $validated['document_type'] ?? 'other',
                    'confidence_score' => $validated['confidence_score'] ?? 0,
                    'requires_review' => ($validated['confidence_score'] ?? 0) < 0.7,
                    'metadata' => $validated['metadata'] ?? null,
                    'extracted_text' => $validated['extracted_text'] ?? null,
                ]);

                // Store extracted data
                if (isset($validated['extracted_data'])) {
                    foreach ($validated['extracted_data'] as $data) {
                        ExtractedData::create([
                            'classification_id' => $classification->id,
                            'field_name' => $data['field_name'],
                            'field_value' => $data['field_value'],
                            'field_type' => $data['field_type'] ?? 'string',
                            'confidence' => $data['confidence'] ?? null,
                            'is_verified' => false,
                        ]);
                    }
                }

                // Mark task and document as completed
                $task->markAsCompleted();
                $task->document->markAsCompleted();

                Log::info('Classification completed', [
                    'task_id' => $task->id,
                    'document_id' => $task->document_id,
                    'document_type' => $classification->document_type,
                    'confidence' => $classification->confidence_score,
                ]);

                // TODO: Trigger event for real-time notifications
                // event(new ClassificationCompleted($classification));

                DB::commit();

                return response()->json([
                    'message' => 'Classification received successfully',
                    'classification_id' => $classification->id,
                ]);
            } else {
                // Handle failed classification
                $task->markAsFailed($validated['error_message'] ?? 'Unknown error');
                $task->document->update(['status' => 'failed']);

                Log::error('Classification failed', [
                    'task_id' => $task->id,
                    'error' => $validated['error_message'] ?? 'Unknown error',
                ]);

                DB::commit();

                return response()->json([
                    'message' => 'Failure status received',
                ]);
            }
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Webhook processing failed', [
                'error' => $e->getMessage(),
                'request' => $request->all(),
            ]);

            return response()->json([
                'message' => 'Webhook processing failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Health check endpoint for AI worker
     */
    public function health(): JsonResponse
    {
        return response()->json([
            'status' => 'healthy',
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Validate webhook signature (optional security measure)
     */
    private function validateWebhookSignature(Request $request): bool
    {
        $signature = $request->header('X-Webhook-Signature');
        $secret = config('services.ai_worker.webhook_secret');

        if (!$signature || !$secret) {
            return false;
        }

        $expectedSignature = hash_hmac('sha256', $request->getContent(), $secret);

        return hash_equals($expectedSignature, $signature);
    }
}
