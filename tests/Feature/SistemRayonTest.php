<?php

namespace Tests\Feature;

use App\Mail\LaporanPerkembanganMail;
use App\Models\Eskul;
use App\Models\JenisPelanggaran;
use App\Models\LaporanOrangTua;
use App\Models\PembimbingSiswa;
use App\Models\Rayon;
use App\Models\SeniBudaya;
use App\Models\Siswa;
use App\Models\SiswaPresentase;
use App\Models\User;
use App\Services\PerkembanganCalculatorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SistemRayonTest extends TestCase
{
    use RefreshDatabase;

    public function test_pembimbing_can_register_and_login_with_username_or_email(): void
    {
        $response = $this->post('/register', [
            'nama_lengkap' => 'Bu Sari',
            'username' => 'busari',
            'email' => 'sari@rayon.sch.id',
            'nip' => '19900101',
            'nomor_hp' => '081200001111',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('tb_pembimbing_siswa', ['nama_lengkap' => 'Bu Sari']);

        $this->post('/logout')->assertRedirect('/login');

        // Login with username
        $this->post('/login', [
            'login' => 'busari',
            'password' => 'rahasia123',
        ])->assertRedirect('/dashboard');

        $this->post('/logout');

        // Login with email
        $this->post('/login', [
            'login' => 'sari@rayon.sch.id',
            'password' => 'rahasia123',
        ])->assertRedirect('/dashboard');
    }

    public function test_access_permission_isolates_pembimbing_from_admin_and_other_rayons(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'adm']);
        $u1 = User::factory()->create(['role' => 'pembimbing', 'username' => 'p1']);
        $p1 = PembimbingSiswa::query()->create(['user_id' => $u1->id, 'nama_lengkap' => 'P1', 'nomor_hp' => '0811']);
        $r1 = Rayon::query()->create(['pembimbing_id' => $p1->id, 'nama_rayon' => 'Rayon A']);

        $u2 = User::factory()->create(['role' => 'pembimbing', 'username' => 'p2']);
        $p2 = PembimbingSiswa::query()->create(['user_id' => $u2->id, 'nama_lengkap' => 'P2', 'nomor_hp' => '0812']);
        $r2 = Rayon::query()->create(['pembimbing_id' => $p2->id, 'nama_rayon' => 'Rayon B']);

        $s2 = Siswa::query()->create([
            'rayon_id' => $r2->id,
            'nis' => '999001',
            'nama' => 'Siswa Rayon B',
            'kelas' => 'XI',
            'ortu_nama' => 'Ortu B',
            'ortu_wa' => '0819',
        ]);

        // Pembimbing 1 cannot access /users or Siswa Rayon B
        $this->actingAs($u1)->get('/users')->assertForbidden();
        $this->actingAs($u1)->get("/siswa/{$s2->id}")->assertForbidden();

        // Admin can access /users and Siswa Rayon B
        $this->actingAs($admin)->get('/users')->assertOk();
        $this->actingAs($admin)->get("/siswa/{$s2->id}")->assertOk();
    }

    public function test_index_calculation_40_30_30_and_trend_detection(): void
    {
        $u = User::factory()->create(['role' => 'pembimbing', 'username' => 'p_calc']);
        $p = PembimbingSiswa::query()->create(['user_id' => $u->id, 'nama_lengkap' => 'Calc', 'nomor_hp' => '0811']);
        $r = Rayon::query()->create(['pembimbing_id' => $p->id, 'nama_rayon' => 'Rayon Calc']);
        $siswa = Siswa::query()->create([
            'rayon_id' => $r->id,
            'nis' => '10001',
            'nama' => 'Andi',
            'kelas' => 'XI PPLG',
            'ortu_nama' => 'Budi',
            'ortu_wa' => '08123456',
            'ortu_email' => 'budi@example.com',
        ]);

        $jenis = JenisPelanggaran::query()->create([
            'nama_pelanggaran' => 'Terlambat',
            'poin_dasar' => 10,
            'kategori' => 'Ringan',
        ]);
        $eskul = Eskul::query()->create(['nama_eskul' => 'Pramuka', 'pembimbing_guru' => 'Pak A']);
        $seni = SeniBudaya::query()->create(['nama_seni' => 'Musik', 'pembimbing_guru' => 'Bu B']);

        $prevMonth = now()->subMonth()->startOfMonth()->format('Y-m-d');
        SiswaPresentase::query()->create([
            'siswa_id' => $siswa->id,
            'bulan_tahun' => $prevMonth,
            'total_poin_pelanggaran' => 20,
            'persentase_kehadiran_eskul' => 50,
            'persentase_kehadiran_seni' => 50,
            'total_index' => 62.0,
            'tren' => 'Stabil',
        ]);

        // Current month: 1 violation (10 pts => discipline score 90), eskul 100% (1/1), seni 50% (1/2)
        // Expected index = 90*0.4 + 100*0.3 + 50*0.3 = 36 + 30 + 15 = 81.0 => Trend Positif (81 > 62)
        $this->actingAs($u)->post('/pelanggaran', [
            'student_id' => $siswa->id,
            'jenis_id' => $jenis->id,
            'tanggal_waktu' => now()->format('Y-m-d H:i:s'),
            'poin' => 10,
        ])->assertRedirect('/pelanggaran');

        $this->actingAs($u)->post('/kegiatan/eskul/presensi', [
            'eskul_id' => $eskul->id,
            'sesi_tanggal' => now()->startOfMonth()->format('Y-m-d'),
            'entries' => [
                ['siswa_id' => $siswa->id, 'status' => 'Hadir', 'poin_keaktifan' => 15],
            ],
        ])->assertRedirect();

        $this->actingAs($u)->post('/kegiatan/seni/presensi', [
            'seni_id' => $seni->id,
            'sesi_tanggal' => now()->startOfMonth()->format('Y-m-d'),
            'entries' => [
                ['siswa_id' => $siswa->id, 'status' => 'Hadir', 'skor_aktivitas' => 90],
            ],
        ])->assertRedirect();

        $this->actingAs($u)->post('/kegiatan/seni/presensi', [
            'seni_id' => $seni->id,
            'sesi_tanggal' => now()->startOfMonth()->addDay()->format('Y-m-d'),
            'entries' => [
                ['siswa_id' => $siswa->id, 'status' => 'Alpa', 'skor_aktivitas' => 0],
            ],
        ])->assertRedirect();

        $rekap = app(PerkembanganCalculatorService::class)->recalculateForStudentMonth($siswa->id, now()->startOfMonth());

        $this->assertSame(10, $rekap->total_poin_pelanggaran);
        $this->assertEquals(100.0, $rekap->persentase_kehadiran_eskul);
        $this->assertEquals(50.0, $rekap->persentase_kehadiran_seni);
        $this->assertEquals(81.0, $rekap->total_index);
        $this->assertSame('Positif', $rekap->tren);
    }

    public function test_pdf_generation_public_link_and_email_whatsapp_dispatch(): void
    {
        Storage::fake('local');
        Mail::fake();

        $u = User::factory()->create(['role' => 'pembimbing', 'username' => 'p_pdf']);
        $p = PembimbingSiswa::query()->create(['user_id' => $u->id, 'nama_lengkap' => 'Bu Pdf', 'nomor_hp' => '0811']);
        $r = Rayon::query()->create(['pembimbing_id' => $p->id, 'nama_rayon' => 'Rayon PDF']);
        $siswa = Siswa::query()->create([
            'rayon_id' => $r->id,
            'nis' => '20001',
            'nama' => 'Dewi Lestari',
            'kelas' => 'XI DKV',
            'ortu_nama' => 'Pak Hendra',
            'ortu_wa' => '08123456789',
            'ortu_email' => 'hendra@example.com',
        ]);

        $bulan = now()->format('Y-m');

        $this->actingAs($u)->post("/laporan/generate/{$siswa->id}", [
            'bulan' => $bulan,
            'catatan_pembimbing' => 'Pertahankan kedisiplinan.',
        ])->assertRedirect();

        $laporan = LaporanOrangTua::query()->where('siswa_id', $siswa->id)->firstOrFail();
        $this->assertNotNull($laporan->file_pdf_path);
        Storage::disk('local')->assertExists($laporan->file_pdf_path);

        // Public parent page
        $this->get("/laporan-publik/{$laporan->public_token}")
            ->assertOk()
            ->assertSee('Dewi Lestari')
            ->assertSee('Pertahankan kedisiplinan.');

        // Send via WhatsApp & Email
        $this->actingAs($u)->post("/laporan/{$laporan->id}/kirim", [
            'channel' => 'both',
        ])->assertRedirect();

        Mail::assertSent(LaporanPerkembanganMail::class);
        $laporan->refresh();
        $this->assertSame('Terkirim', $laporan->status_dikirim);
        $this->assertStringContainsString('Email', $laporan->dikirim_via);
    }

    public function test_all_authenticated_pages_render_successfully(): void
    {
        $this->seed();
        $admin = User::query()->where('username', 'admin')->firstOrFail();
        $siswa = Siswa::query()->firstOrFail();

        $this->get('/login')->assertOk()->assertSee('Selamat datang kembali');
        $this->get('/register')->assertOk()->assertSee('Buat Akun Pembimbing');

        // Verify admin can log in via POST /login with username & password123
        $this->post('/login', [
            'login' => 'admin',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');
        $this->post('/logout');

        $this->actingAs($admin)->get('/dashboard')->assertOk();
        $this->actingAs($admin)->get('/rayon')->assertOk();
        $this->actingAs($admin)->get('/siswa')->assertOk();
        $this->actingAs($admin)->get("/siswa/{$siswa->id}")->assertOk();
        $this->actingAs($admin)->get('/pelanggaran')->assertOk();
        $this->actingAs($admin)->get('/kegiatan')->assertOk();
        $this->actingAs($admin)->get('/laporan')->assertOk();
        $this->actingAs($admin)->get('/pengaturan')->assertOk();
        $this->actingAs($admin)->get('/users')->assertOk();
    }

    public function test_settings_controller_profile_password_and_system_update(): void
    {
        $this->seed();
        $admin = User::query()->where('username', 'admin')->firstOrFail();

        $this->actingAs($admin)->put('/pengaturan/profil', [
            'name' => 'Admin Updated',
            'username' => 'admin',
            'email' => 'admin@rayon.sch.id',
        ])->assertRedirect('/pengaturan');

        $this->actingAs($admin)->put('/pengaturan/sistem', [
            'nama_sekolah' => 'SMK Wikrama Test',
            'bobot_disiplin' => 40,
            'bobot_eskul' => 30,
            'bobot_seni' => 30,
        ])->assertRedirect('/pengaturan');

        $this->actingAs($admin)->put('/pengaturan/password', [
            'current_password' => 'password123',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect('/pengaturan');
    }
}
