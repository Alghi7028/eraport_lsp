<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\walas;

class WalasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
           $data = [
            [
                'nig' => '123456',
                'nama_walas' => 'Budi',
                'kelas_id' => 1,
                'password' => bcrypt('1234'),
            ],
            [
                'nig' => '123457',
                'nama_walas' => 'Siti',
                'kelas_id' => 2,
                'password' => bcrypt('1234'),
            ],
        ];

        foreach ($data as $walas) {
            walas::create($walas);
        }
    }
}
