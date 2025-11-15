<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Classification\ReviewRequest;
use App\Models\Classification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClassificationController extends Controller
{
    /**
     * Get all classifications requiring review
     */
    public function pendingReview(Request $request): JsonResponse
    {
        $classifications = Classification::whereHas('document', function ($q) use ($request) {
            $q->where('company_id', $request->user()->company_id);
        })
            ->where('requires_review', true)
            ->whereNull('reviewed_at')
            ->with(['document', 'extractedData'])
            ->latest()
            ->paginate($request->input('per_page', 20));

        return response()->json($classifications);
    }

    /**
     * Get all reviewed classifications
     */
    public function reviewed(Request $request): JsonResponse
    {
        $classifications = Classification::whereHas('document', function ($q) use ($request) {
            $q->where('company_id', $request->user()->company_id);
        })
            ->whereNotNull('reviewed_at')
            ->with(['document', 'extractedData', 'reviewer'])
            ->latest('reviewed_at')
            ->paginate($request->input('per_page', 20));

        return response()->json($classifications);
    }

    /**
     * Get single classification
     */
    public function show(Request $request, Classification $classification): JsonResponse
    {
        // Ensure user can only access their company's classifications
        if ($classification->document->company_id !== $request->user()->company_id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        $classification->load([
            'document',
            'task',
            'extractedData',
            'reviewer',
        ]);

        return response()->json([
            'classification' => $classification,
        ]);
    }

    /**
     * Review and approve classification
     */
    public function review(ReviewRequest $request, Classification $classification): JsonResponse
    {
        // Ensure user can only review their company's classifications
        if ($classification->document->company_id !== $request->user()->company_id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        // Check if user has reviewer role
        if (!$request->user()->isReviewer() && !$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Only reviewers and administrators can review classifications',
            ], 403);
        }

        if ($classification->isReviewed()) {
            return response()->json([
                'message' => 'This classification has already been reviewed',
            ], 400);
        }

        try {
            DB::beginTransaction();

            // Apply corrections if provided
            if ($request->has('corrections')) {
                foreach ($request->corrections as $correction) {
                    $extractedData = $classification->extractedData()
                        ->where('field_name', $correction['field_name'])
                        ->first();

                    if ($extractedData) {
                        $extractedData->correct(
                            $correction['new_value'],
                            $request->user()->id
                        );
                    }
                }
            }

            // Mark classification as reviewed
            $classification->markAsReviewed(
                $request->user()->id,
                $request->input('notes')
            );

            DB::commit();

            return response()->json([
                'message' => 'Classification reviewed successfully',
                'classification' => $classification->fresh(['extractedData', 'reviewer']),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Review failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Verify extracted data field
     */
    public function verifyField(Request $request, Classification $classification, int $fieldId): JsonResponse
    {
        // Ensure user can only verify their company's data
        if ($classification->document->company_id !== $request->user()->company_id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        $extractedData = $classification->extractedData()->findOrFail($fieldId);

        if ($extractedData->is_verified) {
            return response()->json([
                'message' => 'Field already verified',
            ], 400);
        }

        $extractedData->markAsVerified($request->user()->id);

        return response()->json([
            'message' => 'Field verified successfully',
            'data' => $extractedData,
        ]);
    }

    /**
     * Get classification statistics
     */
    public function statistics(Request $request): JsonResponse
    {
        $companyId = $request->user()->company_id;

        $stats = [
            'total' => Classification::whereHas('document', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })->count(),

            'pending_review' => Classification::whereHas('document', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })
                ->where('requires_review', true)
                ->whereNull('reviewed_at')
                ->count(),

            'reviewed' => Classification::whereHas('document', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })
                ->whereNotNull('reviewed_at')
                ->count(),

            'high_confidence' => Classification::whereHas('document', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })
                ->where('confidence_score', '>=', 0.9)
                ->count(),

            'low_confidence' => Classification::whereHas('document', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })
                ->where('confidence_score', '<', 0.7)
                ->count(),
        ];

        return response()->json($stats);
    }
}
