<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('story_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('emoji');
            $table->string('label');
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['story_id', 'user_id', 'emoji']);
            $table->index('story_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reactions');
    }
};
