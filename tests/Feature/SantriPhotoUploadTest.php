<?php

namespace Tests\Feature;

use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SantriPhotoUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_santri_photo_is_saved_and_file_stored()
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($user)->post(route('santri.store'), [
            'nama' => 'Ustadzah Test',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl Test',
            'tanggal_lahir' => '2000-01-01',
            'foto' => UploadedFile::fake()->create('foto.jpg', 100, 'image/jpeg'),
        ]);

        $response->assertRedirect(route('santri.index'));

        $santri = Santri::first();
        $this->assertNotNull($santri->foto);
        Storage::disk('public')->assertExists($santri->foto);
    }
}
