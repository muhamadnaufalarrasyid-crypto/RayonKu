<?php

namespace Database\Seeders;

use App\Models\Eskul;
use App\Models\EskulPresentase;
use App\Models\JenisPelanggaran;
use App\Models\LaporanPelanggaran;
use App\Models\PembimbingSiswa;
use App\Models\Rayon;
use App\Models\SeniBudaya;
use App\Models\SeniBudayaPresentase;
use App\Models\Siswa;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\PerkembanganCalculatorService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        SystemSetting::setValue('nama_sekolah', 'SMK Wikrama Pembinaan Rayon');
        SystemSetting::setValue('bobot_disiplin', '40');
        SystemSetting::setValue('bobot_eskul', '30');
        SystemSetting::setValue('bobot_seni', '30');

        // 1. Admin Account
        User::query()->updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator Kesiswaan',
                'email' => 'admin@rayon.sch.id',
                'role' => 'admin',
                'is_active' => true,
                'password' => 'password123',
            ]
        );

        // 2. Pembimbing Rayon Accounts
        $uPembimbing1 = User::query()->updateOrCreate(
            ['username' => 'trinov'],
            [
                'name' => 'Tri Novianti, S.Pd',
                'email' => 'trinovi@rayon.sch.id',
                'role' => 'pembimbing',
                'is_active' => true,
                'password' => 'password123',
            ]
        );

        $pembimbing1 = PembimbingSiswa::query()->updateOrCreate(
            ['user_id' => $uPembimbing1->id],
            [
                'nama_lengkap' => 'Tri Novianti, S.Pd',
                'nip' => '198904152019032008',
                'nomor_hp' => '081234567890',
            ]
        );

        $uPembimbing2 = User::query()->updateOrCreate(
            ['username' => 'budi_rayon'],
            [
                'name' => 'Budi Santoso, S.Kom',
                'email' => 'budi@rayon.sch.id',
                'role' => 'pembimbing',
                'is_active' => true,
                'password' => 'password123',
            ]
        );

        $pembimbing2 = PembimbingSiswa::query()->updateOrCreate(
            ['user_id' => $uPembimbing2->id],
            [
                'nama_lengkap' => 'Budi Santoso, S.Kom',
                'nip' => '199107202020121004',
                'nomor_hp' => '081298765432',
            ]
        );

        // 3. Rayons
        $rayon1 = Rayon::query()->updateOrCreate(
            ['nama_rayon' => 'Rayon Cicurug 1'],
            [
                'pembimbing_id' => $pembimbing1->id,
                'deskripsi' => 'Wilayah pembinaan siswa area Cicurug dan Cigombong',
            ]
        );

        $rayon2 = Rayon::query()->updateOrCreate(
            ['nama_rayon' => 'Rayon Tajur 2'],
            [
                'pembimbing_id' => $pembimbing2->id,
                'deskripsi' => 'Wilayah pembinaan siswa area Tajur dan Wangun',
            ]
        );

        // 4. Master Jenis Pelanggaran
        $jenisData = [
            ['nama_pelanggaran' => 'Terlambat Masuk Sekolah (> 15 Menit)', 'poin_dasar' => 5, 'kategori' => 'Ringan'],
            ['nama_pelanggaran' => 'Atribut Seragam Tidak Lengkap', 'poin_dasar' => 5, 'kategori' => 'Ringan'],
            ['nama_pelanggaran' => 'Tidak Mengikuti Apel Pagi', 'poin_dasar' => 10, 'kategori' => 'Ringan'],
            ['nama_pelanggaran' => 'Alpa / Tidak Hadir Tanpa Keterangan', 'poin_dasar' => 15, 'kategori' => 'Sedang'],
            ['nama_pelanggaran' => 'Menggunakan HP Saat Jam Pelajaran', 'poin_dasar' => 15, 'kategori' => 'Sedang'],
            ['nama_pelanggaran' => 'Keluar Lingkungan Sekolah Tanpa Izin', 'poin_dasar' => 25, 'kategori' => 'Berat'],
        ];

        $jenisModels = [];
        foreach ($jenisData as $item) {
            $jenisModels[] = JenisPelanggaran::query()->firstOrCreate(
                ['nama_pelanggaran' => $item['nama_pelanggaran']],
                $item
            );
        }

        // 5. Master Eskul & Seni Budaya
        $eskul1 = Eskul::query()->firstOrCreate(['nama_eskul' => 'Pramuka'], ['pembimbing_guru' => 'Pak Hendra, S.Pd']);
        $eskul2 = Eskul::query()->firstOrCreate(['nama_eskul' => 'Futsal & Olahraga'], ['pembimbing_guru' => 'Pak Rizky, S.Or']);
        $eskul3 = Eskul::query()->firstOrCreate(['nama_eskul' => 'English Club / IT'], ['pembimbing_guru' => 'Bu Maya, M.Pd']);

        $seni1 = SeniBudaya::query()->firstOrCreate(['nama_seni' => 'Seni Tari Tradisional'], ['pembimbing_guru' => 'Bu Dewi, S.Sn']);
        $seni2 = SeniBudaya::query()->firstOrCreate(['nama_seni' => 'Paduan Suara & Musik'], ['pembimbing_guru' => 'Pak Ardi, S.Sn']);
        $seni3 = SeniBudaya::query()->firstOrCreate(['nama_seni' => 'Desain & Kaligrafi'], ['pembimbing_guru' => 'Bu Ratna, S.Pd']);

        // 6. Siswa
        $siswaList = [
            ['rayon_id' => $rayon1->id, 'nis' => '12400101', 'nama' => 'Ahmad Fauzan', 'kelas' => 'XI PPLG 1', 'ortu_nama' => 'H. Abdullah', 'ortu_wa' => '081311112222', 'ortu_email' => 'abdullah.ortu@example.com'],
            ['rayon_id' => $rayon1->id, 'nis' => '12400102', 'nama' => 'Siti Aisyah Putri', 'kelas' => 'XI PPLG 1', 'ortu_nama' => 'Ibu Aminah', 'ortu_wa' => '081322223333', 'ortu_email' => 'aminah.ortu@example.com'],
            ['rayon_id' => $rayon1->id, 'nis' => '12400103', 'nama' => 'Raka Pratama', 'kelas' => 'XI TJKT 2', 'ortu_nama' => 'Bapak Suparman', 'ortu_wa' => '081333334444', 'ortu_email' => 'suparman.ortu@example.com'],
            ['rayon_id' => $rayon1->id, 'nis' => '12400104', 'nama' => 'Nadia Khairunnisa', 'kelas' => 'X DKV 1', 'ortu_nama' => 'Ibu Kartini', 'ortu_wa' => '081344445555', 'ortu_email' => 'kartini.ortu@example.com'],
            ['rayon_id' => $rayon1->id, 'nis' => '12400105', 'nama' => 'Dimas Saputra', 'kelas' => 'X PPLG 2', 'ortu_nama' => 'Bapak Joko', 'ortu_wa' => '081355556666', 'ortu_email' => 'joko.ortu@example.com'],
            ['rayon_id' => $rayon2->id, 'nis' => '12400201', 'nama' => 'Farhan Maulana', 'kelas' => 'XI TJKT 1', 'ortu_nama' => 'Bapak Hasan', 'ortu_wa' => '081366667777', 'ortu_email' => 'hasan.ortu@example.com'],
            ['rayon_id' => $rayon2->id, 'nis' => '12400202', 'nama' => 'Zahra Amelia', 'kelas' => 'XI DKV 2', 'ortu_nama' => 'Ibu Sri', 'ortu_wa' => '081377778888', 'ortu_email' => 'sri.ortu@example.com'],
            ['rayon_id' => $rayon2->id, 'nis' => '12400203', 'nama' => 'Bagas Wijaya', 'kelas' => 'X TJKT 1', 'ortu_nama' => 'Bapak Hendro', 'ortu_wa' => '081388889999', 'ortu_email' => 'hendro.ortu@example.com'],
        ];

        $siswas = [];
        foreach ($siswaList as $sData) {
            $siswas[] = Siswa::query()->updateOrCreate(['nis' => $sData['nis']], $sData);
        }

        // Seed 3 months of activity so Dashboard & Student Detail trend charts look rich immediately
        if (LaporanPelanggaran::query()->count() === 0 && EskulPresentase::query()->count() === 0) {
            $calculator = app(PerkembanganCalculatorService::class);
            $months = [
                now()->subMonths(2)->startOfMonth(),
                now()->subMonths(1)->startOfMonth(),
                now()->startOfMonth(),
            ];

            foreach ($siswas as $idx => $siswa) {
                foreach ($months as $mIdx => $monthStart) {
                    // Add 2 eskul sessions and 2 seni sessions per month
                    foreach ([5, 12] as $day) {
                        $sesiDate = $monthStart->copy()->day($day)->toDateString();
                        $eskulStatus = ($idx === 2 && $mIdx === 2) || ($idx === 4 && $day === 12) ? 'Alpa' : (($idx === 0 && $mIdx === 0) ? 'Izin' : 'Hadir');
                        $seniStatus = ($idx === 2 && $mIdx >= 1) ? 'Alpa' : (($idx === 4 && $mIdx === 2 && $day === 5) ? 'Sakit' : 'Hadir');

                        EskulPresentase::query()->create([
                            'siswa_id' => $siswa->id,
                            'eskul_id' => [$eskul1->id, $eskul2->id, $eskul3->id][$idx % 3],
                            'sesi_tanggal' => $sesiDate,
                            'status' => $eskulStatus,
                            'poin_keaktifan' => $eskulStatus === 'Hadir' ? 15 : 0,
                        ]);

                        SeniBudayaPresentase::query()->create([
                            'siswa_id' => $siswa->id,
                            'seni_id' => [$seni1->id, $seni2->id, $seni3->id][$idx % 3],
                            'sesi_tanggal' => $sesiDate,
                            'status' => $seniStatus,
                            'skor_aktivitas' => $seniStatus === 'Hadir' ? 88 : 0,
                            'deskripsi' => $seniStatus === 'Hadir' ? 'Aktif berlatih dan berkolaborasi dengan baik' : null,
                        ]);
                    }

                    // Realistic violation improvement / regression stories
                    if ($idx === 0 && $mIdx === 0) {
                        // Ahmad Fauzan was late twice 2 months ago, then improved!
                        LaporanPelanggaran::query()->create([
                            'student_id' => $siswa->id,
                            'jenis_id' => $jenisModels[0]->id,
                            'tanggal_waktu' => $monthStart->copy()->day(4)->setTime(7, 25),
                            'poin' => 5,
                            'deskripsi' => 'Terlambat karena hujan deras.',
                        ]);
                        LaporanPelanggaran::query()->create([
                            'student_id' => $siswa->id,
                            'jenis_id' => $jenisModels[1]->id,
                            'tanggal_waktu' => $monthStart->copy()->day(14)->setTime(8, 0),
                            'poin' => 5,
                            'deskripsi' => 'Tidak memakai dasi saat upacara.',
                        ]);
                    } elseif ($idx === 2 && $mIdx === 2) {
                        // Raka Pratama needs attention this month
                        LaporanPelanggaran::query()->create([
                            'student_id' => $siswa->id,
                            'jenis_id' => $jenisModels[3]->id,
                            'tanggal_waktu' => $monthStart->copy()->day(1)->setTime(9, 0),
                            'poin' => 15,
                            'deskripsi' => 'Tidak hadir tanpa keterangan orang tua.',
                        ]);
                        LaporanPelanggaran::query()->create([
                            'student_id' => $siswa->id,
                            'jenis_id' => $jenisModels[4]->id,
                            'tanggal_waktu' => $monthStart->copy()->day(2)->setTime(10, 30),
                            'poin' => 15,
                            'deskripsi' => 'Menggunakan ponsel saat jam produktif.',
                        ]);
                    } elseif ($idx === 4 && $mIdx === 1) {
                        LaporanPelanggaran::query()->create([
                            'student_id' => $siswa->id,
                            'jenis_id' => $jenisModels[0]->id,
                            'tanggal_waktu' => $monthStart->copy()->day(9)->setTime(7, 20),
                            'poin' => 5,
                            'deskripsi' => 'Terlambat masuk gerbang sekolah.',
                        ]);
                    }

                    $calculator->recalculateForStudentMonth($siswa->id, $monthStart);
                }
            }
        }
    }
}
