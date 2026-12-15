<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faculties', function (Blueprint $table) {
            $table->id();
            $table->string('name_en', 200)->unique();
            $table->string('name_ps', 200);
            $table->string('name_dr', 200);
            $table->string('name_ar', 200);
            $table->timestamps();

            $table->index('name_en');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faculties');
    }
};