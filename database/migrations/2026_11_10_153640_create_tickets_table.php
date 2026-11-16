<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code')->unique();
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('technician_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            
            // Detail Perangkat & Kerusakan
            $table->string('device_type');
            $table->string('brand_model');
            $table->string('serial_number')->nullable();
            $table->enum('damage_category', [
                'Hardware - Screen',
                'Hardware - Battery/Power',
                'Software/OS',
                'Networking',
                'Physical Damage'
            ]);
            $table->text('problem_description');
            
            // Prioritas & Status
            $table->enum('priority', ['Low', 'Medium', 'High', 'Urgent'])->default('Low');
            $table->enum('status', [
                'Submitted',
                'In Diagnosis',
                'Waiting for Client Approval',
                'In Repair',
                'Cancelled',
                'Ready for Pickup',
                'Completed'
            ])->default('Submitted');
            
            // Rincian Biaya & Multiplier Prioritas
            $table->decimal('base_service_price', 12, 2)->default(0);
            $table->decimal('priority_multiplier', 4, 2)->default(1.00);
            $table->decimal('service_fee', 12, 2)->default(0);
            
            // Catatan, Multi-Item Sparepart (JSON), & Garansi
            $table->text('internal_notes')->nullable();
            $table->text('customer_notes')->nullable();
            $table->json('parts_list')->nullable(); // Menyimpan list banyak sparepart
            $table->string('parts_detail')->nullable(); // Ringkasan teks otomatis
            $table->decimal('parts_cost', 12, 2)->default(0);
            $table->decimal('total_cost', 12, 2)->default(0);
            
            // Informasi Garansi
            $table->string('warranty_period')->nullable();
            $table->text('warranty_terms')->nullable();
            
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};