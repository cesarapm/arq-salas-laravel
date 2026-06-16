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
        Schema::create('indicator_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_period_id')->constrained()->onDelete('cascade');
            $table->string('indicator_id'); // soft_skills, resolucion_problemas, etc.
            $table->integer('score')->default(10);
            $table->timestamps();
            
            $table->unique(['evaluation_period_id', 'indicator_id']);
            $table->index('indicator_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('indicator_scores');
    }
};
