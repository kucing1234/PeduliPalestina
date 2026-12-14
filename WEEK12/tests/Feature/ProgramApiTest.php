<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPOpenSourceSaver\JWTAuth\JWTGuard;
use Tests\TestCase;

class ProgramApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_programs_as_json(): void
    {
        $first = $this->createProgram();
        $second = $this->createProgram(['nama' => 'Kesehatan']);

        $this->getJson('/api/programs', $this->authHeaders())
            ->assertOk()
            ->assertExactJson(['data' => [
                $this->programJson($first),
                $this->programJson($second),
            ]]);
    }

    public function test_store_creates_a_program_with_created_status(): void
    {
        $this->postJson('/api/programs', [
            'nama' => 'Lingkungan',
            'deskripsi' => 'Program di bidang lingkungan.',
        ], $this->authHeaders())
            ->assertCreated()
            ->assertExactJson(['data' => [
                'id' => 1,
                'nama' => 'Lingkungan',
                'deskripsi' => 'Program di bidang lingkungan.',
                'kategori' => 'Umum',
                'target' => 0,
                'terkumpul' => 0,
                'image' => null,
                'image_url' => null,
            ]]);

        $this->assertDatabaseHas('programs', ['nama' => 'Lingkungan']);
    }

    public function test_show_returns_a_program(): void
    {
        $program = $this->createProgram();

        $this->getJson('/api/programs/'.$program->id, $this->authHeaders())
            ->assertOk()
            ->assertExactJson(['data' => $this->programJson($program)]);
    }

    public function test_show_returns_not_found_for_a_missing_program(): void
    {
        $this->getJson('/api/programs/999', $this->authHeaders())->assertNotFound();
    }

    public function test_update_returns_the_updated_program(): void
    {
        $program = $this->createProgram();

        $this->putJson('/api/programs/'.$program->id, [
            'nama' => 'Pendidikan',
            'deskripsi' => 'Program pendidikan terbaru.',
        ], $this->authHeaders())
            ->assertOk()
            ->assertJsonPath('data.nama', 'Pendidikan')
            ->assertJsonPath('data.deskripsi', 'Program pendidikan terbaru.')
            ->assertJsonPath('data.image', null);
    }

    public function test_destroy_deletes_a_program(): void
    {
        $program = $this->createProgram();

        $this->deleteJson('/api/programs/'.$program->id, $this->authHeaders())
            ->assertOk()
            ->assertExactJson(['message' => 'Program berhasil dihapus.']);

        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
    }

    public function test_invalid_data_returns_validation_errors(): void
    {
        $this->postJson('/api/programs', ['nama' => '', 'deskripsi' => ''], $this->authHeaders())
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nama', 'deskripsi'])
            ->assertJsonPath('errors.nama.0', 'Nama wajib diisi.')
            ->assertJsonPath('errors.deskripsi.0', 'Deskripsi wajib diisi.');
    }

    public function test_name_cannot_exceed_one_hundred_characters(): void
    {
        $this->postJson('/api/programs', [
            'nama' => str_repeat('a', 101),
            'deskripsi' => 'Program bantuan.',
        ], $this->authHeaders())
            ->assertUnprocessable()
            ->assertJsonPath('errors.nama.0', 'Nama maksimal 100 karakter.');
    }

    private function createProgram(array $attributes = []): Program
    {
        return Program::create(array_merge([
            'nama' => 'Pendidikan',
            'deskripsi' => 'Program bantuan.',
            'kategori' => 'Umum',
            'target' => 1000,
            'terkumpul' => 100,
        ], $attributes));
    }

    private function programJson(Program $program): array
    {
        return [
            'id' => $program->id,
            'nama' => $program->nama,
            'deskripsi' => $program->deskripsi,
            'kategori' => $program->kategori,
            'target' => $program->target,
            'terkumpul' => $program->terkumpul,
            'image' => $program->image,
            'image_url' => $program->image ? Storage::disk('public')->url($program->image) : null,
        ];
    }

    private function authHeaders(): array
    {
        /** @var JWTGuard $guard */
        $guard = auth('api');
        $token = $guard->login(User::factory()->create());

        return ['Authorization' => 'Bearer '.$token];
    }
}