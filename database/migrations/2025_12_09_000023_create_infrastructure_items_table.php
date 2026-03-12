<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('infrastructure_items', function (Blueprint $table) {
            $table->id();
            $table->string('item_code')->unique();
            $table->unsignedBigInteger('school_id')->nullable()->index();
            $table->unsignedBigInteger('ward_id')->nullable()->index();
            $table->unsignedBigInteger('district_id')->nullable()->index();
            $table->unsignedBigInteger('region_id')->nullable()->index();
            $table->string('category');
            $table->string('sub_category')->nullable();
            $table->string('name')->nullable();
            $table->enum('condition', ['new','good','fair','poor','condemned'])->default('good');
            $table->enum('status', ['active','under_repair','condemned','decommissioned','demolished','archived'])->default('active');
            $table->integer('quantity')->default(1);
            $table->integer('capacity')->nullable();
            $table->year('year_built')->nullable();
            $table->timestamp('last_inspection_at')->nullable();
            $table->date('next_maintenance_due')->nullable();
            $table->decimal('estimated_value', 12, 2)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->integer('photo_count')->default(0);
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
            
            $table->index('status');
            $table->index('condition');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('infrastructure_items');
    }
};
