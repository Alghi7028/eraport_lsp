<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\siswa;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          $data = [
            [
                'nis' => '1234001',
                'nama_siswa' => 'Andi',
                'kelas_id' => 1,
                'password' => bcrypt('1234001'),
            ],
            [
                'nis' => '1234002',
                'nama_siswa' => 'adi',
                'kelas_id' => 2,
                'password' => bcrypt('1234002'),
            ],

            [
                'nis' => '1234003',
                'nama_siswa' => 'alghi',
                'kelas_id' => 1,
                'password' => bcrypt('1234003'),
            ],
            [
                'nis' => '1234004',
                'nama_siswa' => 'azwan',
                'kelas_id' => 2,
                'password' => bcrypt('1234004'),
            ],
            [
                'nis' => '1234005',
                'nama_siswa' => 'acun',
                'kelas_id' => 2,
                'password' => bcrypt('1234005'),
            ],
            [
                'nis' => '1234006',
                'nama_siswa' => 'aming',
                'kelas_id' => 2,
                'password' => bcrypt('1234006'),
            ],
        ];

        foreach ($data as $siswa) {
            siswa::create($siswa);
        }

    }
}
