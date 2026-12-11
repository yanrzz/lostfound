<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Mahasiswa;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAksesTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_admin_dan_mahasiswa_tersedia(): void
    {
        $this->assertDatabaseHas('roles', ['id' => Role::ADMIN, 'nama' => 'admin']);
        $this->assertDatabaseHas('roles', ['id' => Role::MAHASISWA, 'nama' => 'mahasiswa']);
    }

    public function test_role_terisi_otomatis_sesuai_model(): void
    {
        $admin = Admin::create(['nama' => 'Admin', 'username' => 'adm', 'password' => 'rahasia123']);
        $mhs = Mahasiswa::create(['nama' => 'Budi', 'nim' => 'D0224001', 'kontak' => '0812']);

        $this->assertTrue($admin->fresh()->isAdmin());
        $this->assertTrue($mhs->fresh()->isMahasiswa());
        $this->assertSame(1, Admin::count());
        $this->assertSame(1, Mahasiswa::count());
    }

    public function test_tamu_diarahkan_ke_login_admin(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_mahasiswa_tidak_boleh_masuk_dashboard_admin(): void
    {
        $mhs = Mahasiswa::create(['nama' => 'Budi', 'nim' => 'D0224001', 'kontak' => '0812']);

        $this->actingAs($mhs)->get('/admin')->assertStatus(403);
    }

    public function test_admin_bisa_login_dan_masuk_dashboard(): void
    {
        Admin::create(['nama' => 'Admin', 'username' => 'adm', 'password' => 'rahasia123']);

        $this->post('/admin/login', ['username' => 'adm', 'password' => 'rahasia123'])
            ->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')->assertOk();
    }

    public function test_login_gagal_jika_password_salah(): void
    {
        Admin::create(['nama' => 'Admin', 'username' => 'adm', 'password' => 'rahasia123']);

        $this->post('/admin/login', ['username' => 'adm', 'password' => 'salah'])
            ->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_akun_mahasiswa_tidak_bisa_login_lewat_form_admin(): void
    {
        Mahasiswa::create(['nama' => 'Budi', 'nim' => 'D0224001', 'kontak' => '0812', 'username' => 'budi', 'password' => 'rahasia123']);

        $this->post('/admin/login', ['username' => 'budi', 'password' => 'rahasia123'])
            ->assertSessionHas('error');
        $this->assertGuest();
    }
}
