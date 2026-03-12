<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('infrastructure_inspections', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('infrastructure_item_id')->index();
            $table->unsignedBigInteger('inspector_user_id')->nullable();
            $table->date('inspection_date');
            $table->enum('condition_at_inspection', ['new','good','fair','poor','condemned'])->nullable();
            $table->text('comments')->nullable();
            $table->jsonb('photos')->nullable();
            $table->text('recommendations')->nullable();
            $table->timestamps();
            
            $table->index('inspection_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('infrastructure_inspections');
    }
};
