<?php

namespace Tests\Feature;

use App\Models\Guru;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GuruUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_update_jenis_kelamin_kehilangan_tanggal_lahir_tidak_menghapusnya()
    {
        $guru = Guru::create([
            'nama' => 'Ustadz Test',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl Test',
            'tanggal_lahir' => '1990-01-01',
        ]);

        $response = $this->actingAs($this->createAdminUser())->put(route('guru.update', $guru->id), [
            'nama' => 'Ustadz Test',
            'jenis_kelamin' => 'P',
            'alamat' => $guru->alamat ?? 'Alamat',
            // tanggal_lahir intentionally omitted
        ]);

        $response->assertRedirect(route('guru.show', $guru->id));

        $this->assertDatabaseHas('gurus', [
            'id' => $guru->id,
            'jenis_kelamin' => 'P',
            'tanggal_lahir' => '1990-01-01 00:00:00',
        ]);
    }

    private function createAdminUser()
    {
        return \App\Models\User::factory()->create(['role' => 'admin']);
    }
}
