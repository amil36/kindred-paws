<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'site_name',        'value' => 'Kindred Paws',                   'type' => 'string',  'group' => 'general',  'label' => 'Nama Situs'],
            ['key' => 'site_description', 'value' => 'Platform adopsi hewan terpercaya di Indonesia', 'type' => 'string', 'group' => 'general', 'label' => 'Deskripsi Situs'],
            // Contact
            ['key' => 'contact_email',   'value' => 'hello@kindredpaws.id', 'type' => 'string', 'group' => 'contact', 'label' => 'Email Kontak'],
            ['key' => 'contact_phone',   'value' => '0812-3456-7890',       'type' => 'string', 'group' => 'contact', 'label' => 'Nomor Telepon'],
            ['key' => 'contact_address', 'value' => 'Jl. Pahlawan No. 10, Semarang, Jawa Tengah', 'type' => 'string', 'group' => 'contact', 'label' => 'Alamat'],
            // Social
            ['key' => 'social_instagram', 'value' => 'https://instagram.com/kindredpaws', 'type' => 'string', 'group' => 'social', 'label' => 'Instagram'],
            ['key' => 'social_facebook',  'value' => 'https://facebook.com/kindredpaws',  'type' => 'string', 'group' => 'social', 'label' => 'Facebook'],
            // Hero
            ['key' => 'hero_title',    'value' => 'Temukan Sahabat Sejati Anda',                          'type' => 'string', 'group' => 'homepage', 'label' => 'Judul Hero'],
            ['key' => 'hero_subtitle', 'value' => 'Beri mereka rumah yang penuh kasih. Ribuan anjing dan kucing menunggu untuk memulai cerita baru bersama Anda.', 'type' => 'string', 'group' => 'homepage', 'label' => 'Subjudul Hero'],
            // Adoption
            ['key' => 'adoption_terms', 'value' => "Dengan mengajukan permohonan adopsi, saya menyatakan bahwa:\n1. Semua informasi yang saya berikan adalah benar dan akurat.\n2. Saya berkomitmen untuk memberikan perawatan yang baik.\n3. Saya bersedia untuk kunjungan follow-up dari tim Kindred Paws.\n4. Saya memahami bahwa proses adopsi dapat memakan waktu 3-7 hari kerja.", 'type' => 'string', 'group' => 'adoption', 'label' => 'Syarat & Ketentuan Adopsi'],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
