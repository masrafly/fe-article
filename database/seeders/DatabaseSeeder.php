<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $categories = ['Drama', 'Tech', 'Lifestyle', 'Education', 'Health'];
        $statuses   = ['Published', 'Draft'];

        for ($i = 1; $i <= 10; $i++) {
            Post::create([
                'title'    => "Sample Post $i",
                'content'  => "This is the content for post number $i. It contains dummy text.",
                'category' => $categories[array_rand($categories)],
                'status'   => $statuses[array_rand($statuses)],
            ]);
        }
    }
}
