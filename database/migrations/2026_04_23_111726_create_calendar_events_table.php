<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calendar_events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('training_type_id')->nullable()->constrained();
            $table->string('training_type_name')->nullable();
            $table->string('training_category')->nullable();
            $table->date('event_date');
            $table->date('end_date')->nullable();
            $table->string('event_type'); // onsite, online
            $table->string('location')->nullable();
            $table->string('provider')->nullable();
            $table->string('status'); // confirmed, completed, cancelled
            $table->text('notes')->nullable();
            $table->decimal('cost', 10, 2)->nullable();
            $table->boolean('is_recurring')->default(false);
            $table->integer('participant_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calendar_events');
    }
};