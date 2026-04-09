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
        Schema::create('surveys', function (Blueprint $table) {
            $table->id();

            // Student info
            $table->integer('age')->required();
            $table->date('date')->required();
            $table->string('language')->required();
            $table->string('level')->required();
            $table->string('teacher_name')->required();

            // Teacher evaluation
            $table->string('q1')->required();
            $table->string('q2')->required();
            $table->string('q3')->required();
            $table->string('q4')->required();
            

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
