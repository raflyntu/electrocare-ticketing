<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('service_name');
            $table->enum('device_type', ['Laptop', 'Smartphone', 'PC Desktop', 'Tablet']);
            $table->enum('damage_category', [
                'Hardware - Screen',
                'Hardware - Battery/Power',
                'Software/OS',
                'Networking',
                'Physical Damage'
            ]);
            $table->decimal('base_price', 12, 2);
            $table->string('estimated_duration')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};