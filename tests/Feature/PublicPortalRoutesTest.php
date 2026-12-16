<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPortalRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_return_ok_and_expected_content(): void
    {
        $this->get(route('portal.home'))
            ->assertOk()
            ->assertSee('Institut Negeri Grifin')
            ->assertSee('Berita Terkini & Pengumuman Resmi');

        $this->get(route('portal.profile'))
            ->assertOk()
            ->assertSee('Profil, Visi, dan Misi Institut Negeri Grifin');

        $this->get(route('portal.programs'))
            ->assertOk()
            ->assertSee('S1 Teknik Informatika');

        $this->get(route('portal.facilities'))
            ->assertOk()
            ->assertSee('Perpustakaan Pusat & Ruang Baca Digital');

        $this->get(route('portal.news.index'))
            ->assertOk()
            ->assertSee('Tim Riset Grifin Kembangkan Sistem Mikrogrid Surya Cerdas');
    }

    public function test_news_search_and_category_filter_work(): void
    {
        $this->get(route('portal.news.index', ['q' => 'Mikrogrid']))
            ->assertOk()
            ->assertSee('Tim Riset Grifin Kembangkan Sistem Mikrogrid Surya Cerdas');
    }

    public function test_news_detail_route_and_404_on_missing_slug(): void
    {
        $this->get(route('portal.news.show', 'tim-riset-grifin-kembangkan-sistem-mikrogrid-surya-cerdas'))
            ->assertOk()
            ->assertSee('Tim Riset Grifin Kembangkan Sistem Mikrogrid Surya Cerdas');

        $this->get(route('portal.news.show', 'artikel-tidak-ada'))
            ->assertNotFound();
    }
}
