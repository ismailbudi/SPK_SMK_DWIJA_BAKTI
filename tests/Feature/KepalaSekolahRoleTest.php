<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class KepalaSekolahRoleTest extends TestCase
{
    private function kepalaSekolah(): User
    {
        $user = User::where('role', 'kepala_sekolah')->first();

        if (! $user) {
            $this->markTestSkipped('Akun kepala sekolah belum tersedia.');
        }

        return $user;
    }

    public function test_sidebar_kepala_sekolah_hanya_menampilkan_menu_yang_diizinkan(): void
    {
        $response = $this->actingAs($this->kepalaSekolah())->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Hasil Perangkingan');
        $response->assertSee('href="' . url('/siswa') . '"', false);
        $response->assertSee('href="' . url('/ranking') . '"', false);
        $response->assertSee('href="' . url('/laporan') . '"', false);
        $response->assertDontSee('href="' . url('/kriteria') . '"', false);
        $response->assertDontSee('href="' . url('/nilai') . '"', false);
        $response->assertDontSee('href="' . url('/roc') . '"', false);
        $response->assertDontSee('href="' . url('/moora') . '"', false);
    }

    public function test_kepala_sekolah_tidak_dapat_mengakses_menu_khusus_admin(): void
    {
        $this->actingAs($this->kepalaSekolah());

        foreach (['/kriteria', '/nilai', '/roc', '/moora'] as $uri) {
            $this->get($uri)->assertForbidden();
        }

        foreach (['/siswa', '/ranking', '/laporan'] as $uri) {
            $this->get($uri)->assertOk();
        }
    }
}
