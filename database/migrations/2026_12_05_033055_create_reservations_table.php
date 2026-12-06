<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {

            $table->id();

            $table->string('booking_reference', 30)
                  ->unique();

            $table->date('reservation_date');

            $table->time('reservation_time');

            $table->unsignedTinyInteger('guest_count');

            $table->string('contact_name', 120);

            $table->string('phone', 25);

            $table->string('email')->nullable();

            $table->text('special_requests')->nullable();

            $table->string('status', 20)
                  ->default('pending');

            $table->timestamps();

            $table->index([
                'reservation_date',
                'reservation_time',
                'status'
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
