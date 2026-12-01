<?php

namespace Database\Factories;

use App\Models\BlastContact;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BlastContact>
 */
class BlastContactFactory extends Factory
{
    protected $model = BlastContact::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'list_name' => 'Undangan awal',
            'full_name' => fake()->name(),
            'job_title' => 'Direktur',
            'organization' => 'PT '.fake()->company(),
            'email' => fake()->unique()->safeEmail(),
            'cc_email' => null,
            'link' => 'tamu',
            'lang' => 'id',
        ];
    }
}
