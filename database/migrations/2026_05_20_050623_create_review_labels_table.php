<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('review_labels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('review_analysis_id')->constrained()->cascadeOnDelete();
            $table->foreignId('label_category_id')->constrained()->cascadeOnDelete();
            $table->string('sentiment');
            $table->unsignedTinyInteger('confidence_score');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_labels');
    }
};