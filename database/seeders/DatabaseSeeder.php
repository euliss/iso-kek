<?php

namespace Database\Seeders;

use App\Models\Registration;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Sample Investor
        Registration::create([
            'reg_code' => 'SEZ-INV-2026-8812',
            'type' => 'investor',
            'full_name' => 'Michael Chen, MBA',
            'job_title' => 'Managing Director APAC',
            'organization' => 'Apex Green Energy Global Ltd.',
            'email' => 'mchen@apexgreen.com',
            'phone' => '+6281198765432',
            'email_lang' => 'en',
            'business_sector' => 'Industri Manufaktur & Hilirisasi',
            'attendance_type' => 'luring',
            'business_matching_need' => true,
            'investment_range' => '> 500 Miliar IDR',
            'status' => 'under_review',
        ]);

        // Sample Investor Approved
        Registration::create([
            'reg_code' => 'SEZ-INV-2026-9041',
            'type' => 'investor',
            'full_name' => 'Dr. Bambang Hartono',
            'job_title' => 'Chief Investment Officer',
            'organization' => 'Nusantara Health Ventures',
            'email' => 'bambang.h@nusantarahealth.id',
            'phone' => '+6281234567890',
            'email_lang' => 'id',
            'business_sector' => 'Pelayanan Kesehatan & Medical Tourism',
            'attendance_type' => 'luring',
            'business_matching_need' => true,
            'investment_range' => '200 - 500 Miliar IDR',
            'status' => 'approved',
        ]);

        // Sample Umum - K/L
        Registration::create([
            'reg_code' => 'SEZ-GEN-2026-3401',
            'type' => 'umum',
            'full_name' => 'Siti Rahmawati, S.E., M.Si.',
            'job_title' => 'Analis Kebijakan Ahli Muda',
            'organization' => 'Kementerian Perindustrian RI',
            'email' => 'siti.rahmawati@kemenperin.go.id',
            'phone' => '+6281311223344',
            'email_lang' => 'id',
            'category_type' => 'Kementerian / Lembaga Pemerintah',
            'country' => 'Indonesia',
            'attendance_type' => 'luring',
            'status' => 'confirmed',
        ]);

        // Sample Umum - Media
        Registration::create([
            'reg_code' => 'SEZ-GEN-2026-5120',
            'type' => 'umum',
            'full_name' => 'Rian Pratama',
            'job_title' => 'Jurnalis Senior Ekonomi & Bisnis',
            'organization' => 'Bisnis Indonesia',
            'email' => 'rian.pratama@bisnis.com',
            'phone' => '+6285678901234',
            'email_lang' => 'id',
            'category_type' => 'Media Nasional & Ekonomi',
            'country' => 'Indonesia',
            'attendance_type' => 'luring',
            'status' => 'confirmed',
        ]);
    }
}
