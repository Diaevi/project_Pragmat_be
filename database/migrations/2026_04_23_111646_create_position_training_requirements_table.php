<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('position_training_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('position_id')->constrained()->onDelete('cascade');
            $table->foreignId('training_type_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            // Сокращенное имя уникального индекса
            $table->unique(['position_id', 'training_type_id'], 'pos_train_req_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('position_training_requirements');
    }
};