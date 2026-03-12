<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('school_prem')->unique();
            $table->string('emis_code')->nullable()->unique();
            $table->string('name');
            $table->string('type')->nullable();
            $table->string('ownership')->nullable();
            $table->string('level')->nullable();
            $table->unsignedBigInteger('ward_id')->index();
            $table->unsignedBigInteger('district_id')->index();
            $table->unsignedBigInteger('region_id')->index();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->text('address')->nullable();
            $table->unsignedBigInteger('headteacher_user_id')->nullable()->index();
            $table->timestamp('registered_at')->nullable();
            $table->timestamps();

            $table->foreign('ward_id')->references('id')->on('wards')->onDelete('cascade');
            $table->foreign('district_id')->references('id')->on('districts')->onDelete('cascade');
            $table->foreign('region_id')->references('id')->on('regions')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
