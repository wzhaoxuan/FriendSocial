<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Job>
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
        // Sample descriptions
        $description_sample = [
            'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
            'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
            'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
            'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
            'Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
        ];

        // Sample images (you should ensure these files exist in your public/images directory)
        $postImages = [
            'shibu.jpg',
            'tesla.jpg',
        ];

        // Generate a file path using the `asset()` helper for public storage
        $imagePath = 'images/' . fake()->randomElement($postImages);

        return [
            'description' => fake()->randomElement($description_sample), // Random description
            'image' => $imagePath, // Random image path
            'user_id' => User::factory(), // Associate with a user
        ];
    }
}
