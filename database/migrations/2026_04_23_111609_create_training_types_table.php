<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('short_name')->nullable();
            $table->string('category');
            $table->text('legal_basis')->nullable();
            $table->integer('periodicity_months')->nullable();
            $table->string('notification_category')->default('medium'); // short, medium, long
            $table->integer('notify_planning_days')->default(90);
            $table->integer('notify_urgent_days')->default(45);
            $table->integer('notify_critical_days')->default(14);
            $table->text('description')->nullable();
            $table->string('grade_group')->nullable();
            $table->integer('grade_level')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_types');
    }
};