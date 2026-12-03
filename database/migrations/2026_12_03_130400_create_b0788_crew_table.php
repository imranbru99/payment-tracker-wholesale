<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0788_crew', function (Blueprint $table) {
            $table->id();
            $table->string('phone_no');
            $table->string('station_name');
            $table->string('skill_name');
            $table->date('review_on')->nullable();
            $table->string('language_name');
            $table->string('shift_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0788_crew');
    }
};
