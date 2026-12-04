<?php

namespace Tests\Feature;

use App\Models\Kos;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KosDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_page_shows_published_kos_only(): void
    {
        Kos::create($this->dataKos([
            'nama' => 'Kost Putri Seturan',
            'slug' => 'kost-putri-seturan',
        ]));

        Kos::create($this->dataKos([
            'nama' => 'Kost Draft Gejayan',
            'slug' => 'kost-draft-gejayan',
            'diterbitkan' => false,
        ]));

        $this->get(route('kos.index'))
            ->assertOk()
            ->assertSee('Kost Putri Seturan')
            ->assertDontSee('Kost Draft Gejayan');
    }

    public function test_area_filter_only_shows_matching_kos(): void
    {
        Kos::create($this->dataKos([
            'nama' => 'Kost Seturan',
            'slug' => 'kost-seturan',
            'area' => 'Seturan',
        ]));

        Kos::create($this->dataKos([
            'nama' => 'Kost Gejayan',
            'slug' => 'kost-gejayan',
            'area' => 'Gejayan',
        ]));

        $this->get(route('kos.index', ['area' => 'Seturan']))
            ->assertOk()
            ->assertSee('Kost Seturan')
            ->assertDontSee('Kost Gejayan');
    }

    public function test_admin_dashboard_requires_login_and_shows_charts_after_login(): void
    {
        $this->get(route('admin.kos.index'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->create())
            ->get(route('admin.kos.index'))
            ->assertOk()
            ->assertSee('Sebaran kos per area')
            ->assertSee('Komposisi jenis kos');
    }

    private function dataKos(array $overrides = []): array
    {
        return array_merge([
            'nama' => 'Kost Uji',
            'slug' => 'kost-uji',
            'area' => 'Seturan',
            'alamat' => 'Yogyakarta',
            'jenis' => 'Putri',
            'kontak_pemilik' => '081234567890',
            'fasilitas_umum' => ['Wi-Fi'],
            'diterbitkan' => true,
        ], $overrides);
    }
}
