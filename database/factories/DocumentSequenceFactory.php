<?php

namespace Database\Factories;

use App\Models\DocumentSequence;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DocumentSequence>
 */
class DocumentSequenceFactory extends Factory
{
    protected $model = DocumentSequence::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => fake()->unique()->slug(2),
            'branch_id' => null,
            'prefix' => strtoupper(fake()->lexify('???')),
            'next_number' => 1,
            'padding' => 6,
            'reset_yearly' => false,
            'year' => null,
        ];
    }
}
