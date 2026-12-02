<?php

namespace Database\Factories;

use App\Models\Inspiration;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Inspiration> */
class InspirationFactory extends Factory
{
    protected $model = Inspiration::class;

    public function definition(): array
    {
        $title = fake()->unique()->sentence(5);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'category' => fake()->randomElement([
                'Living Room', 'Dining Room', 'Bedroom', 'Bathroom', 'Office', 'Entryway', 'Kids', 'Trends & Projects',
            ]),
            'excerpt' => fake()->paragraph(),
            'content' => '<p>'.fake()->paragraph(5).'</p><p>'.fake()->paragraph(5).'</p>',
            'featured_image' => '/images/products/inspirations-section/living-rooms.webp',
            'gallery_images' => ['/images/products/inspirations-section/dining-rooms.webp'],
            'tags' => ['luxury interiors', 'design inspiration'],
            'author_name' => 'Covet House Editorial',
            'is_featured' => false,
            'status' => 'published',
            'published_at' => now()->subDays(fake()->numberBetween(1, 90)),
            'meta_title' => null,
            'meta_description' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status' => 'published',
            'published_at' => now()->subMinute(),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn () => [
            'status' => 'draft',
            'published_at' => null,
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true]);
    }
}
