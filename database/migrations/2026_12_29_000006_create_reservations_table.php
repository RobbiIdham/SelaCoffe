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
            $table->string('reference_code')->unique();
            $table->string('guest_name');
            $table->string('whatsapp_number', 30);
            $table->unsignedSmallInteger('party_size');
            $table->timestampTz('reserved_at');
            $table->string('area_preference', 40);
            $table->text('notes')->nullable();
            $table->text('internal_note')->nullable();
            $table->string('status', 20)->default('pending');
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('status');
            $table->index('reserved_at');
            $table->index(['status', 'reserved_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
