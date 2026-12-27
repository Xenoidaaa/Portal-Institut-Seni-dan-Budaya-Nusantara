<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'email' => 'admin@example.test',
            'password' => 'rahasia123',
            'role' => 'admin',
        ]);
    }

    private function regularUser(): User
    {
        return User::factory()->create([
            'email' => 'pengguna@example.test',
            'password' => 'rahasia123',
            'role' => 'user',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function artworkPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Karya Uji Kuratorial',
            'slug' => '',
            'artist_name' => 'Seniman Uji',
            'category' => 'seni_rupa',
            'year' => 2026,
            'medium' => 'Akrilik di atas kanvas',
            'dimensions' => '100 x 80 cm',
            'description' => 'Deskripsi karya uji.',
            'exhibition_id' => '',
            'image_path' => 'images/artwork-jejak-sunyi.jpg',
            'is_featured' => '1',
            'status' => 'published',
        ], $overrides);
    }

    /**
     * @return array<string, mixed>
     */
    private function exhibitionPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Pameran Uji Kuratorial',
            'slug' => '',
            'status' => 'akan_datang',
            'start_date' => '2027-01-10',
            'end_date' => '2027-01-20',
            'opening_hours' => '09.00-17.00 WIB',
            'location' => 'Galeri Utama ISBN',
            'curator' => 'Kurator Uji',
            'ticket_info' => 'Gratis',
            'description' => 'Deskripsi pameran uji.',
            'poster_path' => 'images/poster-gema-nusantara.jpg',
            'is_featured' => '1',
        ], $overrides);
    }

    public function test_guest_diuruskan_ke_halaman_login_dan_halaman_login_tampil(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.artworks.index'))->assertRedirect(route('admin.login'));

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Masuk Panel Admin')
            ->assertDontSee('admin12345');
    }

    public function test_pengguna_biasa_mendapat_403_di_panel_admin(): void
    {
        $user = $this->regularUser();

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.artworks.index'))->assertForbidden();
    }

    public function test_admin_dapat_masuk_dan_diurger_ke_dashboard(): void
    {
        $admin = $this->admin();

        $response = $this->post(route('admin.login.attempt'), [
            'email' => $admin->email,
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Kuratorial')
            ->assertSee('Tambah Karya');
    }

    public function test_login_gagal_dan_non_admin_memakai_pesan_umum(): void
    {
        $admin = $this->admin();
        $user = $this->regularUser();

        $this->from(route('admin.login'))
            ->post(route('admin.login.attempt'), ['email' => $admin->email, 'password' => 'salah'])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi yang Anda masukkan salah.']);
        $this->assertGuest();

        $this->from(route('admin.login'))
            ->post(route('admin.login.attempt'), ['email' => $user->email, 'password' => 'rahasia123'])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi yang Anda masukkan salah.']);
        $this->assertGuest();
    }

    public function test_admin_dapat_logout(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_halaman_indeks_dan_form_admin_dapat_dirender(): void
    {
        $admin = $this->admin();

        $artwork = Artwork::create($this->artworkPayloadAttributes());
        $exhibition = Exhibition::create($this->exhibitionPayloadAttributes());
        $news = News::create([
            'title' => 'Berita Uji',
            'slug' => 'berita-uji',
            'category' => 'Kabar Kampus',
            'excerpt' => 'Ringkasan berita uji.',
            'content' => 'Isi berita uji.',
            'thumbnail_path' => 'images/news-kurasi.jpg',
            'published_at' => '2026-12-27',
            'status' => 'published',
        ]);
        $announcement = Announcement::create([
            'title' => 'Pengumuman Uji',
            'slug' => 'pengumuman-uji',
            'category' => 'Akademik',
            'content' => 'Isi pengumuman uji.',
            'published_at' => '2026-12-27',
            'status' => 'published',
        ]);

        $this->actingAs($admin);

        foreach ([
            route('admin.artworks.index'),
            route('admin.artworks.create'),
            route('admin.artworks.edit', $artwork),
            route('admin.exhibitions.index'),
            route('admin.exhibitions.create'),
            route('admin.exhibitions.edit', $exhibition),
            route('admin.news.index'),
            route('admin.news.create'),
            route('admin.news.edit', $news),
            route('admin.announcements.index'),
            route('admin.announcements.create'),
            route('admin.announcements.edit', $announcement),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_crud_karya_dengan_slug_otomatis_dan_validasi_gambar(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.artworks.store'), $this->artworkPayload())
            ->assertRedirect(route('admin.artworks.index'));

        $first = Artwork::where('title', 'Karya Uji Kuratorial')->firstOrFail();
        $this->assertSame('karya-uji-kuratorial', $first->slug);

        $this->post(route('admin.artworks.store'), $this->artworkPayload())
            ->assertRedirect(route('admin.artworks.index'));

        $this->assertDatabaseHas('artworks', ['slug' => 'karya-uji-kuratorial-2']);

        $this->from(route('admin.artworks.create'))
            ->post(route('admin.artworks.store'), $this->artworkPayload(['image_path' => 'javascript:alert(1)']))
            ->assertSessionHasErrors('image_path');

        $this->put(route('admin.artworks.update', $first), $this->artworkPayload([
            'title' => 'Karya Uji Diperbarui',
            'slug' => $first->slug,
            'is_featured' => '',
            'status' => 'draft',
        ]))->assertRedirect(route('admin.artworks.index'));

        $first->refresh();
        $this->assertSame('Karya Uji Diperbarui', $first->title);
        $this->assertSame('karya-uji-kuratorial', $first->slug);
        $this->assertFalse($first->is_featured);
        $this->assertSame('draft', $first->status);

        $this->delete(route('admin.artworks.destroy', $first))
            ->assertRedirect(route('admin.artworks.index'));
        $this->assertDatabaseMissing('artworks', ['id' => $first->id]);
    }

    public function test_crud_pameran_validasi_tanggal_dan_relasi_karya_aman(): void
    {
        $this->actingAs($this->admin());

        $this->from(route('admin.exhibitions.create'))
            ->post(route('admin.exhibitions.store'), $this->exhibitionPayload(['end_date' => '2027-01-01']))
            ->assertSessionHasErrors('end_date');

        $this->post(route('admin.exhibitions.store'), $this->exhibitionPayload())
            ->assertRedirect(route('admin.exhibitions.index'));

        $exhibition = Exhibition::where('slug', 'pameran-uji-kuratorial')->firstOrFail();

        $this->put(route('admin.exhibitions.update', $exhibition), $this->exhibitionPayload([
            'status' => 'sedang_berlangsung',
            'slug' => $exhibition->slug,
            'poster_path' => '',
        ]))->assertRedirect(route('admin.exhibitions.index'));

        $exhibition->refresh();
        $this->assertSame('sedang_berlangsung', $exhibition->status->value);
        $this->assertNull($exhibition->poster_path);

        $artwork = Artwork::create($this->artworkPayloadAttributes(['exhibition_id' => $exhibition->id]));

        $this->delete(route('admin.exhibitions.destroy', $exhibition))
            ->assertRedirect(route('admin.exhibitions.index'));

        $this->assertDatabaseMissing('exhibitions', ['id' => $exhibition->id]);
        $this->assertDatabaseHas('artworks', ['id' => $artwork->id, 'exhibition_id' => null]);
    }

    public function test_crud_berita_dan_pengumuman(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.news.store'), [
            'title' => 'Berita Baru ISBN',
            'slug' => '',
            'category' => 'Prestasi',
            'excerpt' => 'Ringkasan berita baru.',
            'content' => 'Isi berita baru.',
            'thumbnail_path' => 'images/news-tekstil.jpg',
            'published_at' => '2026-12-27',
            'status' => 'published',
        ])->assertRedirect(route('admin.news.index'));

        $news = News::where('slug', 'berita-baru-isbn')->firstOrFail();

        $this->put(route('admin.news.update', $news), [
            'title' => 'Berita Baru ISBN Diperbarui',
            'slug' => $news->slug,
            'category' => 'Prestasi',
            'excerpt' => 'Ringkasan diperbarui.',
            'content' => 'Isi berita diperbarui.',
            'thumbnail_path' => '',
            'published_at' => '2026-12-28',
            'status' => 'draft',
        ])->assertRedirect(route('admin.news.index'));

        $news->refresh();
        $this->assertSame('draft', $news->status);
        $this->assertNull($news->thumbnail_path);

        $this->delete(route('admin.news.destroy', $news))->assertRedirect(route('admin.news.index'));
        $this->assertDatabaseMissing('news', ['id' => $news->id]);

        $this->from(route('admin.announcements.create'))
            ->post(route('admin.announcements.store'), [
                'title' => 'Pengumuman Baru',
                'slug' => '',
                'category' => '',
                'content' => 'Isi pengumuman.',
                'published_at' => '2026-12-27',
                'status' => 'published',
            ])->assertSessionHasErrors('category');

        $this->post(route('admin.announcements.store'), [
            'title' => 'Pengumuman Baru ISBN',
            'slug' => '',
            'category' => 'Akademik',
            'content' => 'Isi pengumuman baru.',
            'published_at' => '2026-12-27',
            'status' => 'published',
        ])->assertRedirect(route('admin.announcements.index'));

        $announcement = Announcement::where('slug', 'pengumuman-baru-isbn')->firstOrFail();

        $this->put(route('admin.announcements.update', $announcement), [
            'title' => 'Pengumuman Baru ISBN Diperbarui',
            'slug' => $announcement->slug,
            'category' => 'Umum',
            'content' => 'Isi pengumuman diperbarui.',
            'published_at' => '2026-12-28',
            'status' => 'published',
        ])->assertRedirect(route('admin.announcements.index'));

        $announcement->refresh();
        $this->assertSame('Umum', $announcement->category);
        $this->assertSame('Pengumuman Baru ISBN Diperbarui', $announcement->title);

        $this->delete(route('admin.announcements.destroy', $announcement))
            ->assertRedirect(route('admin.announcements.index'));
        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    /**
     * @return array<string, mixed>
     */
    private function artworkPayloadAttributes(): array
    {
        return [
            'title' => 'Karya Awal',
            'slug' => 'karya-awal',
            'artist_name' => 'Seniman Awal',
            'category' => 'seni_rupa',
            'year' => 2026,
            'description' => 'Deskripsi awal.',
            'image_path' => 'images/artwork-jejak-sunyi.jpg',
            'is_featured' => false,
            'status' => 'published',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function exhibitionPayloadAttributes(): array
    {
        return [
            'title' => 'Pameran Awal',
            'slug' => 'pameran-awal',
            'status' => 'akan_datang',
            'start_date' => '2027-02-01',
            'end_date' => '2027-02-10',
            'location' => 'Galeri Utama ISBN',
            'description' => 'Deskripsi pameran awal.',
            'is_featured' => false,
        ];
    }
}
