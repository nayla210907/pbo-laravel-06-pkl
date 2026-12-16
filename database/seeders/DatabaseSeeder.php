<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Evaluation;
use App\Models\Logbook;
use App\Models\Mentor;
use App\Models\Registration;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database safely and idempotently.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            // 1. Admin Account
            $admin = User::firstOrCreate(
                ['email' => 'admin@pkl.ac.id'],
                [
                    'name' => 'Administrator PKL',
                    'password' => Hash::make('password'),
                    'role' => User::ROLE_ADMIN,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );

            // 2. Companies
            $companyNusantara = Company::firstOrCreate(
                ['name' => 'PT Nusantara Digital Solusi'],
                [
                    'industry_sector' => 'Teknologi Informasi & Cloud',
                    'address' => 'Jl. Jend. Sudirman Kav. 45, Jakarta Selatan',
                    'phone' => '021-5550192',
                    'email' => 'hrd@nusantaradigital.co.id',
                    'contact_person' => 'Budi Santoso',
                    'quota' => 4,
                    'is_active' => true,
                ]
            );

            $companyKarya = Company::firstOrCreate(
                ['name' => 'CV Karya Inovasi Mandiri'],
                [
                    'industry_sector' => 'Pengembangan Sistem ERP',
                    'address' => 'Jl. Soekarno Hatta No. 112, Bandung',
                    'phone' => '022-7319044',
                    'email' => 'talent@karyainovasi.id',
                    'contact_person' => 'Rina Kusuma',
                    'quota' => 3,
                    'is_active' => true,
                ]
            );

            Company::firstOrCreate(
                ['name' => 'PT Sinergi Data Nusantara'],
                [
                    'industry_sector' => 'Data Analytics & Business Intelligence',
                    'address' => 'Jl. Ahmad Yani No. 88, Surabaya',
                    'phone' => '031-8291100',
                    'email' => 'internship@sinergidata.co.id',
                    'contact_person' => 'Dimas Prasetyo',
                    'quota' => 2,
                    'is_active' => true,
                ]
            );

            // 3. Mentors (Academic & Company - both login using role 'pembimbing')
            $academicUser1 = User::firstOrCreate(
                ['email' => 'dosen1@pkl.ac.id'],
                [
                    'name' => 'Dr. Hendra Wijaya, M.Kom',
                    'password' => Hash::make('password'),
                    'role' => User::ROLE_PEMBIMBING,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );

            $academicMentor1 = Mentor::firstOrCreate(
                ['user_id' => $academicUser1->id],
                [
                    'company_id' => null,
                    'nip_or_code' => '198204152010011008',
                    'type' => Mentor::TYPE_ACADEMIC,
                    'expertise' => 'Rekayasa Perangkat Lunak',
                    'phone' => '081234560001',
                ]
            );

            $academicUser2 = User::firstOrCreate(
                ['email' => 'dosen2@pkl.ac.id'],
                [
                    'name' => 'Siti Rahmawati, M.T',
                    'password' => Hash::make('password'),
                    'role' => User::ROLE_PEMBIMBING,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );

            $academicMentor2 = Mentor::firstOrCreate(
                ['user_id' => $academicUser2->id],
                [
                    'company_id' => null,
                    'nip_or_code' => '198811202015042003',
                    'type' => Mentor::TYPE_ACADEMIC,
                    'expertise' => 'Basis Data & Sistem Informasi',
                    'phone' => '081234560002',
                ]
            );

            $companyUser1 = User::firstOrCreate(
                ['email' => 'mentor.nusantara@pkl.ac.id'],
                [
                    'name' => 'Budi Santoso, S.Kom',
                    'password' => Hash::make('password'),
                    'role' => User::ROLE_PEMBIMBING,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );

            $companyMentor1 = Mentor::firstOrCreate(
                ['user_id' => $companyUser1->id],
                [
                    'company_id' => $companyNusantara->id,
                    'nip_or_code' => 'CMP-NDS-001',
                    'type' => Mentor::TYPE_COMPANY,
                    'expertise' => 'Engineering Manager',
                    'phone' => '081234560003',
                ]
            );

            $companyUser2 = User::firstOrCreate(
                ['email' => 'mentor.karya@pkl.ac.id'],
                [
                    'name' => 'Rina Kusuma, S.T',
                    'password' => Hash::make('password'),
                    'role' => User::ROLE_PEMBIMBING,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );

            $companyMentor2 = Mentor::firstOrCreate(
                ['user_id' => $companyUser2->id],
                [
                    'company_id' => $companyKarya->id,
                    'nip_or_code' => 'CMP-KIM-002',
                    'type' => Mentor::TYPE_COMPANY,
                    'expertise' => 'Lead ERP Architect',
                    'phone' => '081234560004',
                ]
            );

            // 4. Students
            $studentData = [
                [
                    'email' => 'mahasiswa1@pkl.ac.id',
                    'name' => 'Andi Pratama',
                    'nim' => '230101001',
                    'study_program' => 'Teknik Informatika',
                    'faculty' => 'Fakultas Teknologi Informasi',
                    'batch_year' => 2023,
                    'semester' => 6,
                    'phone' => '081355550001',
                    'address' => 'Jl. Merdeka No. 12, Jakarta',
                ],
                [
                    'email' => 'mahasiswa2@pkl.ac.id',
                    'name' => 'Dewi Lestari',
                    'nim' => '230101002',
                    'study_program' => 'Sistem Informasi',
                    'faculty' => 'Fakultas Teknologi Informasi',
                    'batch_year' => 2023,
                    'semester' => 6,
                    'phone' => '081355550002',
                    'address' => 'Jl. Diponegoro No. 40, Bandung',
                ],
                [
                    'email' => 'mahasiswa3@pkl.ac.id',
                    'name' => 'Rizky Fauzan',
                    'nim' => '230101003',
                    'study_program' => 'Teknik Informatika',
                    'faculty' => 'Fakultas Teknologi Informasi',
                    'batch_year' => 2023,
                    'semester' => 6,
                    'phone' => '081355550003',
                    'address' => 'Jl. Gatot Subroto No. 9, Surabaya',
                ],
                [
                    'email' => 'mahasiswa4@pkl.ac.id',
                    'name' => 'Nabila Putri',
                    'nim' => '230101004',
                    'study_program' => 'Sistem Informasi',
                    'faculty' => 'Fakultas Teknologi Informasi',
                    'batch_year' => 2023,
                    'semester' => 6,
                    'phone' => '081355550004',
                    'address' => 'Jl. Veteran No. 19, Yogyakarta',
                ],
            ];

            $students = [];
            foreach ($studentData as $item) {
                $user = User::firstOrCreate(
                    ['email' => $item['email']],
                    [
                        'name' => $item['name'],
                        'password' => Hash::make('password'),
                        'role' => User::ROLE_MAHASISWA,
                        'is_active' => true,
                        'email_verified_at' => now(),
                    ]
                );

                $students[$item['nim']] = Student::firstOrCreate(
                    ['user_id' => $user->id],
                    [
                        'nim' => $item['nim'],
                        'study_program' => $item['study_program'],
                        'faculty' => $item['faculty'],
                        'batch_year' => $item['batch_year'],
                        'semester' => $item['semester'],
                        'phone' => $item['phone'],
                        'address' => $item['address'],
                    ]
                );
            }

            // 5. Registrations
            $reg1 = Registration::firstOrCreate(
                ['registration_code' => 'PKL-2026-0001'],
                [
                    'student_id' => $students['230101001']->id,
                    'company_id' => $companyNusantara->id,
                    'academic_mentor_id' => $academicMentor1->id,
                    'company_mentor_id' => $companyMentor1->id,
                    'title' => 'Pengembangan Modul API Gateway & Monitoring Layanan Cloud',
                    'proposal_summary' => 'Merancang dan mengimplementasikan endpoint REST terstandarisasi serta dashboard pemantauan latensi layanan.',
                    'start_date' => now()->subDays(25)->toDateString(),
                    'end_date' => now()->addDays(65)->toDateString(),
                    'target_logbook_count' => 20,
                    'document_path' => 'documents/registrations/sample-surat-andi.pdf',
                    'status' => Registration::STATUS_APPROVED,
                    'admin_notes' => 'Disetujui. Silakan berkoordinasi dengan pembimbing kampus dan pembimbing lapangan.',
                    'verified_by' => $admin->id,
                    'verified_at' => now()->subDays(26),
                ]
            );

            $reg2 = Registration::firstOrCreate(
                ['registration_code' => 'PKL-2026-0002'],
                [
                    'student_id' => $students['230101002']->id,
                    'company_id' => $companyKarya->id,
                    'academic_mentor_id' => $academicMentor2->id,
                    'company_mentor_id' => $companyMentor2->id,
                    'title' => 'Digitalisasi Alur Persetujuan Inventaris Gudang Berbasis Web',
                    'proposal_summary' => 'Membangun modul pelacakan stok keluar masuk dan otorisasi berjenjang.',
                    'start_date' => now()->subDays(18)->toDateString(),
                    'end_date' => now()->addDays(72)->toDateString(),
                    'target_logbook_count' => 20,
                    'document_path' => 'documents/registrations/sample-surat-dewi.pdf',
                    'status' => Registration::STATUS_APPROVED,
                    'admin_notes' => 'Disetujui sesuai kuota CV Karya Inovasi Mandiri.',
                    'verified_by' => $admin->id,
                    'verified_at' => now()->subDays(19),
                ]
            );

            Registration::firstOrCreate(
                ['registration_code' => 'PKL-2026-0003'],
                [
                    'student_id' => $students['230101003']->id,
                    'company_id' => $companyNusantara->id,
                    'academic_mentor_id' => null,
                    'company_mentor_id' => null,
                    'title' => 'Implementasi Automated Testing Pipeline pada Aplikasi Web',
                    'proposal_summary' => 'Menyusun skenario uji integrasi dan otomatisasi validasi rilis.',
                    'start_date' => now()->addDays(7)->toDateString(),
                    'end_date' => now()->addDays(97)->toDateString(),
                    'target_logbook_count' => 20,
                    'document_path' => 'documents/registrations/sample-surat-rizky.pdf',
                    'status' => Registration::STATUS_PENDING,
                    'admin_notes' => null,
                    'verified_by' => null,
                    'verified_at' => null,
                ]
            );

            // 6. Logbooks for Andi (reg1: active with mixed statuses)
            if ($reg1->logbooks()->count() === 0) {
                $logbooksAndi = [
                    [
                        'activity_date' => now()->subDays(20)->toDateString(),
                        'activity_title' => 'Orientasi Lingkungan Kerja & Arsitektur Sistem',
                        'description' => 'Mengikuti sesi onboarding tim engineering dan mempelajari struktur repository microservice perusahaan.',
                        'hours' => 7.50,
                        'status' => Logbook::STATUS_APPROVED,
                        'mentor_notes' => 'Pemahaman awal sudah baik, lanjutkan ke dokumentasi endpoint.',
                        'reviewed_by' => $companyUser1->id,
                        'reviewed_at' => now()->subDays(19),
                    ],
                    [
                        'activity_date' => now()->subDays(16)->toDateString(),
                        'activity_title' => 'Perancangan Skema Validasi Request API',
                        'description' => 'Menyusun aturan validasi payload JSON dan standar respon error untuk modul autentikasi.',
                        'hours' => 8.00,
                        'status' => Logbook::STATUS_APPROVED,
                        'mentor_notes' => 'Struktur validasi sudah sesuai standar tim.',
                        'reviewed_by' => $academicUser1->id,
                        'reviewed_at' => now()->subDays(15),
                    ],
                    [
                        'activity_date' => now()->subDays(10)->toDateString(),
                        'activity_title' => 'Implementasi Rate Limiter & Logging Middleware',
                        'description' => 'Menambahkan middleware pembatasan request dan pencatatan waktu respon per endpoint.',
                        'hours' => 7.00,
                        'status' => Logbook::STATUS_APPROVED,
                        'mentor_notes' => 'Bagus, pastikan log tidak mencatat data sensitif.',
                        'reviewed_by' => $companyUser1->id,
                        'reviewed_at' => now()->subDays(9),
                    ],
                    [
                        'activity_date' => now()->subDays(4)->toDateString(),
                        'activity_title' => 'Pengujian Beban Layanan Gateway',
                        'description' => 'Melakukan uji beban awal pada staging server dan mencatat metrik latensi p95.',
                        'hours' => 6.50,
                        'status' => Logbook::STATUS_REVISION,
                        'mentor_notes' => 'Lampirkan tabel perbandingan latensi sebelum dan sesudah optimasi.',
                        'reviewed_by' => $academicUser1->id,
                        'reviewed_at' => now()->subDays(3),
                    ],
                    [
                        'activity_date' => now()->subDays(1)->toDateString(),
                        'activity_title' => 'Optimasi Query Agregasi Dashboard',
                        'description' => 'Menambahkan composite index dan menyederhanakan query ringkasan statistik harian.',
                        'hours' => 7.50,
                        'status' => Logbook::STATUS_PENDING,
                        'mentor_notes' => null,
                        'reviewed_by' => null,
                        'reviewed_at' => null,
                    ],
                ];

                foreach ($logbooksAndi as $entry) {
                    $reg1->logbooks()->create($entry);
                }
            }

            // Logbook for Dewi (reg2: last logbook > 6 days ago to demonstrate monitoring warning)
            if ($reg2->logbooks()->count() === 0) {
                $reg2->logbooks()->create([
                    'activity_date' => now()->subDays(7)->toDateString(),
                    'activity_title' => 'Analisis Kebutuhan Modul Gudang',
                    'description' => 'Wawancara singkat dengan staf logistik terkait alur permintaan barang masuk.',
                    'hours' => 6.00,
                    'status' => Logbook::STATUS_APPROVED,
                    'mentor_notes' => 'Lanjutkan penyusunan ERD modul gudang.',
                    'reviewed_by' => $companyUser2->id,
                    'reviewed_at' => now()->subDays(6),
                ]);
            }

            // 7. Evaluations & History for Andi (reg1)
            if ($reg1->evaluations()->count() === 0) {
                $academicEval = Evaluation::create([
                    'registration_id' => $reg1->id,
                    'mentor_id' => $academicMentor1->id,
                    'evaluator_user_id' => $academicUser1->id,
                    'evaluator_type' => Evaluation::TYPE_ACADEMIC,
                    'discipline_score' => 86,
                    'technical_score' => 84,
                    'communication_score' => 85,
                    'report_score' => 82,
                    'notes' => 'Penilaian progres tengah periode PKL.',
                    'evaluated_at' => now()->subDays(3),
                ]);

                // Update to demonstrate EvaluationHistory tracking before update
                $academicEval->update([
                    'report_score' => 88,
                    'final_component_score' => null, // recompute cleanly
                    'notes' => 'Revisi bab metodologi laporan sudah dilengkapi dengan baik.',
                    'evaluated_at' => now()->subDay(),
                ]);

                Evaluation::create([
                    'registration_id' => $reg1->id,
                    'mentor_id' => $companyMentor1->id,
                    'evaluator_user_id' => $companyUser1->id,
                    'evaluator_type' => Evaluation::TYPE_COMPANY,
                    'discipline_score' => 90,
                    'technical_score' => 88,
                    'communication_score' => 87,
                    'report_score' => 0,
                    'notes' => 'Inisiatif tinggi dan mampu beradaptasi cepat dengan standar tim.',
                    'evaluated_at' => now()->subDay(),
                ]);
            }
        });
    }
}
