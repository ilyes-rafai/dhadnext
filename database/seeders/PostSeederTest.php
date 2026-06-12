<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Get IDs for Attachments
        $codingCategory = Category::where('slug', 'web-coding')->first();
        $cyberTag = Tag::where('slug', 'cybersecurity')->first();
        $laravelTag = Tag::where('slug', 'laravel')->first();

        $title_en = "Building Pro-Grade Admin Dashboards: Laravel 12 + Filament 5";
        $title_ar = "بناء لوحات تحكم احترافية: Laravel 12 + Filament 5";
        $title_fr = "Construire des Tableaux de Bord Pro : Laravel 12 + Filament 5";

        $post = Post::create([
            'category_id' => $codingCategory->id,
            'title_en' => $title_en,
            'title_ar' => $title_ar,
            'title_fr' => $title_fr,
            'slug' => Str::slug($title_en),
            'status' => 'published',
            'published_at' => now(),
            // Trilingual Content
            'content_en' => ['type' => 'doc', 'content' => [['type' => 'paragraph', 'content' => [['text' => 'Start by creating a fresh Laravel 12 project.', 'type' => 'text']]]]],
            'content_ar' => ['type' => 'doc', 'content' => [['type' => 'paragraph', 'content' => [['text' => 'ابدأ بإنشاء مشروع لارافيل 12 جديد.', 'type' => 'text']]]]],
            'content_fr' => ['type' => 'doc', 'content' => [['type' => 'paragraph', 'content' => [['text' => 'Commencez par créer un nouveau projet Laravel 12.', 'type' => 'text']]]]],
        ]);
        $post->tags()->attach([$cyberTag->id, $laravelTag->id]);

        $title_en2 = "Mastering Secure Architectures in Laravel 12";

        $post1 = Post::create([
            'category_id' => $codingCategory->id,
            'title_en' => $title_en2,
            'title_ar' => $title_ar2,
            'title_fr' => $title_fr2,
            'slug' => Str::slug($title_en2),
            'status' => 'published',
            'published_at' => now(),
            // English Content (LTR)
            'content_en' => [
                'type' => 'doc',
                'content' => [
                    ['type' => 'heading', 'attrs' => ['level' => 2], 'content' => [['text' => 'The Engineering Mindset', 'type' => 'text']]],
                    ['type' => 'paragraph', 'content' => [['text' => 'Building scalable systems requires a deep understanding of core principles:', 'type' => 'text']]],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            ['type' => 'listItem', 'content' => [['type' => 'paragraph', 'content' => [['text' => 'Strict Type Hinting', 'type' => 'text']]]]],
                            ['type' => 'listItem', 'content' => [['type' => 'paragraph', 'content' => [['text' => 'Zero-Trust Security', 'type' => 'text']]]]]
                        ]
                    ],
                    ['type' => 'codeBlock', 'attrs' => ['language' => 'php'], 'content' => [['text' => "public function secure(Request \$request): View\n{\n    return view('dhad.sync');\n}", 'type' => 'text']]],
                ]
            ],

            // Arabic Content (RTL)
            'content_ar' => [
                'type' => 'doc',
                'content' => [
                    ['type' => 'heading', 'attrs' => ['level' => 2], 'content' => [['text' => 'عقلية الهندسة البرمجية', 'type' => 'text']]],
                    ['type' => 'paragraph', 'content' => [['text' => 'بناء أنظمة قابلة للتوسع يتطلب فهماً عميقاً للمبادئ الأساسية:', 'type' => 'text']]],
                    [
                        'type' => 'orderedList',
                        'content' => [
                            ['type' => 'listItem', 'content' => [['type' => 'paragraph', 'content' => [['text' => 'تحديد الأنواع الصارم (Strict Typing)', 'type' => 'text']]]]],
                            ['type' => 'listItem', 'content' => [['type' => 'paragraph', 'content' => [['text' => 'سياسات أمنية قائمة على عدم الثقة', 'type' => 'text']]]]]
                        ]
                    ],
                    ['type' => 'codeBlock', 'attrs' => ['language' => 'php'], 'content' => [['text' => "public function secure(Request \$request): View\n{\n    // المنطق يلتقي مع الأمن\n    return view('dhad.sync');\n}", 'type' => 'text']]],
                ]
            ],

            // French Content (LTR)
            'content_fr' => [
                'type' => 'doc',
                'content' => [
                    ['type' => 'heading', 'attrs' => ['level' => 2], 'content' => [['text' => "L'État d'Esprit Ingénieur", 'type' => 'text']]],
                    ['type' => 'paragraph', 'content' => [['text' => 'La construction de systèmes évolutifs nécessite une compréhension profonde des principes fondamentaux :', 'type' => 'text']]],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            ['type' => 'listItem', 'content' => [['type' => 'paragraph', 'content' => [['text' => 'Typage strict des données', 'type' => 'text']]]]],
                            ['type' => 'listItem', 'content' => [['type' => 'paragraph', 'content' => [['text' => 'Politiques de sécurité Zero-Trust', 'type' => 'text']]]]]
                        ]
                    ],
                    ['type' => 'codeBlock', 'attrs' => ['language' => 'php'], 'content' => [['text' => "public function secure(Request \$request): View\n{\n    return view('dhad.sync');\n}", 'type' => 'text']]],
                ]
            ],
        ]);
        $post1->tags()->attach([$cyberTag->id, $laravelTag->id]);
    }
}
