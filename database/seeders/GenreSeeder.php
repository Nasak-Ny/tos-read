<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenreSeeder extends Seeder
{
    private const array NAMES = [
        // Fiction
        'Literary Fiction',
        'Romance',
        'Fantasy',
        'Science Fiction',
        'Mystery',
        'Thriller',
        'Horror',
        'Historical Fiction',
        'Adventure',
        'Young Adult',

        // Non-fiction
        'Self-Help',
        'Personal Development',
        'Psychology',
        'Philosophy',
        'History',
        'Biography',
        'Memoir',
        'Business',
        'Personal Finance',
        'Science',
        'Technology',
        'Health & Fitness',
        'Education',
        'Religion & Spirituality',

        // Other
        'Poetry',
        'Manga',
        'Comics & Graphic Novels',
        'Travel',
        'Art & Design',
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            foreach (self::NAMES as $name) {
                Genre::query()->firstOrCreate(['user_id' => null, 'name' => $name]);
            }
        });
    }
}
