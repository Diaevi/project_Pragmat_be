<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brigade_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brigade_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            // Сокращенное имя уникального индекса
            $table->unique(['brigade_id', 'employee_id'], 'brig_members_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brigade_members');
    }
};