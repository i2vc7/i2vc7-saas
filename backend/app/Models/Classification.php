<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classification extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'document_id',
        'document_type',
        'confidence_score',
        'requires_review',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
        'metadata',
        'extracted_text',
    ];

    protected $casts = [
        'confidence_score' => 'decimal:4',
        'requires_review' => 'boolean',
        'reviewed_at' => 'datetime',
        'metadata' => 'array',
        'extracted_text' => 'array',
    ];

    /**
     * Get the task that created this classification
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * Get the document being classified
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    /**
     * Get the user who reviewed this classification
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Get all extracted data for this classification
     */
    public function extractedData(): HasMany
    {
        return $this->hasMany(ExtractedData::class);
    }

    /**
     * Check if classification needs review
     */
    public function needsReview(): bool
    {
        return $this->requires_review;
    }

    /**
     * Check if classification has been reviewed
     */
    public function isReviewed(): bool
    {
        return $this->reviewed_at !== null;
    }

    /**
     * Mark as reviewed
     */
    public function markAsReviewed(int $userId, ?string $notes = null): void
    {
        $this->update([
            'requires_review' => false,
            'reviewed_by' => $userId,
            'reviewed_at' => now(),
            'review_notes' => $notes,
        ]);
    }

    /**
     * Check if confidence is high
     */
    public function isHighConfidence(float $threshold = 0.9): bool
    {
        return $this->confidence_score >= $threshold;
    }

    /**
     * Check if confidence is low
     */
    public function isLowConfidence(float $threshold = 0.7): bool
    {
        return $this->confidence_score < $threshold;
    }
}
