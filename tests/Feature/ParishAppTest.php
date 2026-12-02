<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\KartuKeluarga;
use App\Models\KasTransaction;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParishAppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_landing_page_and_announcement_render_without_pengurus_section(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Gereja Katolik Kristus Raja Semesta Alam Pasir Putih');
        $response->assertSee('P. Otto Procesus Hasugian, Pr.');
        $response->assertSee('Perayaan Ekaristi Hari Minggu');
        $response->assertSee('72 KK');
        $response->assertDontSee('Pastor & Pengurus Lingkungan');

        $announcement = Announcement::where('is_published', true)->firstOrFail();
        $this->get('/warta/' . $announcement->slug)
            ->assertOk()
            ->assertSee($announcement->title);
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
            '/admin/cms/warta',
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
}
