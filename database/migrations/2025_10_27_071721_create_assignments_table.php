<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Tajuk tugasan
            $table->text('description')->nullable(); // Penerangan
            $table->date('due_date'); // Tarikh tutup
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');// Admin ID
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
