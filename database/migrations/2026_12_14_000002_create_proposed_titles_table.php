<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proposed_titles', function (Blueprint $table) {
            $table->id();
            $table->string('title_code', 60)->unique();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->text('title_ps');
            $table->text('title_dr');
            $table->text('title_ar');
            $table->text('title_en');
            $table->timestamps();

            $table->index('faculty_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proposed_titles');
    }
};