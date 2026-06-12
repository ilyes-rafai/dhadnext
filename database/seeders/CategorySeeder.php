<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name_en' => 'Web Coding',
                'slug' => Str::slug('Web Coding'),
                'description_en' => 'In-depth guides on Laravel, React, and modern full-stack development.',
            ],
            [
                'name_en' => 'Web Design',
                'slug' => Str::slug('Web Design'),
                'description_en' => 'Mastering UI/UX, 3D design, and branding for the digital age.',
            ],
            [
                'name_en' => 'AI',
                'slug' => Str::slug('AI'),
                'description_en' => 'Exploring the intersection of artificial intelligence and software engineering.',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
