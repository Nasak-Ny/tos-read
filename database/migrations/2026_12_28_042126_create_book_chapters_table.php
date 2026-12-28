<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_chapters', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->unsignedInteger('sort_order');
            $table->timestamps();

            $table->index(['book_id', 'sort_order']);
        });

        Schema::table('books', function (Blueprint $table): void {
            $table->foreign('current_chapter_id')->references('id')->on('book_chapters')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table): void {
            $table->dropForeign(['current_chapter_id']);
        });

        Schema::dropIfExists('book_chapters');
    }
};
