<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $this->createSuperAdmin();
        $this->createAdmin();
        $this->createTeachers();
        $this->createStudents();
    }

    protected function createSuperAdmin(): void
    {
        $user = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@skola.test',
            'password' => Hash::make('password'),
        ]);

        $user->assignRole('super-admin');
    }

    protected function createAdmin(): void
    {
        $user = User::create([
            'name' => 'Administrator',
            'email' => 'admin@skola.test',
            'password' => Hash::make('password'),
        ]);

        $user->assignRole('admin');
    }

    protected function createTeachers(): void
    {
        $teachers = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@skola.test',
                'nip' => '198501012010011001',
                'full_name' => 'Budi Santoso, S.Pd.',
                'gender' => 'L',
                'place_of_birth' => 'Jakarta',
                'date_of_birth' => '1985-01-01',
                'education_background' => 'S1 Pendidikan Matematika',
                'phone_number' => '081234567890',
                'address' => 'Jl. Merdeka No. 1, Jakarta',
            ],
            [
                'name' => 'Siti Rahmawati',
                'email' => 'siti@skola.test',
                'nip' => '198702022010012002',
                'full_name' => 'Siti Rahmawati, S.Pd.',
                'gender' => 'P',
                'place_of_birth' => 'Bandung',
                'date_of_birth' => '1987-02-02',
                'education_background' => 'S1 Pendidikan Bahasa Inggris',
                'phone_number' => '081234567891',
                'address' => 'Jl. Asia Afrika No. 2, Bandung',
            ],
            [
                'name' => 'Ahmad Hidayat',
                'email' => 'ahmad@skola.test',
                'nip' => '199003032015011003',
                'full_name' => 'Ahmad Hidayat, S.Si.',
                'gender' => 'L',
                'place_of_birth' => 'Surabaya',
                'date_of_birth' => '1990-03-03',
                'education_background' => 'S1 Pendidikan IPA',
                'phone_number' => '081234567892',
                'address' => 'Jl. Pahlawan No. 3, Surabaya',
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi@skola.test',
                'nip' => '199104042015011004',
                'full_name' => 'Dewi Lestari, S.Pd.',
                'gender' => 'P',
                'place_of_birth' => 'Yogyakarta',
                'date_of_birth' => '1991-04-04',
                'education_background' => 'S1 Pendidikan Sejarah',
                'phone_number' => '081234567893',
                'address' => 'Jl. Malioboro No. 4, Yogyakarta',
            ],
            [
                'name' => 'Rudi Hermawan',
                'email' => 'rudi@skola.test',
                'nip' => '199205052015011005',
                'full_name' => 'Rudi Hermawan, S.Pd.',
                'gender' => 'L',
                'place_of_birth' => 'Semarang',
                'date_of_birth' => '1992-05-05',
                'education_background' => 'S1 Pendidikan Olahraga',
                'phone_number' => '081234567894',
                'address' => 'Jl. Pandanaran No. 5, Semarang',
            ],
        ];

        foreach ($teachers as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
            ]);

            $user->assignRole('teacher');

            Teacher::create([
                'user_id' => $user->id,
                'nip' => $data['nip'],
                'full_name' => $data['full_name'],
                'gender' => $data['gender'],
                'place_of_birth' => $data['place_of_birth'],
                'date_of_birth' => $data['date_of_birth'],
                'education_background' => $data['education_background'],
                'phone_number' => $data['phone_number'],
                'address' => $data['address'],
                'status' => 'Aktif',
                'is_active' => true,
            ]);
        }
    }

    protected function createStudents(): void
    {
        $students = [
            [
                'nis' => '2024001',
                'full_name' => 'Ani Fitriani',
                'gender' => 'P',
                'place_of_birth' => 'Jakarta',
                'date_of_birth' => '2008-01-15',
                'religion' => 'Islam',
                'blood_type' => 'A',
                'address' => 'Jl. Kencana No. 10, Jakarta',
                'phone_number' => '081111111001',
                'parent_name' => 'Dodi Firmansyah',
                'parent_phone' => '081111111101',
            ],
            [
                'nis' => '2024002',
                'full_name' => 'Bambang Saputra',
                'gender' => 'L',
                'place_of_birth' => 'Bandung',
                'date_of_birth' => '2008-03-20',
                'religion' => 'Islam',
                'blood_type' => 'B',
                'address' => 'Jl. Cihampelas No. 20, Bandung',
                'phone_number' => '081111111002',
                'parent_name' => 'Siti Nurhaliza',
                'parent_phone' => '081111111102',
            ],
            [
                'nis' => '2024003',
                'full_name' => 'Citra Dewi',
                'gender' => 'P',
                'place_of_birth' => 'Surabaya',
                'date_of_birth' => '2008-05-10',
                'religion' => 'Kristen',
                'blood_type' => 'O',
                'address' => 'Jl. Tunjungan No. 30, Surabaya',
                'phone_number' => '081111111003',
                'parent_name' => 'Hendra Gunawan',
                'parent_phone' => '081111111103',
            ],
            [
                'nis' => '2024004',
                'full_name' => 'Deni Kurniawan',
                'gender' => 'L',
                'place_of_birth' => 'Yogyakarta',
                'date_of_birth' => '2008-07-25',
                'religion' => 'Islam',
                'blood_type' => 'AB',
                'address' => 'Jl. Kaliurang No. 40, Yogyakarta',
                'phone_number' => '081111111004',
                'parent_name' => 'Agus Prasetyo',
                'parent_phone' => '081111111104',
            ],
            [
                'nis' => '2024005',
                'full_name' => 'Eka Putri',
                'gender' => 'P',
                'place_of_birth' => 'Semarang',
                'date_of_birth' => '2008-09-05',
                'religion' => 'Hindu',
                'blood_type' => 'A',
                'address' => 'Jl. Simpang Lima No. 50, Semarang',
                'phone_number' => '081111111005',
                'parent_name' => 'Wayan Sudarma',
                'parent_phone' => '081111111105',
            ],
            [
                'nis' => '2024006',
                'full_name' => 'Fajar Ramadhan',
                'gender' => 'L',
                'place_of_birth' => 'Medan',
                'date_of_birth' => '2008-11-12',
                'religion' => 'Islam',
                'blood_type' => 'B',
                'address' => 'Jl. Sumatra No. 60, Medan',
                'phone_number' => '081111111006',
                'parent_name' => 'Rina Marlina',
                'parent_phone' => '081111111106',
            ],
            [
                'nis' => '2024007',
                'full_name' => 'Gita Maharani',
                'gender' => 'P',
                'place_of_birth' => 'Makassar',
                'date_of_birth' => '2009-02-18',
                'religion' => 'Islam',
                'blood_type' => 'O',
                'address' => 'Jl. Pettarani No. 70, Makassar',
                'phone_number' => '081111111007',
                'parent_name' => 'Muhammad Idris',
                'parent_phone' => '081111111107',
            ],
            [
                'nis' => '2024008',
                'full_name' => 'Hadi Wijaya',
                'gender' => 'L',
                'place_of_birth' => 'Denpasar',
                'date_of_birth' => '2009-04-30',
                'religion' => 'Budha',
                'blood_type' => 'AB',
                'address' => 'Jl. Sunset Road No. 80, Denpasar',
                'phone_number' => '081111111008',
                'parent_name' => 'Ketut Suastika',
                'parent_phone' => '081111111108',
            ],
            [
                'nis' => '2024009',
                'full_name' => 'Indah Permata Sari',
                'gender' => 'P',
                'place_of_birth' => 'Palembang',
                'date_of_birth' => '2009-06-14',
                'religion' => 'Islam',
                'blood_type' => 'A',
                'address' => 'Jl. Sriwijaya No. 90, Palembang',
                'phone_number' => '081111111009',
                'parent_name' => 'Abdul Malik',
                'parent_phone' => '081111111109',
            ],
            [
                'nis' => '2024010',
                'full_name' => 'Joko Susilo',
                'gender' => 'L',
                'place_of_birth' => 'Malang',
                'date_of_birth' => '2009-08-22',
                'religion' => 'Islam',
                'blood_type' => 'B',
                'address' => 'Jl. Ijen No. 100, Malang',
                'phone_number' => '081111111010',
                'parent_name' => 'Sri Wahyuni',
                'parent_phone' => '081111111110',
            ],
        ];

        foreach ($students as $data) {
            Student::create($data);
        }
    }
}
