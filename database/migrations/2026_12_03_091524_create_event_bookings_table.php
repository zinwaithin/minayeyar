
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_bookings', function (Blueprint $table) {

            $table->id();

            $table->string('booking_reference', 30)->unique();

            $table->string('event_type', 30);

            $table->date('event_date');

            $table->time('event_time');

            $table->unsignedTinyInteger('guest_count');

            $table->string('contact_name', 120);

            $table->string('phone', 25);

            $table->string('email')->nullable();

            $table->text('special_requests')->nullable();

            $table->string('status', 20)->default('pending');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_bookings');
    }
};
