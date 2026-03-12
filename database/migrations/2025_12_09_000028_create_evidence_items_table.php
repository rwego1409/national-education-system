<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evidence_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // 'death_certificate', 'pension_letter', 'termination_letter', 'transfer_letter', etc.
            $table->string('file_path'); // Storage path: storage/app/private/lifecycle/{user_id}/{status}/filename
            $table->string('mime_type');
            $table->unsignedBigInteger('file_size');
            
            // Uploaded by
            $table->foreignId('uploaded_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('uploaded_at');
            
            // Verified by (DEO/REO)
            $table->foreignId('verified_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->string('verification_status')->default('pending'); // pending, verified, rejected
            $table->text('verification_notes')->nullable();
            
            // Metadata
            $table->enum('lifecycle_status', ['active', 'retired', 'deceased', 'transferred', 'terminated', 'graduated'])->nullable();
            $table->json('metadata')->nullable(); // Additional context (page count, document type, etc.)
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['user_id', 'type']);
            $table->index(['verification_status']);
            $table->index(['lifecycle_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evidence_items');
    }
};
