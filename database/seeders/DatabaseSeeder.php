<?php

namespace Database\Seeders;

use App\Models\DataFakultas;
use App\Models\DataProgramStudi;
use App\Models\Laporan;
use App\Models\Pembayaran;
use App\Models\User;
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
        // User::factory(10)->create();

        User::create([
            'NIK'=>'123456789',
            'NamaLengkap'=>'Daven Star',
            'Alamat'=>'Distrik Tokyo',
            'JenisKelamin'=>'Laki-Laki',
            'Agama'=>'Islam',
            'TempatLahir'=>'Seoul',
            'TanggalLahir'=>'2000-08-17',
            'NoHP'=>'08912345',
            'LulusanTahun'=>2018
        ]);


        DataFakultas::create([
            'NamaFakultas'=>'Fakultas Ilmu Komputer'
        ]);

        DataProgramStudi::create([
            'NamaProgramStudi'=>'Artificial Intelegence',
            'data_fakultas_id'=>1,
        ]);

        Pembayaran::create([
            'user_id'=>1,
            'NamaLengkap'=>'Daven Star',
            'data_fakultas_id'=>1,
            'NamaFakultas'=>'Fakultas Ilmu Komputer',
            'data_program_studi_id'=>1,
            'NamaProgramStudi'=>'Artificial Intelegence',
            'Status'=>'lunas',
            'HargaBayar'=>0
        ]);

        Laporan::Create([
            'NamaLengkap'=>'Daven Star',
            'NamaFakultas'=>'Fakultas Ilmu Komputer',
            'NamaProgramStudi'=>'Artifial Intelegence',
            'pembayaran_id'=>1,
            ]);






    }
}
