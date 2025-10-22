<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Tobestic;
use App\Models\Dojo;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tobestic>
 */
class TobesticFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'position' => $this->faker->jobTitle(),
            'bio' => $this->faker->realText(500),
            'skill_level' => $this->faker->randomElement(['Beginner', 'Intermediate', 'Advanced', 'Expert']),
            'dojo_id' => Dojo::inRandomOrder()->first()->id,
        ];
    }
}
