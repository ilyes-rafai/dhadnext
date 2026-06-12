<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence();
        return [
            'category_id' => \App\Models\Category::factory(), // Creates a category if none exists
            'title' => $title,
            'slug' => str($title)->slug(),
            'content' => [
                'type' => 'doc',
                'content' => [
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => $this->faker->paragraphs(3, true)]
                        ],
                    ],
                ],
            ],
            'status' => $this->faker->randomElement(['draft', 'published', 'archived']),
            'published_at' => now(),
        ];
    }
}
