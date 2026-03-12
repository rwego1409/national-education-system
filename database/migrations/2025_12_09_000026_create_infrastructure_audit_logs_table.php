<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('infrastructure_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('infrastructure_item_id')->index();
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('actor_role')->nullable();
            $table->string('event');
            $table->jsonb('changes')->nullable();
            $table->jsonb('evidence_refs')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('infrastructure_audit_logs');
    }
};
