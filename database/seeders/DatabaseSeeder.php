<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\ReturnLoan;
use App\Models\User;
use Faker\Factory as Faker;
use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        User::create([
            'username' => 'admin',
            'nama' => 'Administrator',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'no_telepon' => $faker->phoneNumber(),
        ]);

        User::create([
            'username' => 'petugas1',
            'nama' => 'Petugas',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'no_telepon' => $faker->phoneNumber(),
        ]);

        User::create([
            'username' => 'petugas2',
            'nama' => $faker->name(),
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'no_telepon' => $faker->phoneNumber(),
        ]);

        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'username' => 'peminjam' . $i,
                'nama' => $faker->name,
                'password' => Hash::make('password'),
                'role' => 'peminjam',
                'no_telepon' => $faker->phoneNumber(),
            ]);
        }

        $kategori = ['lensa', 'kamera', 'cahaya'];
        foreach($kategori as $k) {
            Category::create([
                'nama' => ucwords($k)
            ]);
        }

        $alat = [
            [
                'id' => 1,
                'nama' => '35mm'
            ],
            [
                'id' => 1,
                'nama' => '50mm'
            ],
            [
                'id' => 2,
                'nama' => 'Cannon 34'
            ],
            [
                'id' => 2,
                'nama' => 'Sony Ultra'
            ],
            [
                'id' => 3,
                'nama' => 'Ring Light'
            ],
        ];

        foreach($alat as $a) {
            Item::create([
                'category_id' => $a['id'],
                'nama' => $a['nama'],
                'jumlah' => random_int(5, 10),
                'lokasi' => $faker->randomElement(['Lemari A1', 'Lemari B2'])
            ]);
        }

        Loan::create([
            'no_pjm' => now()->format('Ymd') . '-' . random_int(10000, 99999),
            'item_id' => 1,
            'jumlah' => 3,
            'keperluan' => 'Foto produk',
            'peminjam_id' => 5,
            'tgl_pengajuan' => now(),
            'status' => 'menunggu'
        ]);

        Loan::create([
            'no_pjm' => now()->format('Ymd') . '-' . random_int(10000, 99999),
            'item_id' => 2,
            'jumlah' => 3,
            'keperluan' => 'Latihan fotografi',
            'peminjam_id' => 5,
            'tgl_pengajuan' => now(),
            'status' => 'dibatalkan'
        ]);

        $loan = Loan::create([
            'no_pjm' => now()->format('Ymd') . '-' . random_int(10000, 99999),
            'item_id' => 5,
            'jumlah' => 3,
            'keperluan' => 'Film wawancara',
            'peminjam_id' => 5,
            'petugas_id' => 3,
            'tgl_pengajuan' => now()->subDay(),
            'tgl_dipinjam' => now()->subDay(),
            'max_kembali' => now()->subDay(),
            'catatan' => 'Harap Dijaga',
            'status' => 'dipinjam'
        ]);

        // ReturnLoan::create([
        //     'loan_id' => $loan->id,
        //     'user_id' => 3,
        //     'tgl_kembali' => now(),
        //     'kena_denda' => true,
        //     'hari_telat' => 1,
        //     'total_denda' => 50000,
        //     'catatan' => 'Terlambat'
        // ]);

        $loan = Loan::create([
            'no_pjm' => now()->format('Ymd') . '-' . random_int(10000, 99999),
            'item_id' => 4,
            'jumlah' => 3,
            'keperluan' => 'Konten masak',
            'peminjam_id' => 6,
            'petugas_id' => 3,
            'tgl_pengajuan' => now(),
            'tgl_dipinjam' => now(),
            'max_kembali' => now()->addDay(),
            'catatan' => 'Hati-hati',
            'status' => 'dikembalikan'
        ]);

        ReturnLoan::create([
            'loan_id' => $loan->id,
            'user_id' => 1,
            'tgl_kembali' => now(),
            'kena_denda' => false,
            'hari_telat' => 0,
            'total_denda' => 0,
            'catatan' => 'Lancar'
        ]);

        Loan::create([
            'no_pjm' => now()->format('Ymd') . '-' . random_int(10000, 99999),
            'item_id' => 3,
            'jumlah' => 2,
            'keperluan' => 'Dokumentasi acara',
            'peminjam_id' => 6,
            'petugas_id' => 2,
            'tgl_pengajuan' => now()->subDay(),
            'tgl_dipinjam' => now()->subDay(),
            'max_kembali' => now()->subDay(),
            'catatan' => 'Mantap',
            'status' => 'ajukan_kembali'
        ]);

        Loan::create([
            'no_pjm' => now()->format('Ymd') . '-' . random_int(10000, 99999),
            'item_id' => 4,
            'jumlah' => 2,
            'keperluan' => 'Coba Alat',
            'peminjam_id' => 6,
            'petugas_id' => 3,
            'tgl_pengajuan' => now()->subDay(),
            'tgl_dipinjam' => now()->subDay(),
            'max_kembali' => now()->subDay(),
            'status' => 'ajukan_kembali'
        ]);

        Loan::create([
            'no_pjm' => now()->format('Ymd') . '-' . random_int(10000, 99999),
            'item_id' => 3,
            'jumlah' => 2,
            'keperluan' => 'Film Kembang Mekar',
            'peminjam_id' => 6,
            'petugas_id' => 3,
            'tgl_pengajuan' => now()->subDay(),
            'tgl_dipinjam' => now()->subDay(),
            'max_kembali' => now(),
            'status' => 'ajukan_kembali'
        ]);
    }
}
