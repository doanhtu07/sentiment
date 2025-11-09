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
        return [
            'platform' => fake()->randomElement(['reddit', 'facebook', 'x', 'hacker_news', 'downdetector', 'discord']),
            'platform_post_id' => fake()->numberBetween(),
            'username' => fake()->lexify('??????'),
            'name' => fake()->name(),
            'content' => fake()->text(),
            'sentiment' => fake()->numberBetween(-3, 10),
            'posted_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }
}
