<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->onDelete('cascade');
            $table->foreignId('document_id')->constrained()->onDelete('cascade');
            $table->enum('document_type', [
                'invoice',
                'receipt',
                'purchase_order',
                'expense_report',
                'bank_statement',
                'payroll',
                'contract',
                'other'
            ]);
            $table->decimal('confidence_score', 5, 4)->default(0); // 0.0000 to 1.0000
            $table->boolean('requires_review')->default(false);
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->jsonb('metadata')->nullable(); // AI-specific metadata
            $table->jsonb('extracted_text')->nullable(); // OCR result
            $table->timestamps();

            $table->index(['document_id', 'document_type']);
            $table->index('requires_review');
            $table->index('confidence_score');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classifications');
    }
};
