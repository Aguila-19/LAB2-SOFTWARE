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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('cubicle_id')->constrained()->onDelete('cascade');
            $table->string('full_name');
            $table->string('career');
            $table->string('student_code');
            $table->string('phone');
            $table->text('reason');
            $table->date('reservation_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('students_quantity');
            $table->string('status')->default('activa'); // activa, cancelada, finalizada
            $table->boolean('attendance_confirmed')->nullable()->default(null);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
