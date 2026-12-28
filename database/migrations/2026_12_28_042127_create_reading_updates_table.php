<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reading_updates', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->foreignId('book_chapter_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('current_page')->nullable();
            $table->string('status', 30);
            $table->timestamp('recorded_at');
            $table->timestamps();

            $table->index(['book_id', 'recorded_at']);
            $table->index('book_chapter_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reading_updates');
    }
};
