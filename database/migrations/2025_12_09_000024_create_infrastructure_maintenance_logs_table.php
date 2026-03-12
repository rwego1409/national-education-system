<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('infrastructure_maintenance_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('infrastructure_item_id')->index();
            $table->string('type');
            $table->unsignedBigInteger('reported_by')->nullable();
            $table->timestamp('reported_at')->nullable();
            $table->text('details')->nullable();
            $table->decimal('cost', 12, 2)->nullable();
            $table->enum('status', ['pending','approved','rejected','in_progress','completed'])->default('pending');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->jsonb('evidence')->nullable();
            $table->timestamps();
            
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('infrastructure_maintenance_logs');
    }
};
