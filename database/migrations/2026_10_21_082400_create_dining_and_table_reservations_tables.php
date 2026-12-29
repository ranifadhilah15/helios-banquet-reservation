<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Table dining_packages
        Schema::create('dining_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('min_pax')->default(2);
            $table->unsignedInteger('max_pax')->default(2);
            $table->text('description')->nullable();
            $table->json('menu_inclusions')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Table table_reservations
        Schema::create('table_reservations', function (Blueprint $table) {
            $table->id();
            $table->string('reservation_code', 20)->unique();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('dining_package_id')->nullable()->constrained('dining_packages')->nullOnDelete();
            $table->date('reservation_date')->index();
            $table->string('reservation_time', 10);
            $table->unsignedInteger('pax');
            $table->enum('table_area', ['INDOOR_MAIN', 'ROMANTIC_WINDOW', 'VIP_ROOM', 'OUTDOOR_TERRACE'])->default('INDOOR_MAIN');
            $table->string('table_number', 25)->nullable();
            $table->enum('status', ['PENDING', 'CONFIRMED', 'SEATED', 'COMPLETED', 'CANCELLED'])->default('PENDING')->index();
            $table->text('special_requests')->nullable();
            $table->decimal('total_price', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_reservations');
        Schema::dropIfExists('dining_packages');
    }
};
