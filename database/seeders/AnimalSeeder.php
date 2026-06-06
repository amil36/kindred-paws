<?php

namespace Database\Seeders;

use App\Models\Animal;
use App\Models\AnimalTrait;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AnimalSeeder extends Seeder
{
    public function run(): void
    {
        $animals = [
            [
                'name'         => 'Kopi',
                'type'         => 'dog',
                'breed'        => 'Golden Retriever',
                'gender'       => 'male',
                'age_category' => 'adult',
                'age_years'    => 2.0,
                'color'        => 'Golden',
                'weight_kg'    => 28.5,
                'description'  => 'Kopi adalah anjing Golden Retriever yang sangat ramah dan penuh semangat. Ia suka bermain bola dan berlari di taman. Kopi sangat cocok untuk keluarga yang aktif.',
                'personality'  => 'Kopi dikenal sebagai anjing yang sangat sosial, suka berinteraksi dengan siapa saja termasuk orang asing. Ia juga sangat cerdas dan mudah dilatih.',
                'story'        => 'Kopi diselamatkan dari kondisi yang tidak memadai di usia 6 bulan. Setelah melalui rehabilitasi selama beberapa bulan, kini ia sudah sehat dan siap mendapatkan keluarga baru.',
                'vaccinated'   => true,
                'sterilized'   => false,
                'microchipped' => true,
                'child_friendly' => true,
                'pet_friendly'   => true,
                'status'       => 'available',
                'badge'        => 'new_arrival',
                'location'     => 'Semarang, Jawa Tengah',
                'shelter_name' => 'Shelter Harapan',
                'traits'       => ['Energik', 'Ramah Anak', 'Ramah Hewan', 'Penyayang'],
            ],
            [
                'name'         => 'Luna',
                'type'         => 'dog',
                'breed'        => 'Golden Retriever',
                'gender'       => 'female',
                'age_category' => 'adult',
                'age_years'    => 2.0,
                'color'        => 'Golden',
                'weight_kg'    => 24.0,
                'description'  => 'Luna adalah sosok Golden Retriever yang anggun dan penuh kasih sayang. Dengan bulunya yang lembut berwarna emas, ia selalu berhasil mencuri perhatian semua orang yang bertemu dengannya.',
                'personality'  => 'Luna adalah anjing yang sangat tenang dan penuh kasih. Ia menyukai waktu bermain di taman namun juga suka bersantai di sofa bersama keluarganya.',
                'story'        => 'Luna ditemukan berkeliaran sendirian di tepi jalan oleh tim rescue kami. Setelah pemeriksaan lengkap dan vaksinasi, ia kini siap untuk memulai babak baru dalam hidupnya.',
                'vaccinated'   => true,
                'sterilized'   => true,
                'microchipped' => true,
                'child_friendly' => true,
                'pet_friendly'   => true,
                'status'       => 'available',
                'badge'        => 'none',
                'location'     => 'Yogyakarta',
                'shelter_name' => 'Shelter Bintang',
                'traits'       => ['Tenang', 'Ramah Anak', 'Penyayang', 'Terlatih'],
            ],
            [
                'name'         => 'Mochi',
                'type'         => 'cat',
                'breed'        => 'Calico',
                'gender'       => 'female',
                'age_category' => 'young',
                'age_years'    => 1.0,
                'color'        => 'Calico (putih, oranye, hitam)',
                'weight_kg'    => 3.2,
                'description'  => 'Mochi adalah kucing Calico yang cantik dengan mata hijau yang memukau. Ia adalah teman yang sempurna untuk mereka yang menginginkan kehadiran yang menenangkan di rumah.',
                'personality'  => 'Mochi sangat mandiri namun tetap penyayang. Ia suka duduk di pangkuan saat Anda sedang membaca buku atau menonton TV.',
                'story'        => 'Mochi lahir dari induk yang tinggal di koloni kucing liar. Tim kami berhasil menyelamatkan dan mensosialisasikannya sejak usia 8 minggu.',
                'vaccinated'   => true,
                'sterilized'   => true,
                'microchipped' => false,
                'child_friendly' => true,
                'pet_friendly'   => false,
                'status'       => 'available',
                'badge'        => 'new_arrival',
                'location'     => 'Jakarta Selatan',
                'shelter_name' => 'Shelter Kasih',
                'traits'       => ['Tenang', 'Mandiri', 'Penyayang', 'Suka Dalam Rumah'],
            ],
            [
                'name'         => 'Benji',
                'type'         => 'dog',
                'breed'        => 'Beagle',
                'gender'       => 'male',
                'age_category' => 'puppy',
                'age_years'    => 0.5,
                'color'        => 'Tricolor (hitam, coklat, putih)',
                'weight_kg'    => 5.0,
                'description'  => 'Benji adalah anak anjing Beagle yang menggemaskan dengan telinga panjang dan mata yang ekspresif. Energinya tiada habis dan selalu membuat semua orang tersenyum.',
                'personality'  => 'Benji sangat playful dan penuh rasa ingin tahu. Ia suka menjelajahi setiap sudut rumah dan bermain dengan mainan.',
                'story'        => 'Benji diserahkan oleh pemilik sebelumnya yang tidak bisa lagi merawatnya. Ia sudah melewati semua vaksinasi awal dan siap diadopsi.',
                'vaccinated'   => true,
                'sterilized'   => false,
                'microchipped' => false,
                'child_friendly' => true,
                'pet_friendly'   => true,
                'status'       => 'available',
                'badge'        => 'urgent',
                'location'     => 'Bandung, Jawa Barat',
                'shelter_name' => 'Shelter Harapan',
                'traits'       => ['Energik', 'Playful', 'Ramah Anak', 'Ramah Hewan'],
            ],
            [
                'name'         => 'Putih',
                'type'         => 'cat',
                'breed'        => 'Domestic Shorthair',
                'gender'       => 'male',
                'age_category' => 'adult',
                'age_years'    => 3.0,
                'color'        => 'Putih bersih',
                'weight_kg'    => 4.5,
                'description'  => 'Putih adalah kucing rumahan yang sangat bersih dan terawat. Ia sangat tenang dan tidak banyak tuntutan, cocok untuk apartemen maupun rumah.',
                'personality'  => 'Putih adalah kucing yang filosofis - suka berjemur di jendela dan mengamati dunia. Ia sangat setia pada pemiliknya.',
                'story'        => 'Putih ditinggal oleh pemilik yang harus pindah ke luar negeri. Ia sudah terbiasa dengan lingkungan dalam ruangan dan sangat mudah dirawat.',
                'vaccinated'   => true,
                'sterilized'   => true,
                'microchipped' => true,
                'child_friendly' => true,
                'pet_friendly'   => true,
                'status'       => 'available',
                'badge'        => 'none',
                'location'     => 'Surabaya, Jawa Timur',
                'shelter_name' => 'Shelter Kasih',
                'traits'       => ['Tenang', 'Mandiri', 'Terlatih', 'Suka Dalam Rumah'],
            ],
            [
                'name'         => 'Rocky',
                'type'         => 'dog',
                'breed'        => 'Labrador Retriever',
                'gender'       => 'male',
                'age_category' => 'senior',
                'age_years'    => 7.0,
                'color'        => 'Coklat',
                'weight_kg'    => 32.0,
                'description'  => 'Rocky adalah anjing senior yang bijaksana dan penuh kasih. Meski sudah tua, ia masih aktif dan sangat menyayangi keluarga. Anjing senior membutuhkan lebih banyak kasih sayang.',
                'personality'  => 'Rocky adalah anjing yang sangat tenang dan dewasa. Ia tidak butuh banyak latihan intensif dan lebih suka berjalan santai di sore hari.',
                'story'        => 'Rocky kehilangan pemiliknya yang meninggal dunia. Keluarga pemilik tidak bisa merawatnya, sehingga ia diserahkan ke shelter kami.',
                'vaccinated'   => true,
                'sterilized'   => true,
                'microchipped' => true,
                'child_friendly' => true,
                'pet_friendly'   => true,
                'status'       => 'available',
                'badge'        => 'urgent',
                'location'     => 'Semarang, Jawa Tengah',
                'shelter_name' => 'Shelter Bintang',
                'traits'       => ['Tenang', 'Penurut', 'Penyayang', 'Terlatih'],
            ],
        ];

        foreach ($animals as $data) {
            $traitNames = $data['traits'] ?? [];
            unset($data['traits']);

            $data['slug'] = Str::slug($data['name']) . '-' . Str::random(5);

            $animal = Animal::firstOrCreate(
                ['name' => $data['name'], 'breed' => $data['breed']],
                $data
            );

            // Sync traits
            $traitIds = AnimalTrait::whereIn('name', $traitNames)->pluck('id');
            $animal->traits()->sync($traitIds);
        }
    }
}
