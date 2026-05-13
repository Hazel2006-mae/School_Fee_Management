<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_structures', function (Blueprint $table) {
            $table->id();
            $table->string('fee_type');
            $table->decimal('amount', 10, 2);
            $table->string('grade_level');
            $table->string('program');
            $table->string('academic_year');
            $table->string('semester');
            $table->enum('category', ['optional', 'mandatory']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_structures');
    }
};