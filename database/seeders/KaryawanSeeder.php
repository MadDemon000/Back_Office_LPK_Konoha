<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Database\Seeder;

class KaryawanSeeder extends Seeder
{
    public function run(): void
    {
        $karyawan = [
            [
                'name' => 'Mujibur Rahman',
                'email' => 'rahmansuki1@gmail.com',
                'employee_id' => 'KRY001',
                'password' => 'suki001',
                'role' => 'Direktur Utama',
            ],
            [
                'name' => 'D. Lutfizz',
                'email' => 'maskriwil7@gmail.com',
                'employee_id' => 'KRY002',
                'password' => 'lutfi002',
                'role' => 'Kepala Akademik',
            ],
            [
                'name' => 'Satrio Dwi',
                'email' => 'satrioperjaka@gmail.com',
                'employee_id' => 'KRY003',
                'password' => 'satrio003',
                'role' => 'Administrasi',
            ],
            [
                'name' => 'Rivaldi Syamsu',
                'email' => 'rivaldi12@gmail.com',
                'employee_id' => 'KRY004',
                'password' => 'rivaldi004',
                'role' => 'Penempatan Magang',
            ],
        ];

        foreach ($karyawan as $data) {
            Karyawan::updateOrCreate(
                ['employee_id' => $data['employee_id']],
                [
                    'nama' => $data['name'],
                    'jabatan' => $data['role'],
                    'no_hp' => null,
                    'alamat' => null,
                ]
            );

            User::updateOrCreate(
                ['employee_id' => $data['employee_id']],
                [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => $data['password'],
                    'role' => $data['role'],
                ]
            );
        }
    }
}