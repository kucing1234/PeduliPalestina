<?php

namespace Tests\Feature;

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_programs_from_the_database(): void
    {
        Program::create([
            'nama' => 'Bantuan Pendidikan',
            'deskripsi' => 'Program pendidikan.',
            'kategori' => 'Pendidikan',
            'target' => 100000,
            'terkumpul' => 25000,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Ulurkan Tangan untuk Kemanusiaan di Palestina')
            ->assertSee('Bantuan Pendidikan')
            ->assertSee('Kelola Program')
            ->assertSee('API Demo');
    }

    public function test_web_and_api_program_routes_have_distinct_names(): void
    {
        $this->assertSame('/programs', route('programs.index', [], false));
        $this->assertSame('/api/programs', route('api.programs.index', [], false));
    }
}
