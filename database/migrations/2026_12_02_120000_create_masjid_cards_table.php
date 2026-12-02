<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('masjid_cards', function (Blueprint $table) {
            $table->id();
            $table->string('masjid_name');
            $table->string('city_name');
            $table->string('jumuah_time');
            $table->boolean('sisters_space')->default(false);
            $table->string('madhhab');
            $table->date('visited_on')->nullable();
            $table->text('directions')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('masjid_cards');
    }
};
