<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('time_notes', function (Blueprint $table) {
            $table->id();
            $table->date('for_date')->nullable();
            $table->string('hour_block');
            $table->string('spent_on');
            $table->boolean('worth')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('time_notes');
    }
};
