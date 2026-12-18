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
        Schema::create('addon_courses', function (Blueprint $table) {
            $table->id();
            $table->integer('course_id')->nullable();
            $table->integer('addon_course')->nullable();
            $table->string('offer_price')->nullable();
            $table->string('selling_price')->nullable();
            $table->enum('status', ['0', '1'])->default('1');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addon_courses');
    }
};
