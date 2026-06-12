<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lesson>
 */
class LessonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(),
            'platform' => 2,
            'video_path' => "m4wZygOk520",
            'video_original_name' => "https://youtu.be/m4wZygOk520?si=04CH6MZZWrL4yNPR",
            'image_path' => "https://img.youtube.com/vi/m4wZygOk520/mqdefault.jpg",
            'description' => $this->faker->paragraph(),
            'duration' => 900,
            'is_processed' => 1
        ];
    }
}
