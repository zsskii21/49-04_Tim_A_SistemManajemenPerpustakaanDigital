<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Akun demo untuk tes role (password hanya untuk pengembangan, ganti saat deployment)
        $this->buatUser('Admin Perpustakaan', 'admin@perpus.test', 'admin12345', 'admin');
        $this->buatUser('Member Perpustakaan', 'member@perpus.test', 'member12345', 'member');

        $data = [
            ['judul' => 'Laskar Pelangi', 'isbn' => '9789793062792', 'tahun_terbit' => 2005, 'pengarang' => 'Andrea Hirata', 'kategori' => 'Novel'],
            ['judul' => 'Bumi Manusia', 'isbn' => '9789799731234', 'tahun_terbit' => 1980, 'pengarang' => 'Pramoedya Ananta Toer', 'kategori' => 'Sastra'],
            ['judul' => 'Dasar-Dasar Pemrograman Web', 'isbn' => '9786020000011', 'tahun_terbit' => 2020, 'pengarang' => 'Budi Santoso', 'kategori' => 'Teknologi'],
        ];

        foreach ($data as $item) {
            Buku::firstOrCreate(['isbn' => $item['isbn']], $item);
        }
    }

    private function buatUser(string $nama, string $email, string $password, string $role): void
    {
        $user = User::firstOrNew(['email' => $email]);
        $user->name = $nama;
        $user->password = Hash::make($password);
        $user->role = $role; // diisi langsung, karena 'role' tidak ada di $fillable
        $user->save();
    }
}
