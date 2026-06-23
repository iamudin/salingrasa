<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emotion_reactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('emotion_id')->constrained()->cascadeOnDelete();
            $table->string('emoji');
            $table->string('label');
            $table->unsignedSmallInteger('sort_order')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emotion_reactions');
    }
};
