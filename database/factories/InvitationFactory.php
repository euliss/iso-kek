<?php

namespace Database\Factories;

use App\Models\Invitation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invitation>
 */
class InvitationFactory extends Factory
{
    protected $model = Invitation::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category' => 'pejabat_pemerintahan',
            'full_name' => fake()->name(),
            'job_title' => 'Direktur',
            'organization' => 'Kementerian '.fake()->word(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '+6281234567890',
            'email_lang' => 'id',
        ];
    }

    /**
     * Pejabat Negara: form ringkas, kontak lewat ajudan.
     */
    public function stateOfficial(): static
    {
        return $this->state(fn (): array => [
            'category' => 'pejabat_negara',
            'email' => null,
            'phone' => null,
            'aide_name' => 'Ajudan '.fake()->firstName(),
            'aide_phone' => '+6281100000000',
            'aide_email' => fake()->unique()->safeEmail(),
        ]);
    }

    /**
     * Isian dari link /und-vip (diisi ajudan), menunggu verifikasi.
     */
    public function viaVipLink(): static
    {
        return $this->stateOfficial()->state(fn (): array => [
            'entry_link' => 'vip',
            'category' => 'vvip',
            'rsvp_status' => 'hadir',
            'responded_at' => now(),
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (): array => ['approval_status' => 'disetujui', 'decided_at' => now()]);
    }

    public function representedPendingCuration(): static
    {
        return $this->state(fn (): array => [
            'rsvp_status' => 'diwakilkan',
            'rep_name' => 'Wakil '.fake()->lastName(),
            'rep_job_title' => 'Staf Ahli',
            'rep_role' => 'Mewakili dalam sesi panel',
            'rep_email' => fake()->unique()->safeEmail(),
            'rep_phone' => '+6281300000000',
            'curation_status' => 'menunggu',
            'responded_at' => now(),
        ]);
    }
}
