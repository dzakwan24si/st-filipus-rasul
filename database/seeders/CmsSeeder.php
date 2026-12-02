<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\ChurchLeader;
use App\Models\GalleryItem;
use App\Models\MassSchedule;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Identitas & Hero
            ['key' => 'site_name', 'value' => 'Lingkungan St. Filipus Rasul', 'group' => 'hero'],
            ['key' => 'parish_name', 'value' => 'Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih', 'group' => 'hero'],
            ['key' => 'diocese_name', 'value' => 'Keuskupan Padang — Kevikepan Riau', 'group' => 'hero'],
            ['key' => 'tagline', 'value' => 'Bersama dalam Iman, Bertumbuh dalam Pelayanan dan Persaudaraan Kristiani', 'group' => 'hero'],
            ['key' => 'hero_badge', 'value' => 'Kuasi Paroki Pasir Putih · Keuskupan Padang', 'group' => 'hero'],
            ['key' => 'hero_title', 'value' => 'Gereja Katolik Kristus Raja Semesta Alam Pasir Putih', 'group' => 'hero'],
            ['key' => 'hero_subtitle', 'value' => 'Portal informasi umat, jadwal pelayanan ekaristi, warta kegiatan, dan arsip pastoral Lingkungan St. Filipus Rasul — Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih.', 'group' => 'hero'],
            ['key' => 'hero_image', 'value' => 'cms/gereja-tampak-depan.png', 'group' => 'hero'],
            ['key' => 'hero_cta_text', 'value' => 'Lihat Jadwal Misa', 'group' => 'hero'],
            ['key' => 'hero_cta_secondary_text', 'value' => 'Profil & Sejarah Gereja', 'group' => 'hero'],

            // Profil, Sejarah & Pastor
            ['key' => 'about_title', 'value' => 'Sejarah & Profil Kuasi Paroki', 'group' => 'about'],
            ['key' => 'about_content', 'value' => '<p><strong>Gereja Katolik Kristus Raja Semesta Alam Pasir Putih</strong> merupakan Kuasi Paroki di bawah pelayanan <strong>Keuskupan Padang (Kevikepan Riau)</strong> yang berlokasi di Jl. Dagang, RT.01/RW.01, Tanah Merah, Kecamatan Siak Hulu, Kabupaten Kampar, Provinsi Riau.</p><p>Sebelumnya, gereja ini berstatus sebagai <em>Stasi Kristus Raja Semesta Alam Pasir Putih</em> di bawah naungan Paroki Santa Maria a Fatima Pekanbaru. Seiring pertumbuhan umat yang pesat di kawasan Pasir Putih, Kubang, Marpoyan Damai, dan Siak Hulu, statusnya resmi ditingkatkan menjadi <strong>Kuasi Paroki</strong> pada <strong>Minggu, 18 Januari 2026</strong> dalam Perayaan Ekaristi yang dipimpin langsung oleh Uskup Padang, <strong>Mgr. Vitus Rubianto Solichin, S.X.</strong></p><p><strong>Lingkungan St. Filipus Rasul</strong> adalah salah satu lingkungan pembinaan umat di bawah Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih yang menghimpun keluarga-keluarga Katolik dalam semangat doa, pelayanan diakonia, dan kehidupan menggereja yang guyub.</p>', 'group' => 'about'],
            ['key' => 'about_image', 'value' => 'cms/gereja-tampak-samping.png', 'group' => 'about'],
            ['key' => 'vision_text', 'value' => 'Menjadi komunitas umat beriman Katolik yang hidup, misioner, dan berakar pada Ekaristi serta solidaritas sosial di tengah masyarakat Pasir Putih dan sekitarnya.', 'group' => 'about'],
            ['key' => 'mission_text', 'value' => 'Membangun kehidupan doa dan pendalaman iman lingkungan secara rutin, mempererat persaudaraan antar keluarga Katolik, serta menjaga tertib administrasi dan kepedulian sosial umat.', 'group' => 'about'],
            ['key' => 'pastor_name', 'value' => 'P. Otto Procesus Hasugian, Pr.', 'group' => 'about'],
            ['key' => 'pastor_role', 'value' => 'Pastor Kepala Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih', 'group' => 'about'],
            ['key' => 'pastor_quote', 'value' => 'Marilah kita membangun komunitas lingkungan yang terbuka, saling meneguhkan dalam iman, dan menghadirkan kasih Kristus Raja Semesta Alam di tengah keluarga dan sesama.', 'group' => 'about'],
            ['key' => 'pastor_image', 'value' => 'cms/pastor-otto-hasugian.jpg', 'group' => 'about'],

            // Kontak, Peta & Tampilan
            ['key' => 'contact_address', 'value' => 'Jl. Dagang, RT.01/RW.01, Tanah Merah, Kec. Siak Hulu, Kab. Kampar, Riau 28284', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '-', 'group' => 'contact'],
            ['key' => 'contact_whatsapp', 'value' => '', 'group' => 'contact'],
            ['key' => 'contact_email', 'value' => 'sekretariat@stfilipusrasul.org', 'group' => 'contact'],
            ['key' => 'secretariat_hours', 'value' => 'Minggu setelah Misa Pagi (Pkl 10.30 – 12.00 WIB) & melalui Pengurus Lingkungan', 'group' => 'contact'],
            ['key' => 'maps_embed_url', 'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4774.139489014916!2d101.47720187571524!3d0.4313507638379969!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d5a577e4bea3d7%3A0x18d411aa14339847!2sGereja%20Katolik%20Stasi%20Kristus%20Raja%20Semesta%20Alam%20Pasir%20Putih!5e1!3m2!1sid!2sid!4v1788334213416!5m2!1sid!2sid', 'group' => 'contact'],
            ['key' => 'maps_link_url', 'value' => 'https://www.google.com/maps/search/?api=1&query=Gereja+Katolik+Kristus+Raja+Semesta+Alam+Pasir+Putih+Jl+Dagang+Siak+Hulu', 'group' => 'contact'],
            ['key' => 'show_public_stats', 'value' => '1', 'group' => 'contact'],
            ['key' => 'footer_text', 'value' => 'Lingkungan St. Filipus Rasul — Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih, Keuskupan Padang.', 'group' => 'contact'],
        ];

        foreach ($settings as $item) {
            SiteSetting::updateOrCreate(
                ['key' => $item['key']],
                ['value' => $item['value'], 'group' => $item['group']]
            );
        }

        SiteSetting::clearCache();

        if (MassSchedule::count() === 0) {
            MassSchedule::insert([
                [
                    'title' => 'Perayaan Ekaristi Hari Minggu',
                    'category' => 'misa_mingguan',
                    'day_text' => 'Setiap Hari Minggu',
                    'time_text' => 'Pkl 09.00 WIB',
                    'location' => 'Gereja Kristus Raja Semesta Alam Pasir Putih',
                    'notes' => 'Misa Mingguan Umat Kuasi Paroki Pasir Putih.',
                    'sort_order' => 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Perayaan Ekaristi Harian',
                    'category' => 'misa_harian',
                    'day_text' => 'Senin – Sabtu',
                    'time_text' => 'Pkl 06.00 WIB',
                    'location' => 'Gereja Kristus Raja Semesta Alam Pasir Putih',
                    'notes' => 'Misa Pagi Harian bersama Pastor Paroki.',
                    'sort_order' => 2,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Ibadat Sabda & Doa Rosario Lingkungan',
                    'category' => 'kegiatan_lingkungan',
                    'day_text' => 'Sesuai Jadwal Bulanan Lingkungan',
                    'time_text' => 'Pkl 19.30 WIB',
                    'location' => 'Rumah Umat Lingkungan St. Filipus Rasul (Bergilir)',
                    'notes' => 'Informasi tuan rumah diumumkan setiap minggu oleh pengurus lingkungan.',
                    'sort_order' => 3,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (Announcement::count() === 0) {
            Announcement::create([
                'title' => 'Peresmian Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih',
                'slug' => 'peresmian-kuasi-paroki-kristus-raja-semesta-alam-pasir-putih',
                'category' => 'Berita Paroki',
                'excerpt' => 'Bersama Mgr. Vitus Rubianto Solichin, S.X., status gereja di Pasir Putih resmi ditingkatkan menjadi Kuasi Paroki pada 18 Januari 2026.',
                'content' => '<p>Puji syukur kepada Tuhan Yang Maha Kasih. Pada hari Minggu, 18 Januari 2026, Uskup Keuskupan Padang <strong>Mgr. Vitus Rubianto Solichin, S.X.</strong> telah memimpin Perayaan Ekaristi peresmian <strong>Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih</strong> beserta pemberkatan pastoran dan pelantikan Dewan Pengurus Paroki (DPP).</p><p>Sebagai bagian dari Kuasi Paroki Pasir Putih yang dipimpin oleh Pastor Kepala Paroki <strong>P. Otto Procesus Hasugian, Pr.</strong>, umat Lingkungan St. Filipus Rasul diajak untuk semakin aktif ambil bagian dalam kehidupan liturgis, katekese, dan pelayanan kasih di lingkungan masing-masing.</p>',
                'cover_image' => 'cms/gereja-tampak-depan.png',
                'published_at' => '2026-01-18',
                'is_published' => true,
            ]);

            Announcement::create([
                'title' => 'Pemutakhiran Data Umat & Kartu Keluarga BIDUK 2026',
                'slug' => 'pemutakhiran-data-umat-dan-kk-biduk-2026',
                'category' => 'Pengumuman Lingkungan',
                'excerpt' => 'Himbauan bagi seluruh kepala keluarga di Lingkungan St. Filipus Rasul untuk memperbarui data kelahiran, sakramen, dan domisili luar kota.',
                'content' => '<p>Dalam rangka tertib administrasi pastoral Keuskupan Padang (sistem BIDUK), pengurus Lingkungan St. Filipus Rasul terus melakukan pendataan dan pemutakhiran data Kepala Keluarga beserta seluruh anggota keluarga.</p><p>Bagi keluarga yang belum memiliki Nomor KK BIDUK, mengalami penambahan anggota keluarga, anggota yang sudah menerima Sakramen Baptis/Krisma, ataupun anggota keluarga yang sedang bekerja atau kuliah di luar kota, mohon segera menghubungi Sekretaris atau Ketua Lingkungan agar data tercatat akurat.</p>',
                'cover_image' => 'cms/gereja-interior.png',
                'published_at' => '2026-06-25',
                'is_published' => true,
            ]);

            Announcement::create([
                'title' => 'Pelayanan Doa Lingkungan & Pendataan Umat Baru',
                'slug' => 'pelayanan-doa-lingkungan-dan-pendataan-umat-baru',
                'category' => 'Warta Lingkungan',
                'excerpt' => 'Informasi bagi umat Katolik yang baru berdomisili di wilayah Siak Hulu, Kubang, dan Marpoyan Damai untuk bergabung di Lingkungan St. Filipus Rasul.',
                'content' => '<p>Selamat datang bagi saudara-saudari seiman yang baru berpindah domisili di wilayah pelayanan Lingkungan St. Filipus Rasul (sekitar Jl. KH. Nasution, Kartama, Kubang Raya, Purnama, Pandau, dan Siak Hulu).</p><p>Silakan menghubungi Pengurus Lingkungan setelah Misa Minggu atau melalui kontak sekretariat untuk pendaftaran Kartu Keluarga lingkungan dan penjadwalan kunjungan pastoral.</p>',
                'cover_image' => 'cms/gereja-petugas-liturgi.png',
                'published_at' => '2026-10-15',
                'is_published' => true,
            ]);
        }

        if (GalleryItem::count() === 0) {
            GalleryItem::insert([
                [
                    'title' => 'Fasad Depan Gereja Kristus Raja Semesta Alam',
                    'caption' => 'Tampak depan gedung gereja beserta patung Kristus Raja Semesta Alam di Jl. Dagang, Tanah Merah, Siak Hulu.',
                    'category' => 'Gereja',
                    'image' => 'cms/gereja-tampak-depan.png',
                    'taken_date' => '2026-01-18',
                    'sort_order' => 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Altar & Panti Imam Gereja Pasir Putih',
                    'caption' => 'Altar dengan ukiran Perjamuan Terakhir dan Salib di Panti Imam Gereja Kristus Raja Semesta Alam.',
                    'category' => 'Liturgi',
                    'image' => 'cms/gereja-altar.png',
                    'taken_date' => '2026-01-18',
                    'sort_order' => 2,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Interior Ruang Ibadat Umat',
                    'caption' => 'Suasana dalam ruang ibadat Gereja Katolik Kristus Raja Semesta Alam Pasir Putih.',
                    'category' => 'Gereja',
                    'image' => 'cms/gereja-interior.png',
                    'taken_date' => '2026-01-18',
                    'sort_order' => 3,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Pastor & Petugas Liturgi di Panti Imam',
                    'caption' => 'Kebersamaan Pastor dan para petugas liturgi (lektor, pemazmur, dan prodiakon) usai Perayaan Ekaristi.',
                    'category' => 'Pelayanan',
                    'image' => 'cms/gereja-petugas-liturgi.png',
                    'taken_date' => '2026-01-18',
                    'sort_order' => 4,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Tampak Samping Gedung Gereja',
                    'caption' => 'Pemandangan sisi kiri dan halaman kompleks Gereja Kristus Raja Semesta Alam Pasir Putih.',
                    'category' => 'Gereja',
                    'image' => 'cms/gereja-tampak-samping.png',
                    'taken_date' => '2026-01-18',
                    'sort_order' => 5,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Pemandangan Udara Kompleks Gereja',
                    'caption' => 'Foto udara kompleks Gereja Kristus Raja Semesta Alam Pasir Putih dan lingkungan sekitarnya.',
                    'category' => 'Gereja',
                    'image' => 'cms/gereja-udara.png',
                    'taken_date' => '2026-01-18',
                    'sort_order' => 6,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (ChurchLeader::count() === 0) {
            ChurchLeader::insert([
                [
                    'name' => 'P. Otto Procesus Hasugian, Pr.',
                    'role_title' => 'Pastor Kepala Kuasi Paroki',
                    'photo' => 'cms/pastor-otto-hasugian.jpg',
                    'phone' => null,
                    'bio' => 'Pastor Kepala Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih, Keuskupan Padang.',
                    'sort_order' => 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Ketua Lingkungan St. Filipus Rasul',
                    'role_title' => 'Ketua Lingkungan (Dapat diubah di CMS)',
                    'photo' => null,
                    'phone' => null,
                    'bio' => 'Mengkoordinasikan pelayanan pastoral, pertemuan lingkungan, dan pendampingan keluarga umat Lingkungan St. Filipus Rasul.',
                    'sort_order' => 2,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Sekretaris & Pendataan BIDUK',
                    'role_title' => 'Sekretaris Lingkungan (Dapat diubah di CMS)',
                    'photo' => null,
                    'phone' => null,
                    'bio' => 'Mengelola administrasi buku umat, Kartu Keluarga BIDUK, surat pindah, dan pengumuman lingkungan.',
                    'sort_order' => 3,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Bendahara Lingkungan',
                    'role_title' => 'Bendahara Lingkungan (Dapat diubah di CMS)',
                    'photo' => null,
                    'phone' => null,
                    'bio' => 'Mengelola pencatatan kas masuk, kas keluar, dan pelaporan keuangan Lingkungan St. Filipus Rasul secara transparan.',
                    'sort_order' => 4,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
