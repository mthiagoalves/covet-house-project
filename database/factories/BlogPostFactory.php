<?php

namespace Database\Factories;

use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<BlogPost> */
class BlogPostFactory extends Factory
{
    protected $model = BlogPost::class;

    public function definition(): array
    {
        $title = fake()->sentence(5);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 999999),
            'subtitle' => fake()->sentence(),
            'category' => fake()->randomElement(['Interior Design', 'Architecture', 'Lifestyle', 'Living Room', 'Dining Room']),
            'excerpt' => fake()->paragraph(),
            'content' => '<p>'.fake()->paragraphs(3, true).'</p>',
            'featured_image' => '/images/homepage/category-grid/living-rooms.webp',
            'gallery_images' => [],
            'tags' => [],
            'author_name' => 'Covet House Editorial',
            'is_featured' => false,
            'featured_order' => 0,
            'status' => 'published',
            'published_at' => now()->subDays(fake()->numberBetween(1, 365)),
            'source' => 'dashboard',
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => 'draft', 'published_at' => null]);
    }

    public function published(): static
    {
        return $this->state(fn () => ['status' => 'published', 'published_at' => now()->subDay()]);
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true]);
    }
}
