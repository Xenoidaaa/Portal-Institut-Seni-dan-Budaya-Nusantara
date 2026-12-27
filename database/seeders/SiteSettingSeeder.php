<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Seed konfigurasi profil, sambutan rektor, visi-misi, dan kontak footer.
     */
    public function run(): void
    {
        $settings = [
            'institution_name' => 'Institut Seni dan Budaya Nusantara',
            'institution_short_name' => 'ISBN',
            'hero_title' => 'Merawat Tradisi, Merayakan Ekspresi Kontemporer',
            'hero_description' => 'Ruang tumbuh bagi seniman, perancang, dan peneliti budaya yang menjembatani kearifan lokal Nusantara dengan wacana seni rupa, pertunjukan, dan media masa kini.',
            'hero_image' => 'images/hero-exhibition.jpg',
            'rector_name' => 'Prof. Dr. Aris Munandar, M.Sn.',
            'rector_position' => 'Rektor Institut Seni dan Budaya Nusantara',
            'rector_portrait' => 'images/rector-portrait.jpg',
            'rector_quote' => 'Seni bukan sekadar cermin masa lalu, melainkan laboratorium hidup tempat tradisi diuji, ditafsirkan ulang, dan diwariskan kepada generasi pencipta berikutnya.',
            'rector_greeting' => 'Di ISBN, setiap studio dan panggung terbuka menjadi ruang dialog antara riset akademik, penciptaan artistik, dan masyarakat luas. Kami mengundang Anda menelusuri karya terbaik sivitas akademika kami.',
            'vision' => 'Menjadi pusat unggulan pendidikan tinggi seni dan budaya di Asia Tenggara yang memadukan penguasaan tradisi Nusantara dengan inovasi artistik kontemporer.',
            'mission_1' => 'Menyelenggarakan pembelajaran berbasis studio dan riset lintas disiplin yang mendorong orisinalitas karya mahasiswa.',
            'mission_2' => 'Mendokumentasikan, merawat, dan mengadaptasi khazanah seni tradisi Nusantara ke dalam medium kontemporer.',
            'mission_3' => 'Memperluas jejaring kuratorial, residensi seniman, dan pertukaran budaya bersama institusi seni internasional.',
            'address' => 'Jl. Seni Budaya No. 45, Mantrijeron, Yogyakarta 55143',
            'phone' => '(0274) 558-920',
            'email' => 'halo@isbn.ac.id',
            'gallery_hours' => 'Selasa–Minggu, 09.00–17.00 WIB',
            'gallery_closed' => 'Senin & Hari Libur Tutup',
            'instagram_url' => 'https://www.instagram.com/',
            'youtube_url' => 'https://www.youtube.com/',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value],
            );
        }
    }
}
