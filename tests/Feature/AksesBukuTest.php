<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesBukuTest extends TestCase
{
    use RefreshDatabase;

    public function test_pembaca_dapat_melihat_daftar_buku(): void
    {
        $pembaca = User::factory()->create([
            'role' => 'pembaca',
        ]);

        $response = $this->actingAs($pembaca)
            ->get('/buku');

        $response->assertStatus(200);
    }

    public function test_pembaca_tidak_dapat_membuka_form_tambah_buku(): void
    {
        $pembaca = User::factory()->create([
            'role' => 'pembaca',
        ]);

        $response = $this->actingAs($pembaca)
            ->get('/buku/create');

        $response->assertStatus(403);
    }

    public function test_admin_dapat_membuka_form_tambah_buku(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->get('/buku/create');

        $response->assertStatus(200);
    }
}
