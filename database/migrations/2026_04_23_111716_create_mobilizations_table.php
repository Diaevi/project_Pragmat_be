<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mobilizations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('client');
            $table->string('location');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status');
            $table->text('notes')->nullable();
            $table->integer('total_positions')->default(0);
            $table->integer('assigned_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mobilizations');
    }
};