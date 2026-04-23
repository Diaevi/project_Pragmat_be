<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calendar_journals', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('training_type_id')->nullable()->constrained();
            $table->string('training_type_name')->nullable();
            $table->string('training_category')->nullable();
            $table->string('event_type'); // onsite, online
            $table->string('location')->nullable();
            $table->string('provider')->nullable();
            $table->string('status');
            $table->text('notes')->nullable();
            $table->integer('participant_count')->default(0);
            $table->integer('pending_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calendar_journals');
    }
};