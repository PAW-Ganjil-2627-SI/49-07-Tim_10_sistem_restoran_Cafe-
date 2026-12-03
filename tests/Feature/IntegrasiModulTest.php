<?php

namespace Tests\Feature;

use App\Models\Meja;
use App\Models\Menu;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Memastikan modul Buku Menu dan Master Meja & Area berjalan bersama dalam satu web.
 */
class IntegrasiModulTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function admin(): User
    {
        return User::where('email', 'admin@meja.test')->first();
    }

    private function staff(): User
    {
        return User::where('email', 'staff@meja.test')->first();
    }

    public function test_login_dengan_email_dan_username_dari_kedua_modul(): void
    {
        $akun = [
            ['admin@meja.test', 'admin123'],
            ['staff@meja.test', 'staff123'],
            ['admin', 'admin123'],
            ['petugas', 'petugas123'],
        ];

        foreach ($akun as [$login, $password]) {
            $this->post('/login', ['email' => $login, 'password' => $password])
                ->assertRedirect(route('beranda'));
            $this->assertAuthenticated();
            $this->post('/logout');
        }

        $this->post('/login', ['email' => 'admin', 'password' => 'salah'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_semua_halaman_punya_navigasi_antar_modul(): void
    {
        $menu = Menu::first();
        $meja = Meja::first();

        $halaman = [
            route('beranda'),
            route('menu.index'), route('menu.create'), route('menu.edit', $menu->id),
            route('meja.index'), route('meja.create'), route('meja.edit', $meja),
        ];

        foreach ($halaman as $url) {
            $this->actingAs($this->admin())->get($url)
                ->assertOk()
                ->assertSee(route('beranda'), false)
                ->assertSee(route('menu.index'), false)
                ->assertSee(route('meja.index'), false);
        }
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        foreach (['/', '/menu', '/menu/tambah', '/meja', '/meja/create'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_crud_menu(): void
    {
        $this->actingAs($this->staff());

        $this->post(route('menu.store'), [
            'nama_menu' => 'Mie Ayam', 'deskripsi' => 'Mie dengan ayam kecap',
            'harga' => '20000', 'halal' => 'Halal', 'alergen' => 'Gluten',
        ])->assertRedirect(route('menu.index'));

        $menu = Menu::where('nama_menu', 'Mie Ayam')->firstOrFail();

        $this->put(route('menu.update', $menu->id), [
            'nama_menu' => 'Mie Ayam Bakso', 'deskripsi' => 'Mie dengan ayam dan bakso',
            'harga' => '23000', 'halal' => 'Halal',
        ])->assertRedirect(route('menu.index'));
        $this->assertDatabaseHas('menus', ['id' => $menu->id, 'nama_menu' => 'Mie Ayam Bakso']);

        // Validasi: kolom wajib kosong
        $this->post(route('menu.store'), [])->assertSessionHasErrors(['nama_menu', 'deskripsi', 'harga', 'halal']);

        // Staff tidak boleh menghapus
        $this->delete(route('menu.destroy', $menu->id))->assertRedirect(route('menu.index'));
        $this->assertDatabaseHas('menus', ['id' => $menu->id]);

        // Admin boleh menghapus
        $this->actingAs($this->admin())
            ->delete(route('menu.destroy', $menu->id))->assertRedirect(route('menu.index'));
        $this->assertDatabaseMissing('menus', ['id' => $menu->id]);
    }

    public function test_crud_meja(): void
    {
        $this->actingAs($this->staff());

        $this->post(route('meja.store'), [
            'nomor_meja' => 'M-09', 'kapasitas' => 4, 'zonasi' => 'Indoor', 'status' => 'Tersedia',
        ])->assertRedirect(route('meja.index'));

        $meja = Meja::where('nomor_meja', 'M-09')->firstOrFail();

        $this->put(route('meja.update', $meja), [
            'nomor_meja' => 'M-09', 'kapasitas' => 8, 'zonasi' => 'VIP', 'status' => 'Terisi',
        ])->assertRedirect(route('meja.index'));
        $this->assertDatabaseHas('meja', ['id' => $meja->id, 'kapasitas' => 8, 'zonasi' => 'VIP']);

        // Nomor meja duplikat ditolak
        $this->post(route('meja.store'), [
            'nomor_meja' => 'M-01', 'kapasitas' => 2, 'zonasi' => 'Indoor', 'status' => 'Tersedia',
        ])->assertSessionHasErrors('nomor_meja');

        // Staff tidak boleh menghapus
        $this->delete(route('meja.destroy', $meja))->assertRedirect(route('meja.index'));
        $this->assertDatabaseHas('meja', ['id' => $meja->id]);

        // Admin boleh menghapus
        $this->actingAs($this->admin())
            ->delete(route('meja.destroy', $meja))->assertRedirect(route('meja.index'));
        $this->assertDatabaseMissing('meja', ['id' => $meja->id]);
    }

    public function test_tombol_hapus_hanya_tampil_untuk_admin(): void
    {
        $this->actingAs($this->staff())->get(route('menu.index'))->assertDontSee('dialog-hapus', false);
        $this->actingAs($this->staff())->get(route('meja.index'))->assertDontSee('dialog-hapus', false);
        $this->actingAs($this->admin())->get(route('menu.index'))->assertSee('dialog-hapus', false);
        $this->actingAs($this->admin())->get(route('meja.index'))->assertSee('dialog-hapus', false);
    }

    public function test_seeder_bisa_dijalankan_ulang(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->assertSame(3, Meja::count());
        $this->assertSame(3, Menu::count());
        $this->assertSame(4, User::count());
    }
}
