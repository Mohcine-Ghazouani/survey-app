<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Adds the remaining questions of the paper questionnaire (teacher questions
 * 5-11, administrative staff, general services and overall centre).
 * Columns are nullable so surveys submitted before this change stay valid.
 */
return new class extends Migration
{
    private array $choice = [
        'q5', 'q6', 'q7', 'q8', 'q9', 'q10',
        'adm1', 'adm2', 'adm3',
        'srv1', 'srv2', 'srv3',
        'gen1', 'gen2', 'gen3', 'gen4', 'gen5',
    ];

    private array $text = ['q11', 'gen6'];

    public function up(): void
    {
        Schema::table('surveys', function (Blueprint $table) {
            foreach ($this->choice as $column) {
                $table->string($column)->nullable();
            }
            foreach ($this->text as $column) {
                $table->text($column)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('surveys', function (Blueprint $table) {
            $table->dropColumn([...$this->choice, ...$this->text]);
        });
    }
};
