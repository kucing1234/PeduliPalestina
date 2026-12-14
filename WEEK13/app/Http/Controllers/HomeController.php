<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $fallbackImages = [
            'Kesehatan' => 'medis.svg',
            'Pangan' => 'pangan.svg',
            'Air & Sanitasi' => 'air.svg',
        ];

        $programs = Program::query()->orderBy('id')->get()->map(function (Program $program) use ($fallbackImages): Program {
            $program->setAttribute(
                'cover_url',
                $program->image
                    ? Storage::disk('public')->url($program->image)
                    : asset('images/'.($fallbackImages[$program->kategori] ?? 'hero.svg')),
            );

            return $program;
        });

        return view('home', [
            'programs' => $programs,
            'totalProgram' => $programs->count(),
            'totalTarget' => $programs->sum('target'),
            'totalTerkumpul' => $programs->sum('terkumpul'),
        ]);
    }
}
