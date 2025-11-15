<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExtractedData extends Model
{
    use HasFactory;

    protected $table = 'extracted_data';

    protected $fillable = [
        'classification_id',
        'field_name',
        'field_value',
        'field_type',
        'confidence',
        'is_verified',
        'verified_by',
        'original_value',
    ];

    protected $casts = [
        'confidence' => 'decimal:4',
        'is_verified' => 'boolean',
    ];

    /**
     * Get the classification this data belongs to
     */
    public function classification(): BelongsTo
    {
        return $this->belongsTo(Classification::class);
    }

    /**
     * Get the user who verified this data
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Mark as verified
     */
    public function markAsVerified(int $userId): void
    {
        $this->update([
            'is_verified' => true,
            'verified_by' => $userId,
        ]);
    }

    /**
     * Update value and mark as corrected
     */
    public function correct(string $newValue, int $userId): void
    {
        $this->update([
            'original_value' => $this->field_value,
            'field_value' => $newValue,
            'is_verified' => true,
            'verified_by' => $userId,
        ]);
    }

    /**
     * Check if data was corrected
     */
    public function wasCorrected(): bool
    {
        return $this->original_value !== null;
    }
}
