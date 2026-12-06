<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\Project;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        Profile::create([
            'name'      => 'Keygty Shafara Danan Jaya',
            'faculty'   => 'Fakultas Ilmu Komputer',
            'location'  => 'Bogor, Indonesia',
            'about'     => 'Saya Keygty Shafara Danan Jaya, mahasiswi semester 1 Program Studi Ilmu Komputer, Fakultas Ilmu Komputer, Universitas Djuanda. Sebagai mahasiswa baru, saya sedang memulai perjalanan saya di dunia teknologi dengan mempelajari dasar-dasar bahasa pemrograman dan pengembangan web, selangkah demi selangkah.',
            'instagram' => '@kyshfra',
            'contact'   => '@kekeyshafara',
        ]);

        Project::create(['title' => 'Membuat Web Profil Pribadi']);
    }
}
