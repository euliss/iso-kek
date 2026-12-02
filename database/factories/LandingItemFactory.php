<?php

namespace Database\Factories;

use App\Models\LandingItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LandingItem>
 */
class LandingItemFactory extends Factory
{
    protected $model = LandingItem::class;

    /**
     * Default: satu tanya jawab.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'list' => 'faqs',
            'sort_order' => 99,
            'content' => [
                'question' => ['id' => fake()->sentence().'?', 'en' => ''],
                'answer' => ['id' => fake()->paragraph(), 'en' => ''],
            ],
        ];
    }

    public function speaker(): static
    {
        return $this->state(fn () => [
            'list' => 'speakers',
            'content' => [
                'section' => 'sesi1',
                'badge' => ['id' => 'Pembicara', 'en' => 'Speaker'],
                'name' => fake()->name(),
                'role' => ['id' => 'Menteri Contoh', 'en' => 'Minister of Example'],
                'topic' => ['id' => 'Topik contoh', 'en' => ''],
            ],
        ]);
    }
}
