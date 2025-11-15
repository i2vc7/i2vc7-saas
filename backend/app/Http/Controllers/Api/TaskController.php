<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Get all tasks for company
     */
    public function index(Request $request): JsonResponse
    {
        $query = Task::whereHas('document', function ($q) use ($request) {
            $q->where('company_id', $request->user()->company_id);
        })->with(['document', 'classification']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by type
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Filter by priority
        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }

        // Order by priority and created_at
        $query->orderBy('priority', 'desc')
            ->orderBy('created_at', 'desc');

        $tasks = $query->paginate($request->input('per_page', 20));

        return response()->json($tasks);
    }

    /**
     * Get single task
     */
    public function show(Request $request, Task $task): JsonResponse
    {
        // Ensure user can only access their company's tasks
        if ($task->document->company_id !== $request->user()->company_id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        $task->load(['document', 'classification.extractedData']);

        return response()->json([
            'task' => $task,
        ]);
    }

    /**
     * Retry failed task
     */
    public function retry(Request $request, Task $task): JsonResponse
    {
        // Ensure user can only retry their company's tasks
        if ($task->document->company_id !== $request->user()->company_id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        if (!$task->isFailed()) {
            return response()->json([
                'message' => 'Only failed tasks can be retried',
            ], 400);
        }

        $task->update([
            'status' => 'pending',
            'error_message' => null,
        ]);

        // TODO: Dispatch job to queue for AI processing
        // ProcessDocumentJob::dispatch($task);

        return response()->json([
            'message' => 'Task queued for retry',
            'task' => $task,
        ]);
    }

    /**
     * Cancel task
     */
    public function cancel(Request $request, Task $task): JsonResponse
    {
        // Ensure user can only cancel their company's tasks
        if ($task->document->company_id !== $request->user()->company_id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        if ($task->isCompleted() || $task->isFailed()) {
            return response()->json([
                'message' => 'Cannot cancel completed or failed tasks',
            ], 400);
        }

        $task->cancel();

        return response()->json([
            'message' => 'Task cancelled successfully',
            'task' => $task,
        ]);
    }

    /**
     * Get task statistics
     */
    public function statistics(Request $request): JsonResponse
    {
        $companyId = $request->user()->company_id;

        $stats = Task::whereHas('document', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return response()->json([
            'pending' => $stats['pending'] ?? 0,
            'processing' => $stats['processing'] ?? 0,
            'completed' => $stats['completed'] ?? 0,
            'failed' => $stats['failed'] ?? 0,
            'cancelled' => $stats['cancelled'] ?? 0,
        ]);
    }
}
