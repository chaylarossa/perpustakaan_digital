<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Fiction',
                'description' => 'Fictional literature including novels, short stories, and other narrative works.'
            ],
            [
                'name' => 'Non-Fiction',
                'description' => 'Informational and factual writing based on real events, people, and information.'
            ],
            [
                'name' => 'Science Fiction',
                'description' => 'Speculative fiction dealing with imaginative concepts like futuristic science, technology, space travel, time travel, and extraterrestrial life.'
            ],
            [
                'name' => 'Mystery',
                'description' => 'Fiction dealing with the solution of a crime or the unraveling of secrets.'
            ],
            [
                'name' => 'Biography',
                'description' => 'A detailed description or account of someone\'s life and the times, written by someone else.'
            ],
            [
                'name' => 'Fantasy',
                'description' => 'Fiction featuring magical elements, mythical creatures, or supernatural phenomena as a primary plot element.'
            ],
            [
                'name' => 'History',
                'description' => 'Books about past events of significance or accounts of what happened in the past.'
            ],
            [
                'name' => 'Romance',
                'description' => 'Fiction centered on the relationship and romantic love between people.'
            ],
            [
                'name' => 'Self-Help',
                'description' => 'Books with the intention to instruct readers on solving personal problems or achieving personal goals.'
            ],
            [
                'name' => 'Technology',
                'description' => 'Books related to technology, computer science, programming, and digital innovation.'
            ],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description']
            ]);
        }
    }
}
