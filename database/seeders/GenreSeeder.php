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
        'Contemporary Fiction',
        'Classics',
        'Romance',
        'Fantasy',
        'Science Fiction',
        'Mystery',
        'Thriller',
        'Horror',
        'Historical Fiction',
        'Adventure',
        'Crime Fiction',
        'Dystopian',
        'Paranormal',
        'Magical Realism',
        'Short Stories',
        'Historical Romance',

        // Children & Young Adult
        'Children\'s Literature',
        'Middle Grade',
        'Young Adult',

        // Japanese Literature & Comics
        'Light Novel',
        'Manga',
        'Comics & Graphic Novels',

        // Personal Growth
        'Self-Help',
        'Personal Development',
        'Psychology',
        'Philosophy',
        'Relationship',
        'Dating',
        'Communication',
        'Social Skills',
        'Emotional Intelligence',
        'Productivity',
        'Critical Thinking',
        'Decision Making',
        'Habits',

        // Business, Finance & Career
        'Business',
        'Personal Finance',
        'Economics',
        'Investing',
        'Entrepreneurship',
        'Leadership',
        'Management',
        'Marketing',
        'Career Development',

        // Social Sciences
        'Sociology',
        'Anthropology',
        'Political Science',
        'Cultural Studies',

        // History & Personal Accounts
        'History',
        'Biography',
        'Autobiography',
        'Memoir',
        'True Crime',

        // Science & Technology
        'Science',
        'Technology',
        'Neuroscience',
        'Biology',
        'Astronomy',
        'Nature',
        'Environment',

        // Health & Wellness
        'Health & Fitness',
        'Medicine',
        'Mental Health',
        'Nutrition',

        // Politics & Society
        'Politics',
        'Law',
        'Current Affairs',

        // Education & Language
        'Education',
        'Language Learning',
        'Writing',
        'Reference',

        // Religion & Culture
        'Religion & Spirituality',
        'Mythology & Folklore',

        // Arts & Literature
        'Art & Design',
        'Poetry',
        'Essays',
        'Photography',
        'Architecture',
        'Humor',

        // Lifestyle & Hobbies
        'Travel',
        'Cooking',
        'Sports',
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            foreach (self::NAMES as $name) {
                Genre::query()->firstOrCreate([
                    'user_id' => null,
                    'name' => $name,
                ]);
            }
        });
    }
}
