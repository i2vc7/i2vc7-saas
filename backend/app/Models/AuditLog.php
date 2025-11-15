<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'changes',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'changes' => 'array',
    ];

    /**
     * Get the user who performed the action
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the auditable model
     */
    public function auditable(): MorphTo
    {
        return $this->morphTo('model');
    }

    /**
     * Get the old value for a specific field
     */
    public function getOldValue(string $field)
    {
        return data_get($this->changes, "old.{$field}");
    }

    /**
     * Get the new value for a specific field
     */
    public function getNewValue(string $field)
    {
        return data_get($this->changes, "new.{$field}");
    }

    /**
     * Check if a specific field was changed
     */
    public function wasFieldChanged(string $field): bool
    {
        return isset($this->changes['old'][$field]) || isset($this->changes['new'][$field]);
    }

    /**
     * Get all changed fields
     */
    public function getChangedFields(): array
    {
        $oldKeys = array_keys($this->changes['old'] ?? []);
        $newKeys = array_keys($this->changes['new'] ?? []);

        return array_unique(array_merge($oldKeys, $newKeys));
    }

    /**
     * Format the action as human-readable text
     */
    public function getFormattedAction(): string
    {
        $actions = [
            'created' => 'Created',
            'updated' => 'Updated',
            'deleted' => 'Deleted',
            'restored' => 'Restored',
            'reviewed' => 'Reviewed',
            'verified' => 'Verified',
            'uploaded' => 'Uploaded',
        ];

        return $actions[$this->action] ?? ucfirst($this->action);
    }

    /**
     * Get model name without namespace
     */
    public function getModelName(): string
    {
        return class_basename($this->model_type);
    }
}
