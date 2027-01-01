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
        Schema::create('class_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('fitness_class_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('status', 24)->default('pending');
            $table->date('booking_date');
            $table->unsignedTinyInteger('active_booking_slot')
                ->nullable()
                ->storedAs("CASE WHEN status IN ('pending', 'confirmed') THEN 1 ELSE NULL END");
            $table->timestamps();

            $table->unique(
                ['user_id', 'fitness_class_id', 'active_booking_slot'],
                'booking_active_slot_unique'
            );
            $table->index(['fitness_class_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_bookings');
    }
};
