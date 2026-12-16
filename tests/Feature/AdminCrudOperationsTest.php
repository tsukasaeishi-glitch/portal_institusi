<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudOperationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function admin(): User
    {
        return User::where('role', 'admin')->firstOrFail();
    }

    protected function editor(): User
    {
        return User::where('role', 'editor')->firstOrFail();
    }

    public function test_editor_can_create_update_and_delete_posts(): void
    {
        $editor = $this->editor();

        $this->actingAs($editor)->post(route('admin.posts.store'), [
            'title' => 'Berita Editor',
            'content' => 'Isi berita dari editor.',
            'type' => 'announcement',
            'published_at' => '2026-12-10',
        ])->assertRedirect(route('admin.posts.index'))
            ->assertSessionHas('success', 'Berita berhasil ditambahkan.');

        $post = Post::where('title', 'Berita Editor')->firstOrFail();

        $this->assertSame($editor->id, $post->user_id);
        $this->assertSame('announcement', $post->type);
        $this->assertSame('2026-12-10', $post->published_at->format('Y-m-d'));

        $this->actingAs($editor)->put(route('admin.posts.update', $post), [
            'title' => 'Berita Editor Diperbarui',
            'content' => 'Isi berita diperbarui.',
            'type' => 'news',
        ])->assertRedirect(route('admin.posts.index'))
            ->assertSessionHas('success', 'Berita berhasil diperbarui.');

        $this->assertSame('berita-editor-diperbarui', $post->fresh()->slug);

        $this->actingAs($editor)->delete(route('admin.posts.destroy', $post))
            ->assertRedirect(route('admin.posts.index'))
            ->assertSessionHas('success', 'Berita berhasil dihapus.');

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_admin_can_manage_facilities_and_old_image_is_removed_on_delete(): void
    {
        config()->set('filesystems.default', 'public');
        Storage::fake('public');

        $admin = $this->admin();
        $image = UploadedFile::fake()->create('lab.jpg', 200, 'image/jpeg');

        $this->actingAs($admin)->post(route('admin.facilities.store'), [
            'name' => 'Lab Komputasi Baru',
            'description' => 'Laboratorium komputasi baru.',
            'image' => $image,
        ])->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('success');

        $facility = Facility::where('name', 'Lab Komputasi Baru')->firstOrFail();
        $storedPath = $facility->image;

        Storage::disk('public')->assertExists($storedPath);

        $this->actingAs($admin)->put(route('admin.facilities.update', $facility), [
            'name' => 'Lab Komputasi Terpadu',
            'description' => 'Deskripsi diperbarui.',
        ])->assertRedirect(route('admin.facilities.index'));

        $this->assertSame('lab-komputasi-terpadu', $facility->fresh()->slug);

        $this->actingAs($admin)->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'));

        Storage::disk('public')->assertMissing($storedPath);
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }

    public function test_hero_slide_requires_image_on_create_and_removes_it_on_delete(): void
    {
        config()->set('filesystems.default', 'public');
        Storage::fake('public');

        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.hero-slides.store'), [
            'title' => 'Slide Tanpa Gambar',
            'subtitle' => 'Subjudul',
            'order' => 3,
        ])->assertSessionHasErrors('image');

        $image = UploadedFile::fake()->create('slide.jpg', 300, 'image/jpeg');

        $this->actingAs($admin)->post(route('admin.hero-slides.store'), [
            'title' => 'Slide Baru',
            'subtitle' => 'Subjudul slide baru',
            'order' => 3,
            'image' => $image,
        ])->assertRedirect(route('admin.hero-slides.index'));

        $slide = HeroSlide::where('title', 'Slide Baru')->firstOrFail();
        $path = $slide->image;

        Storage::disk('public')->assertExists($path);

        $this->actingAs($admin)->delete(route('admin.hero-slides.destroy', $slide))
            ->assertRedirect(route('admin.hero-slides.index'));

        Storage::disk('public')->assertMissing($path);
        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
    }

    public function test_admin_can_manage_programs_testimonials_links_and_pages(): void
    {
        $admin = $this->admin();

        // Program studi
        $this->actingAs($admin)->post(route('admin.study-programs.store'), [
            'name' => 'S1 Desain Komunikasi Visual',
            'degree' => 'S1',
            'accreditation' => 'A',
            'description' => 'Prodi DKV.',
        ])->assertRedirect(route('admin.study-programs.index'));

        $program = StudyProgram::where('name', 'S1 Desain Komunikasi Visual')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.study-programs.update', $program), [
            'name' => 'S1 Desain Komunikasi Visual',
            'degree' => 'S1',
            'accreditation' => 'Unggul',
            'description' => 'Prodi DKV terakreditasi Unggul.',
        ])->assertRedirect(route('admin.study-programs.index'));

        $this->assertSame('Unggul', $program->fresh()->accreditation);

        $this->actingAs($admin)->delete(route('admin.study-programs.destroy', $program))
            ->assertRedirect(route('admin.study-programs.index'));

        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);

        // Testimoni
        $this->actingAs($admin)->post(route('admin.testimonials.store'), [
            'name' => 'Dewi Lestari',
            'position' => 'Alumni Informatika',
            'content' => 'Pengalaman belajar yang sangat baik.',
        ])->assertRedirect(route('admin.testimonials.index'));

        $testimonial = Testimonial::where('name', 'Dewi Lestari')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.testimonials.update', $testimonial), [
            'name' => 'Dewi Lestari',
            'position' => 'Alumni Informatika',
            'content' => 'Isi testimoni diperbarui.',
        ])->assertRedirect(route('admin.testimonials.index'));

        $this->actingAs($admin)->delete(route('admin.testimonials.destroy', $testimonial))
            ->assertRedirect(route('admin.testimonials.index'));

        $this->assertDatabaseMissing('testimonials', ['id' => $testimonial->id]);

        // Tautan sistem
        $this->actingAs($admin)->post(route('admin.site-links.store'), [
            'label' => 'Repositori Riset',
            'url' => 'https://repo.kampus.ac.id',
            'order' => 5,
        ])->assertRedirect(route('admin.site-links.index'));

        $link = SiteLink::where('label', 'Repositori Riset')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.site-links.update', $link), [
            'label' => 'Repositori Institusi',
            'url' => 'https://repository.kampus.ac.id',
            'order' => 5,
        ])->assertRedirect(route('admin.site-links.index'));

        $this->actingAs($admin)->delete(route('admin.site-links.destroy', $link))
            ->assertRedirect(route('admin.site-links.index'));

        $this->assertDatabaseMissing('site_links', ['id' => $link->id]);

        // Halaman statis
        $page = Page::where('slug', 'visi-misi')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.pages.update', $page), [
            'title' => 'Visi & Misi Baru',
            'content' => "Visi baru institusi.\nMisi pertama.\nMisi kedua.",
        ])->assertRedirect(route('admin.pages.index'))
            ->assertSessionHas('success');

        $this->assertSame('Visi & Misi Baru', $page->fresh()->title);
    }

    public function test_admin_can_manage_users_and_password_is_hashed(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Operator Baru',
            'email' => 'operator@kampus.ac.id',
            'password' => 'rahasia123',
            'role' => 'editor',
        ])->assertRedirect(route('admin.users.index'));

        $user = User::where('email', 'operator@kampus.ac.id')->firstOrFail();

        $this->assertSame('editor', $user->role);
        $this->assertNotSame('rahasia123', $user->password);
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        $oldPassword = $user->password;

        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Operator Diperbarui',
            'email' => 'operator@kampus.ac.id',
            'role' => 'admin',
            'password' => '',
        ])->assertRedirect(route('admin.users.index'));

        $user->refresh();
        $this->assertSame('Operator Diperbarui', $user->name);
        $this->assertSame('admin', $user->role);
        $this->assertSame($oldPassword, $user->password);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_content_saved_by_admin_is_visible_on_public_pages(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Pengumuman Ujian Akhir',
            'content' => 'Ujian akhir semester dimulai pekan depan.',
            'type' => 'announcement',
        ]);

        $this->actingAs($admin)->post(route('admin.facilities.store'), [
            'name' => 'Gedung Kuliah Baru',
            'description' => 'Gedung kuliah dengan ruang kelas modern.',
        ]);

        $this->actingAs($admin)->post(route('admin.study-programs.store'), [
            'name' => 'S1 Statistik',
            'degree' => 'S1',
            'accreditation' => 'A',
            'description' => 'Program studi statistika terapan.',
        ]);

        $this->actingAs($admin)->post(route('admin.site-links.store'), [
            'label' => 'Jurnal Kampus',
            'url' => 'https://jurnal.kampus.ac.id',
            'order' => 9,
        ]);

        $this->get(route('portal.home'))
            ->assertOk()
            ->assertSee('Pengumuman Ujian Akhir')
            ->assertSee('Jurnal Kampus');

        $this->get(route('portal.facilities'))
            ->assertOk()
            ->assertSee('Gedung Kuliah Baru');

        $this->get(route('portal.programs'))
            ->assertOk()
            ->assertSee('S1 Statistik');

        $this->get(route('portal.news.index', ['kategori' => 'Pengumuman', 'q' => 'Ujian Akhir']))
            ->assertOk()
            ->assertSee('Pengumuman Ujian Akhir');

        $post = Post::where('title', 'Pengumuman Ujian Akhir')->firstOrFail();

        $this->get(route('portal.news.show', $post->slug))
            ->assertOk()
            ->assertSee('Ujian akhir semester dimulai pekan depan.');
    }
}
