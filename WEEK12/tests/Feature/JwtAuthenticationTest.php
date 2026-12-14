<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPOpenSourceSaver\JWTAuth\JWTGuard;
use Tests\TestCase;

class JwtAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_returns_a_bearer_token_for_valid_credentials(): void
    {
        $user = User::factory()->create([
            'name' => 'API User',
            'email' => 'user@example.com',
            'password' => 'correct-password',
        ]);

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'correct-password',
        ])
            ->assertOk()
            ->assertJsonStructure([
                'access_token',
                'token_type',
                'user' => ['id', 'name', 'email'],
            ])
            ->assertJsonPath('token_type', 'bearer')
            ->assertJsonPath('user.email', 'user@example.com')
            ->assertJsonMissingPath('user.password');
    }

    public function test_login_rejects_an_incorrect_password(): void
    {
        User::factory()->create(['email' => 'user@example.com']);

        $this->postJson('/api/login', [
            'email' => 'user@example.com',
            'password' => 'incorrect-password',
        ])
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Email atau password tidak valid.']);
    }

    public function test_login_rejects_an_unknown_email(): void
    {
        $this->postJson('/api/login', [
            'email' => 'missing@example.com',
            'password' => 'any-password',
        ])
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Email atau password tidak valid.']);
    }

    public function test_program_api_rejects_requests_without_a_token(): void
    {
        $program = $this->createProgram();
        $body = ['nama' => 'Pendidikan', 'deskripsi' => 'Program terbaru.'];

        $this->get('/api/programs')
            ->assertUnauthorized()
            ->assertJson(['message' => 'Unauthenticated.']);
        $this->getJson('/api/programs')->assertUnauthorized();
        $this->postJson('/api/programs', $body)->assertUnauthorized();
        $this->getJson('/api/programs/'.$program->id)->assertUnauthorized();
        $this->putJson('/api/programs/'.$program->id, $body)->assertUnauthorized();
        $this->deleteJson('/api/programs/'.$program->id)->assertUnauthorized();
    }

    public function test_web_and_api_program_routes_have_distinct_names(): void
    {
        $this->assertSame('/programs', route('programs.index', [], false));
        $this->assertSame('/api/programs', route('api.programs.index', [], false));
    }

    public function test_program_api_rejects_an_invalid_token(): void
    {
        $this->withToken('invalidtoken')
            ->getJson('/api/programs')
            ->assertUnauthorized();
    }

    public function test_me_returns_the_authenticated_user(): void
    {
        $user = User::factory()->create([
            'name' => 'API User',
            'email' => 'user@example.com',
        ]);
        /** @var JWTGuard $guard */
        $guard = auth('api');
        $token = $guard->login($user);

        $this->withToken($token)
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertExactJson(['data' => [
                'id' => $user->id,
                'name' => 'API User',
                'email' => 'user@example.com',
            ]]);
    }

    private function createProgram(): Program
    {
        return Program::create([
            'nama' => 'Pendidikan',
            'deskripsi' => 'Program bantuan.',
            'kategori' => 'Umum',
            'target' => 1000,
            'terkumpul' => 100,
        ]);
    }
}