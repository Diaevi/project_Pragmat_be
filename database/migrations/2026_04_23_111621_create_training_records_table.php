<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('training_type_id')->constrained()->onDelete('cascade');
            $table->string('status'); // active, expired, expiring_soon, required
            $table->string('action_status')->default('pending');
            $table->date('completion_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->date('snoozed_until')->nullable();
            $table->text('action_note')->nullable();
            $table->string('certificate_number')->nullable();
            $table->timestamps();
            
            // Сокращенное имя уникального индекса
            $table->unique(['employee_id', 'training_type_id'], 'train_records_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_records');
    }
};