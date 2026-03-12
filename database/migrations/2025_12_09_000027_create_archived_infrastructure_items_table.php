<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('archived_infrastructure_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('original_id')->nullable();
            $table->jsonb('data');
            $table->unsignedBigInteger('archived_by')->nullable();
            $table->timestamp('archived_at');
            $table->string('archive_reason')->nullable();
            $table->timestamp('retention_expires_at')->nullable();
            $table->timestamps();
            
            $table->index('original_id');
            $table->index('archived_at');
            $table->index('retention_expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('archived_infrastructure_items');
    }
};
