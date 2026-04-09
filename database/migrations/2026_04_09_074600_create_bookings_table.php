<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id('booking_id');
            
            // Perbaikan di sini: Kita harus spesifik menyebutkan nama kolom targetnya
            $table->foreignId('user_id')
                  ->constrained('users', 'user_id') // Menunjuk ke kolom user_id di tabel users
                  ->onDelete('cascade');

            $table->foreignId('field_id')
                  ->constrained('fields', 'field_id') // Menunjuk ke kolom field_id di tabel fields
                  ->onDelete('cascade');
            
            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->decimal('total_price', 10, 2);
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};