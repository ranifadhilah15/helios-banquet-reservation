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
        // 1. Tabel customers
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->index();
            $table->string('phone_number', 25)->index();
            $table->text('address')->nullable();
            $table->timestamps();
        });

        // 2. Tabel event_packages
        Schema::create('event_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->decimal('price_per_pax', 12, 2);
            $table->unsignedInteger('min_pax')->default(50);
            $table->text('description')->nullable();
            $table->json('facilities_included')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Tabel reservations
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('reservation_code', 20)->unique();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('package_id')->nullable()->constrained('event_packages')->nullOnDelete();
            $table->date('event_date')->index();
            $table->enum('session', ['MORNING', 'EVENING', 'FULL_DAY'])->default('EVENING');
            $table->unsignedInteger('estimated_pax');
            $table->enum('reservation_type', ['INQUIRY', 'LOCK_DATE'])->default('INQUIRY');
            $table->enum('status', ['PENDING', 'CONFIRMED', 'CANCELLED'])->default('PENDING')->index();
            $table->text('special_requests')->nullable();
            $table->decimal('total_amount', 14, 2)->nullable();
            $table->timestamps();
        });

        // 4. Tabel calendar_schedules
        Schema::create('calendar_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->nullable()->constrained('reservations')->nullOnDelete();
            $table->date('schedule_date')->index();
            $table->enum('session', ['MORNING', 'EVENING', 'FULL_DAY']);
            $table->enum('status', ['AVAILABLE', 'PENDING_HOLD', 'BOOKED', 'BLOCKED_MANUAL'])->default('AVAILABLE')->index();
            $table->string('blocked_reason')->nullable();
            $table->timestamps();

            $table->unique(['schedule_date', 'session'], 'unique_schedule_slot');
        });

        // 5. Tabel gallery_events
        Schema::create('gallery_events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('category', ['WEDDING', 'CORPORATE', 'BIRTHDAY', 'GALA_DINNER', 'OTHER'])->index();
            $table->date('event_date');
            $table->unsignedInteger('pax_count')->nullable();
            $table->string('image_path');
            $table->text('caption')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        // 6. Tabel payments
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();
            $table->enum('payment_type', ['DOWN_PAYMENT', 'FULL_PAYMENT'])->default('DOWN_PAYMENT');
            $table->decimal('amount', 14, 2);
            $table->string('proof_file')->nullable();
            $table->enum('status', ['UNVERIFIED', 'VERIFIED', 'REJECTED'])->default('UNVERIFIED');
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 7. Tabel menu_items
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', ['APPETIZER', 'MAIN_COURSE', 'DESSERT', 'BEVERAGE', 'SIGNATURE'])->default('SIGNATURE');
            $table->decimal('price', 12, 2);
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('gallery_events');
        Schema::dropIfExists('calendar_schedules');
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('event_packages');
        Schema::dropIfExists('customers');
    }
};
