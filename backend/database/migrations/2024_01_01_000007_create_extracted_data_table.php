<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('extracted_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classification_id')->constrained()->onDelete('cascade');
            $table->string('field_name'); // e.g., 'invoice_number', 'total_amount', 'vendor_name'
            $table->text('field_value');
            $table->string('field_type')->default('string'); // string, number, date, currency
            $table->decimal('confidence', 5, 4)->default(0);
            $table->boolean('is_verified')->default(false);
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('original_value')->nullable(); // if corrected by user
            $table->timestamps();

            $table->index('classification_id');
            $table->index('field_name');
            $table->index(['is_verified', 'confidence']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('extracted_data');
    }
};
