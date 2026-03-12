<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('asset_code')->unique();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->foreignId('ward_id')->constrained()->onDelete('cascade');
            $table->foreignId('district_id')->constrained()->onDelete('cascade');
            $table->foreignId('region_id')->constrained()->onDelete('cascade');
            
            // Asset details
            $table->string('category'); // e.g., 'ICT Equipment', 'Furniture', 'Vehicles', 'Books', 'Sports Equipment'
            $table->string('sub_category')->nullable(); // e.g., 'Desktop Computer', 'Desk', 'Textbook'
            $table->string('name'); // e.g., 'Dell OptiPlex Desktop', 'Student Desk'
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable();
            
            // Status and condition
            $table->enum('condition', ['new', 'excellent', 'good', 'fair', 'poor', 'broken'])->default('good');
            $table->enum('status', ['in_use', 'available', 'under_repair', 'condemned', 'lost', 'disposed'])->default('in_use');
            
            // Quantity and value
            $table->integer('quantity')->default(1);
            $table->decimal('unit_value', 12, 2)->nullable(); // Value per unit
            $table->decimal('total_value', 12, 2)->nullable(); // Total value (unit_value * quantity)
            
            // Dates
            $table->date('purchase_date')->nullable();
            $table->date('warranty_expiry')->nullable();
            $table->date('last_maintenance_date')->nullable();
            $table->date('next_maintenance_due')->nullable();
            
            // Assignment
            $table->foreignId('assigned_to_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('location_description')->nullable(); // e.g., 'Standard 1 Classroom', 'Computer Lab'
            
            // Additional info
            $table->text('notes')->nullable();
            $table->string('supplier')->nullable();
            $table->string('invoice_number')->nullable();
            $table->integer('photo_count')->default(0);
            
            // Audit fields
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            
            $table->softDeletes();
            $table->timestamps();
            
            // Indexes
            $table->index(['school_id', 'category']);
            $table->index(['status', 'condition']);
            $table->index('asset_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};

