<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    /**
     * تشغيل بذور قاعدة البيانات.
     */
    public function run(): void
    {
        $tags = [
            [
                'name_en' => 'Laravel',
            ],
            [
                'name_en' => 'Cybersecurity',
            ],
            [
                'name_en' => 'Penetration Testing',
            ],
            [
                'name_en' => 'React',
            ],
            [
                'name_en' => 'Architecture',
            ],
            [
                'name_en' => 'DevOps',
            ],
            [
                'name_en' => 'Full-Stack',
            ],
            [
                'name_en' => 'Laravel Blade',
            ],
            [
                'name_en' => 'Tailwindcss',
            ],
            [
                'name_en' => 'MySQL',
            ],
            [
                'name_en' => 'CRUD',
            ],
            [
                'name_en' => 'Javascript',
            ],
            [
                'name_en' => 'CSS3',
            ],
            [
                'name_en' => 'HTML5',
            ],
        ];

        foreach ($tags as $tag) {
            Tag::create([
                'name_en' => $tag['name_en'],
                'slug' => Str::slug($tag['name_en']), // اعتماد الـ Slug بالإنجليزية لثبات الروابط
            ]);
        }
    }
}
