<?php

namespace Tests\Feature;

use App\Models\GalleryItem;
use App\Models\KartuKeluarga;
use App\Models\KasTransaction;
use App\Models\MassSchedule;
use App\Models\ProgramKerja;
use App\Models\Umat;
use App\Models\UmatMeninggal;
use App\Models\UmatPindah;
use App\Models\UmatPindahAgama;
use App\Models\User;
use App\Support\MediaStorage;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ParishAppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_landing_page_renders_without_pengurus_or_warta_section(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Gereja Katolik Kristus Raja Semesta Alam Pasir Putih');
        $response->assertSee('P. Otto Procesus Hasugian, Pr.');
        $response->assertSee('Perayaan Ekaristi Hari Minggu');
        $response->assertSee('72 KK');
        $response->assertDontSee('Pastor & Pengurus Lingkungan');
        $response->assertDontSee('Warta & Pengumuman Lingkungan');
        $response->assertDontSee('Jadwal Misa Harian');
        $response->assertDontSee('Perayaan Hari Ini (Minggu)');
    }

    public function test_unauthenticated_admin_redirects_to_login_and_login_works(): void
    {
        $this->get('/admin/reports/umat/pdf')->assertRedirect('/admin/login');
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('Masuk Pengurus');

        $response = $this->post('/admin/login', [
            'email' => 'admin@stfilipusrasul.org',
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticated();
    }

    public function test_super_admin_can_access_dashboard_and_all_custom_pages(): void
    {
        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();
        $this->actingAs($admin);

        $kk = KartuKeluarga::firstOrFail();

        $paths = [
            '/admin',
            '/admin/program-kerja',
            '/admin/kartu-keluarga',
            '/admin/kartu-keluarga/' . $kk->id,
            '/admin/umat',
            '/admin/domisili-luar-kota',
            '/admin/umat-meninggal',
            '/admin/umat-pindah',
            '/admin/pindah-agama',
            '/admin/kas',
            '/admin/cms/landing-page',
            '/admin/cms/jadwal',
            '/admin/cms/galeri',
            '/admin/users',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_crud_kas_and_kartu_keluarga_persist_properly(): void
    {
        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();
        $this->actingAs($admin);

        $this->post('/admin/kas', [
            'tanggal' => '2026-12-02',
            'jenis' => 'masuk',
            'kategori' => 'Kolekte Test',
            'nominal' => 150000,
            'keterangan' => 'Pengujian pencatatan kas masuk',
        ])->assertRedirect();

        $this->assertDatabaseHas('kas_transactions', [
            'kategori' => 'Kolekte Test',
            'nominal' => 150000,
            'dicatat_oleh' => $admin->id,
        ]);

        $tx = KasTransaction::where('kategori', 'Kolekte Test')->firstOrFail();

        $this->put('/admin/kas/' . $tx->id, [
            'tanggal' => '2026-12-02',
            'jenis' => 'masuk',
            'kategori' => 'Kolekte Test Update',
            'nominal' => 200000,
            'keterangan' => 'Updated kas test',
        ])->assertRedirect();

        $this->assertDatabaseHas('kas_transactions', [
            'id' => $tx->id,
            'kategori' => 'Kolekte Test Update',
            'nominal' => 200000,
        ]);
    }

    public function test_bendahara_role_permissions_are_enforced(): void
    {
        $bendahara = User::where('role', User::ROLE_BENDAHARA)->firstOrFail();
        $this->actingAs($bendahara);

        $this->get('/admin')->assertOk();
        $this->get('/admin/kas')->assertOk();
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/cms/landing-page')->assertForbidden();
        $this->get('/admin/umat')->assertForbidden();
    }

    public function test_sekretaris_role_permissions_are_enforced(): void
    {
        $sekretaris = User::where('role', User::ROLE_SEKRETARIS)->firstOrFail();
        $this->actingAs($sekretaris);

        $this->get('/admin')->assertOk();
        $this->get('/admin/umat')->assertOk();
        $this->get('/admin/cms/landing-page')->assertOk();
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/kas')->assertForbidden();
    }

    public function test_pdf_and_excel_reports_return_valid_responses(): void
    {
        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();
        $this->actingAs($admin);

        $umatPdf = $this->get('/admin/reports/umat/pdf');
        $umatPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $umatPdf->headers->get('Content-Type'));

        $umatExcel = $this->get('/admin/reports/umat/excel');
        $umatExcel->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', (string) $umatExcel->headers->get('Content-Type'));

        $kasPdf = $this->get('/admin/reports/kas/pdf');
        $kasPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $kasPdf->headers->get('Content-Type'));

        $kasExcel = $this->get('/admin/reports/kas/excel');
        $kasExcel->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', (string) $kasExcel->headers->get('Content-Type'));
    }

    public function test_seeded_parish_data_matches_excel_summary_counts(): void
    {
        $this->assertSame(72, KartuKeluarga::count());
        $this->assertSame(66, KartuKeluarga::where('status_kk_biduk', 'ada')->count());
        $this->assertSame(6, KartuKeluarga::where('status_kk_biduk', 'belum')->count());

        $this->assertSame(269, Umat::count());
        $this->assertSame(259, Umat::where('status_baptis', 'katolik')->count());
        $this->assertSame(10, Umat::where('status_baptis', 'belum_baptis')->count());
        $this->assertSame(121, Umat::where('sudah_krisma', true)->count());

        $this->assertSame(42, Umat::where('is_domisili_luar_kota', true)->count());
        $this->assertSame(19, Umat::where('is_domisili_luar_kota', true)->where('jenis_kelamin', 'L')->count());
        $this->assertSame(23, Umat::where('is_domisili_luar_kota', true)->where('jenis_kelamin', 'P')->count());

        $this->assertSame(9, UmatMeninggal::count());
        $this->assertSame(21, UmatPindah::count());
        $this->assertSame(6, UmatPindahAgama::count());

        $this->assertSame(14, KasTransaction::count());
        $this->assertSame(9205000, (int) KasTransaction::where('jenis', 'masuk')->sum('nominal'));
        $this->assertSame(2475000, (int) KasTransaction::where('jenis', 'keluar')->sum('nominal'));
    }

    public function test_inactive_user_cannot_login_and_logout_works(): void
    {
        $inactive = User::create([
            'name' => 'Nonaktif User',
            'email' => 'nonaktif@stfilipusrasul.org',
            'password' => bcrypt('secret123'),
            'role' => User::ROLE_PENGURUS,
            'is_active' => false,
        ]);

        $this->post('/admin/login', [
            'email' => $inactive->email,
            'password' => 'secret123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();
        $this->actingAs($admin)
            ->post('/admin/logout')
            ->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_kartu_keluarga_and_umat_full_crud_and_filters(): void
    {
        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();
        $this->actingAs($admin);

        // Create KK
        $createKk = $this->post('/admin/kartu-keluarga', [
            'nomor_urut' => 999,
            'nama_kepala_keluarga' => 'YOHANES TEST KELUARGA',
            'status_kk_biduk' => 'ada',
            'nomor_kk_biduk' => 'K999999',
            'nomor_kontak' => '081200009999',
            'alamat' => 'Jl. Pasir Putih Test No. 9',
            'status_keaktifan' => 'aktif',
            'keterangan' => 'Uji CRUD KK',
        ]);
        $kk = KartuKeluarga::where('nama_kepala_keluarga', 'YOHANES TEST KELUARGA')->firstOrFail();
        $createKk->assertRedirect('/admin/kartu-keluarga/' . $kk->id);

        // Update KK
        $this->put('/admin/kartu-keluarga/' . $kk->id, [
            'nomor_urut' => 999,
            'nama_kepala_keluarga' => 'YOHANES TEST UPDATE',
            'status_kk_biduk' => 'belum',
            'nomor_kk_biduk' => null,
            'nomor_kontak' => '081200001111',
            'alamat' => 'Jl. Pasir Putih Baru',
            'status_keaktifan' => 'aktif',
        ])->assertRedirect();
        $this->assertDatabaseHas('kartu_keluargas', ['id' => $kk->id, 'nama_kepala_keluarga' => 'YOHANES TEST UPDATE']);

        // Search & filters on KK & Umat
        $this->get('/admin/kartu-keluarga?search=YOHANES+TEST+UPDATE&biduk=belum')->assertOk()->assertSee('YOHANES TEST UPDATE');
        $this->get('/admin/umat?usia=dewasa&jk=L&baptis=katolik&krisma=1')->assertOk();

        // Create Umat
        $this->post('/admin/umat', [
            'kartu_keluarga_id' => $kk->id,
            'nama' => 'PETRUS TEST ANGGOTA',
            'hubungan_keluarga' => 'KK',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Padang',
            'tanggal_lahir' => '1990-05-10',
            'kategori_usia' => 'dewasa',
            'status_baptis' => 'katolik',
            'sudah_krisma' => '1',
            'status_pernikahan' => 'katolik',
            'status_umat' => 'aktif',
            'is_domisili_luar_kota' => '1',
            'keterangan_luar_kota' => 'Tugas Kerja Batam',
        ])->assertRedirect();

        $umat = Umat::where('nama', 'PETRUS TEST ANGGOTA')->firstOrFail();
        $this->assertTrue($umat->is_domisili_luar_kota);

        // Update Umat
        $this->put('/admin/umat/' . $umat->id, [
            'kartu_keluarga_id' => $kk->id,
            'nama' => 'PETRUS TEST UPDATED',
            'hubungan_keluarga' => 'KK',
            'jenis_kelamin' => 'L',
            'kategori_usia' => 'dewasa',
            'status_baptis' => 'katolik',
            'status_umat' => 'aktif',
        ])->assertRedirect();
        $this->assertDatabaseHas('umats', ['id' => $umat->id, 'nama' => 'PETRUS TEST UPDATED', 'is_domisili_luar_kota' => false]);

        // Delete Umat & KK
        $this->delete('/admin/umat/' . $umat->id)->assertRedirect();
        $this->assertDatabaseMissing('umats', ['id' => $umat->id]);
        $this->delete('/admin/kartu-keluarga/' . $kk->id)->assertRedirect('/admin/kartu-keluarga');
        $this->assertDatabaseMissing('kartu_keluargas', ['id' => $kk->id]);
    }

    public function test_mutasi_luar_kota_meninggal_pindah_and_pindah_agama_crud(): void
    {
        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();
        $this->actingAs($admin);

        $umat = Umat::where('status_umat', 'aktif')->where('is_domisili_luar_kota', false)->firstOrFail();

        // Domisili Luar Kota mark & return
        $this->post('/admin/domisili-luar-kota', [
            'existing_umat_id' => $umat->id,
            'keterangan_luar_kota' => 'Kuliah di Yogyakarta',
        ])->assertRedirect();
        $this->assertTrue($umat->fresh()->is_domisili_luar_kota);

        $this->put('/admin/domisili-luar-kota/' . $umat->id, [
            'nama' => $umat->nama,
            'jenis_kelamin' => $umat->jenis_kelamin,
            'kartu_keluarga_id' => $umat->kartu_keluarga_id,
            'keterangan_luar_kota' => 'Kerja di Jakarta',
        ])->assertRedirect();
        $this->assertSame('Kerja di Jakarta', $umat->fresh()->keterangan_luar_kota);

        $this->post('/admin/domisili-luar-kota/' . $umat->id . '/kembali')->assertRedirect();
        $this->assertFalse($umat->fresh()->is_domisili_luar_kota);

        // Meninggal + auto-sync status_umat
        $this->post('/admin/umat-meninggal', [
            'umat_id' => $umat->id,
            'nama_umat' => $umat->nama,
            'tanggal_meninggal' => '2026-11-20',
            'tempat_pemakaman' => 'TPU Pasir Putih',
        ])->assertRedirect();
        $meninggal = UmatMeninggal::where('umat_id', $umat->id)->latest('id')->firstOrFail();
        $this->assertSame('meninggal', $umat->fresh()->status_umat);
        $this->put('/admin/umat-meninggal/' . $meninggal->id, [
            'umat_id' => $umat->id,
            'nama_umat' => $umat->nama,
            'tempat_pemakaman' => 'TPU Rumbai',
        ])->assertRedirect();
        $this->delete('/admin/umat-meninggal/' . $meninggal->id)->assertRedirect();

        // Pindah + auto-sync status_umat
        $this->post('/admin/umat-pindah', [
            'umat_id' => $umat->id,
            'nama_umat' => $umat->nama,
            'alamat_pindah' => 'Paroki St. Paulus',
            'tanggal_pindah' => '2026-11-21',
        ])->assertRedirect();
        $pindah = UmatPindah::where('umat_id', $umat->id)->latest('id')->firstOrFail();
        $this->assertSame('pindah', $umat->fresh()->status_umat);
        $this->put('/admin/umat-pindah/' . $pindah->id, [
            'umat_id' => $umat->id,
            'nama_umat' => $umat->nama,
            'alamat_pindah' => 'Paroki St. Maria',
        ])->assertRedirect();
        $this->delete('/admin/umat-pindah/' . $pindah->id)->assertRedirect();

        // Pindah Agama + auto-sync status_umat
        $this->post('/admin/pindah-agama', [
            'umat_id' => $umat->id,
            'nama_umat' => $umat->nama,
            'agama_baru' => 'Lainnya',
            'tanggal_pencatatan' => '2026-11-22',
        ])->assertRedirect();
        $pindahAgama = UmatPindahAgama::where('umat_id', $umat->id)->latest('id')->firstOrFail();
        $this->assertSame('pindah_agama', $umat->fresh()->status_umat);
        $this->put('/admin/pindah-agama/' . $pindahAgama->id, [
            'umat_id' => $umat->id,
            'nama_umat' => $umat->nama,
            'agama_baru' => 'Protestan',
        ])->assertRedirect();
        $this->delete('/admin/pindah-agama/' . $pindahAgama->id)->assertRedirect();
    }

    public function test_kas_upload_delete_and_cms_crud_and_user_management(): void
    {
        Storage::fake('public');

        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();
        $this->actingAs($admin);

        // Kas with fake receipt image + delete
        $this->post('/admin/kas', [
            'tanggal' => '2026-12-01',
            'jenis' => 'keluar',
            'kategori' => 'Operasional Uji',
            'nominal' => 75000,
            'keterangan' => 'Uji bukti transaksi',
            'bukti_transaksi' => UploadedFile::fake()->image('nota.jpg'),
        ])->assertRedirect();

        $tx = KasTransaction::where('kategori', 'Operasional Uji')->firstOrFail();
        $this->assertNotNull($tx->bukti_transaksi);
        Storage::disk('public')->assertExists($tx->bukti_transaksi);

        $this->get('/admin/kas?jenis=keluar&from=2026-12-01&to=2026-12-31')->assertOk()->assertSee('Operasional Uji');
        $this->delete('/admin/kas/' . $tx->id)->assertRedirect();
        $this->assertDatabaseMissing('kas_transactions', ['id' => $tx->id]);

        // CMS Landing Page update
        $this->post('/admin/cms/landing-page', [
            'site_name' => 'Lingkungan St. Filipus Rasul',
            'parish_name' => 'Gereja Katolik Kristus Raja Semesta Alam Pasir Putih',
            'hero_title' => 'Judul Hero Uji CMS',
            'about_title' => 'Tentang Lingkungan Uji',
            'show_public_stats' => '1',
        ])->assertRedirect();
        $this->get('/')->assertOk()->assertSee('Judul Hero Uji CMS');

        // CMS Jadwal CRUD
        $this->post('/admin/cms/jadwal', [
            'title' => 'Doa Rosario Uji',
            'category' => 'kegiatan_lingkungan',
            'day_text' => 'Setiap Jumat',
            'time_text' => '19.00 WIB',
            'is_active' => '1',
        ])->assertRedirect();
        $jadwal = MassSchedule::where('title', 'Doa Rosario Uji')->firstOrFail();
        $this->put('/admin/cms/jadwal/' . $jadwal->id, [
            'title' => 'Doa Rosario Updated',
            'category' => 'kegiatan_lingkungan',
            'day_text' => 'Setiap Kamis',
            'time_text' => '19.30 WIB',
            'is_active' => '1',
        ])->assertRedirect();
        $this->delete('/admin/cms/jadwal/' . $jadwal->id)->assertRedirect();

        // CMS Galeri CRUD
        $this->post('/admin/cms/galeri', [
            'title' => 'Foto Uji Kegiatan',
            'category' => 'Kegiatan',
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('galeri.jpg'),
        ])->assertRedirect();
        $galeri = GalleryItem::where('title', 'Foto Uji Kegiatan')->firstOrFail();
        $this->put('/admin/cms/galeri/' . $galeri->id, [
            'title' => 'Foto Uji Updated',
            'category' => 'Liturgi',
            'is_active' => '1',
        ])->assertRedirect();
        $this->delete('/admin/cms/galeri/' . $galeri->id)->assertRedirect();

        // User Management CRUD & self-delete guard
        $this->delete('/admin/users/' . $admin->id)->assertRedirect()->assertSessionHas('error');

        $this->post('/admin/users', [
            'name' => 'Pengurus Baru Uji',
            'email' => 'pengurus.uji@stfilipusrasul.org',
            'password' => 'password123',
            'role' => User::ROLE_PENGURUS,
            'is_active' => '1',
        ])->assertRedirect();
        $newUser = User::where('email', 'pengurus.uji@stfilipusrasul.org')->firstOrFail();

        $this->actingAs($newUser)->get('/admin/umat')->assertOk();
        $this->actingAs($newUser)->get('/admin/kas')->assertOk();
        $this->actingAs($newUser)->get('/admin/cms/landing-page')->assertForbidden();
        $this->actingAs($newUser)->get('/admin/users')->assertForbidden();

        $this->actingAs($admin)->put('/admin/users/' . $newUser->id, [
            'name' => 'Pengurus Uji Updated',
            'email' => 'pengurus.uji@stfilipusrasul.org',
            'role' => User::ROLE_BENDAHARA,
            'is_active' => '1',
        ])->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $newUser->id, 'role' => User::ROLE_BENDAHARA]);

        $this->actingAs($admin)->delete('/admin/users/' . $newUser->id)->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $newUser->id]);
    }

    public function test_database_media_storage_base64_and_static_public_url_resolution(): void
    {
        $staticUrl = MediaStorage::url('cms/gereja-tampak-depan.webp');
        $this->assertStringContainsString('/images/cms/gereja-tampak-depan.webp', (string) $staticUrl);

        config(['filesystems.media_storage' => 'database']);

        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();
        $this->actingAs($admin);

        $this->post('/admin/kas', [
            'tanggal' => '2026-12-02',
            'jenis' => 'masuk',
            'kategori' => 'Uji Base64',
            'nominal' => 50000,
            'keterangan' => 'Upload nota mode Vercel Base64',
            'bukti_transaksi' => UploadedFile::fake()->image('nota-base64.jpg', 800, 600),
        ])->assertRedirect();

        $tx = KasTransaction::where('kategori', 'Uji Base64')->firstOrFail();
        $this->assertStringStartsWith('data:image/', (string) $tx->bukti_transaksi);
        $this->assertSame($tx->bukti_transaksi, MediaStorage::url($tx->bukti_transaksi));

        $this->post('/admin/cms/galeri', [
            'title' => 'Galeri Base64 Uji',
            'category' => 'Kegiatan',
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('galeri-base64.png', 1600, 900),
        ])->assertRedirect();

        $galeri = GalleryItem::where('title', 'Galeri Base64 Uji')->firstOrFail();
        $this->assertStringStartsWith('data:image/', $galeri->image);

        $this->get('/')->assertOk()->assertSee('/media/galeri/' . $galeri->id);
        $this->get('/media/galeri/' . $galeri->id)->assertOk();
        $this->get('/admin/kas')->assertOk()->assertSee('Lihat Nota');
        $this->get('/admin/kas/' . $tx->id . '/bukti')->assertOk();
    }

    public function test_program_kerja_crud_all_roles_and_reports(): void
    {
        $bendahara = User::where('role', User::ROLE_BENDAHARA)->firstOrFail();
        $this->actingAs($bendahara);

        $this->get('/admin/program-kerja')->assertOk()->assertSee('Doa Rosario Keliling');

        $this->post('/admin/program-kerja', [
            'tahun' => 2026,
            'bidang' => 'Liturgi & Peribadatan',
            'nama_program' => 'Latihan Koor Natal Lingkungan',
            'jadwal_pelaksanaan' => 'Desember 2026',
            'penanggung_jawab' => 'Seksi Liturgi',
            'sasaran_lokasi' => 'Gereja Pasir Putih',
            'estimasi_anggaran' => 450000,
            'status' => 'direncanakan',
            'keterangan' => 'Persiapan koor malam Natal.',
        ])->assertRedirect();

        $program = ProgramKerja::where('nama_program', 'Latihan Koor Natal Lingkungan')->firstOrFail();

        $this->put('/admin/program-kerja/' . $program->id, [
            'tahun' => 2026,
            'bidang' => 'Liturgi & Peribadatan',
            'nama_program' => 'Latihan Koor Natal Updated',
            'status' => 'berjalan',
            'estimasi_anggaran' => 500000,
        ])->assertRedirect();
        $this->assertDatabaseHas('program_kerjas', ['id' => $program->id, 'status' => 'berjalan']);

        $pdf = $this->get('/admin/reports/program-kerja/pdf');
        $pdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdf->headers->get('Content-Type'));

        $excel = $this->get('/admin/reports/program-kerja/excel');
        $excel->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', (string) $excel->headers->get('Content-Type'));

        $this->delete('/admin/program-kerja/' . $program->id)->assertRedirect();
        $this->assertDatabaseMissing('program_kerjas', ['id' => $program->id]);
    }
}
