<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Topik;
use App\Models\DosenModel;
use App\Models\MahasiswaTa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Default (Admin & User)
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin TATU',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'Mahasiswa User',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ]
        );

        // 2. Data Contoh Topik & Bidang Minat
        Topik::create([
            'nama_topik' => 'Enterprise Architecture & IT Governance',
            'rumpun_ilmu' => 'Sistem Informasi',
            'kata_kunci' => 'TOGAF, COBIT 2019, Tata Kelola TI',
            'fokus_penelitian' => 'Perancangan arsitektur enterprise dan evaluasi tata kelola teknologi informasi pada organisasi.',
        ]);

        Topik::create([
            'nama_topik' => 'UI/UX Design & Human-Computer Interaction',
            'rumpun_ilmu' => 'Rekayasa Perangkat Lunak',
            'kata_kunci' => 'Usability Testing, Design Thinking, Prototyping',
            'fokus_penelitian' => 'Analisis pengalaman pengguna dan perancangan antarmuka aplikasi berbasis kebutuhan pengguna.',
        ]);

        // 3. Data Contoh Dosen Pembimbing
        DosenModel::create([
            'nama_dosen' => 'Dr. Ir. Budi Santoso, M.T.',
            'nidn' => '0412048801',
            'jabatan_fungsional' => 'Lektor Kepala',
            'kepakaran_riset' => 'Enterprise Architecture & IT Governance',
        ]);

        DosenModel::create([
            'nama_dosen' => 'Siti Aminah, S.Kom., M.Kom.',
            'nidn' => '0425089102',
            'jabatan_fungsional' => 'Lektor',
            'kepakaran_riset' => 'UI/UX Design & Sistem Informasi',
        ]);

        // 4. Data Contoh Mahasiswa TA
        MahasiswaTa::create([
            'nim' => '1202230001',
            'nama' => 'Nur Madina Alika Putri',
            'fakultas' => 'Fakultas Rekayasa Industri',
            'jurusan' => 'S1 Sistem Informasi',
            'angkatan' => '2025',
            'sks_lulus' => 116,
            'status' => 'aktif',
            'judul_ta' => 'Perancangan Sistem Informasi Manajemen Tugas Akhir Terintegrasi Berbasis Web',
        ]);

        MahasiswaTa::create([
            'nim' => '1202230002',
            'nama' => 'Diva Azzahra',
            'fakultas' => 'Fakultas Rekayasa Industri',
            'jurusan' => 'S1 Sistem Informasi',
            'angkatan' => '2025',
            'sks_lulus' => 114,
            'status' => 'aktif',
            'judul_ta' => 'Analisis Evaluasi Usability pada Aplikasi Layanan Akademik Mahasiswa',
        ]);
    }
}