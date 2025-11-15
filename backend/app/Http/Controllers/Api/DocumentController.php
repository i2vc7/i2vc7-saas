<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Document\UploadRequest;
use App\Models\Document;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Upload and process document
     */
    public function upload(UploadRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();

            $file = $request->file('file');
            $user = $request->user();

            // Generate unique filename
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs(
                'documents/' . $user->company_id,
                $filename,
                'private'
            );

            // Calculate file hash for duplicate detection
            $hash = hash_file('sha256', $file->getRealPath());

            // Check for duplicate
            $existingDocument = Document::where('company_id', $user->company_id)
                ->where('hash', $hash)
                ->first();

            if ($existingDocument) {
                Storage::disk('private')->delete($path);

                return response()->json([
                    'message' => 'This document has already been uploaded',
                    'existing_document' => $existingDocument,
                ], 409);
            }

            // Create document record
            $document = Document::create([
                'company_id' => $user->company_id,
                'user_id' => $user->id,
                'filename' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'hash' => $hash,
                'status' => 'uploaded',
                'uploaded_date' => now(),
            ]);

            // Create processing task
            $task = Task::create([
                'document_id' => $document->id,
                'type' => 'classification',
                'status' => 'pending',
                'priority' => $request->input('priority', 5),
                'attempts' => 0,
                'payload' => [
                    'expected_type' => $request->input('type'),
                ],
            ]);

            // TODO: Dispatch job to queue for AI processing
            // ProcessDocumentJob::dispatch($task);

            $document->markAsProcessing();

            DB::commit();

            return response()->json([
                'message' => 'Document uploaded successfully',
                'document' => $document,
                'task' => $task,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            if (isset($path)) {
                Storage::disk('private')->delete($path);
            }

            return response()->json([
                'message' => 'Upload failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all documents for company
     */
    public function index(Request $request): JsonResponse
    {
        $query = Document::where('company_id', $request->user()->company_id)
            ->with(['user', 'classification'])
            ->latest();

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->has('from_date')) {
            $query->whereDate('uploaded_date', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->whereDate('uploaded_date', '<=', $request->to_date);
        }

        $documents = $query->paginate($request->input('per_page', 20));

        return response()->json($documents);
    }

    /**
     * Get single document
     */
    public function show(Request $request, Document $document): JsonResponse
    {
        // Ensure user can only access their company's documents
        if ($document->company_id !== $request->user()->company_id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        $document->load(['user', 'classification.extractedData', 'tasks']);

        return response()->json([
            'document' => $document,
        ]);
    }

    /**
     * Download document file
     */
    public function download(Request $request, Document $document): mixed
    {
        // Ensure user can only access their company's documents
        if ($document->company_id !== $request->user()->company_id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        if (!Storage::disk('private')->exists($document->file_path)) {
            return response()->json([
                'message' => 'File not found',
            ], 404);
        }

        return Storage::disk('private')->download(
            $document->file_path,
            $document->filename
        );
    }

    /**
     * Delete document
     */
    public function destroy(Request $request, Document $document): JsonResponse
    {
        // Ensure user can only delete their company's documents
        if ($document->company_id !== $request->user()->company_id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        // Only allow deletion if admin
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Only administrators can delete documents',
            ], 403);
        }

        // Soft delete document
        $document->delete();

        return response()->json([
            'message' => 'Document deleted successfully',
        ]);
    }

    /**
     * Get document statistics
     */
    public function statistics(Request $request): JsonResponse
    {
        $companyId = $request->user()->company_id;

        $stats = [
            'total_documents' => Document::where('company_id', $companyId)->count(),
            'processing' => Document::where('company_id', $companyId)
                ->where('status', 'processing')->count(),
            'completed' => Document::where('company_id', $companyId)
                ->where('status', 'completed')->count(),
            'failed' => Document::where('company_id', $companyId)
                ->where('status', 'failed')->count(),
            'today' => Document::where('company_id', $companyId)
                ->whereDate('uploaded_date', today())->count(),
            'this_month' => Document::where('company_id', $companyId)
                ->whereMonth('uploaded_date', now()->month)
                ->whereYear('uploaded_date', now()->year)
                ->count(),
        ];

        return response()->json($stats);
    }
}
