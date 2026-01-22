<?php

namespace Database\Factories;

use App\Models\Translation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Translation>
 */
class TranslationFactory extends Factory
{
    protected $model = Translation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'locale' => fake()->randomElement(['en', 'fr', 'es', 'de', 'it']),
            'key' => fake()->unique()->word() . '.' . fake()->word() . '.' . fake()->word(),
            'content' => fake()->sentence(),
        ];
    }
}
