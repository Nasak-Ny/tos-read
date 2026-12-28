<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('author')->nullable();
            $table->text('description')->nullable();
            $table->string('isbn', 32)->nullable();
            $table->string('cover_path')->nullable();
            $table->string('cover_color', 7)->default('#233E35');
            $table->string('status', 30)->default('plan_to_read');
            $table->unsignedInteger('total_pages')->nullable();
            $table->unsignedInteger('current_page')->nullable();
            $table->foreignId('current_chapter_id')->nullable();
            $table->unsignedTinyInteger('rating')->nullable();
            $table->boolean('is_favorite')->default(false);
            $table->date('started_at')->nullable();
            $table->date('completed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'is_favorite']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
