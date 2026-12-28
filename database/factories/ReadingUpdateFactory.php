<?php

namespace Database\Factories;

use App\Enums\ReadingStatus;
use App\Models\Book;
use App\Models\ReadingUpdate;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ReadingUpdate> */
class ReadingUpdateFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'book_id' => Book::factory(),
            'status' => ReadingStatus::Reading,
            'recorded_at' => now(),
        ];
    }
}
