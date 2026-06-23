<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('emotion_id')->constrained()->cascadeOnDelete();
            $table->text('content');
            $table->string('photo_path')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->string('anonymous_id', 10)->nullable();
            $table->unsignedInteger('support_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['emotion_id', 'created_at']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stories');
    }
};
