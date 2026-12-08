<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('code'); // IF-301
            $table->string('title'); // UI/UX Design Class
            $table->string('slug'); // UI/UX Design Class
            $table->string('lecturer'); // Dr. Rina Kusuma
            $table->string('room'); // Room H2.4, Gedung B
            $table->string('day_of_week'); // Mon, Tue, Wed, Thu, Fri, Sat, Sun
            $table->time('start_time'); // 08:00:00
            $table->time('end_time'); // 09:40:00
            $table->string('color_variant')->default('cobalt'); // cobalt, mustard, emerald, plum
            $table->string('category_badge')->default('Lecture'); // Lecture, Studio, Lab
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
