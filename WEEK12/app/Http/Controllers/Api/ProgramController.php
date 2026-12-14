<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProgramController extends Controller
{
    public function index(): JsonResponse
    {
        $programs = Program::all()->map(
            fn (Program $program): array => $this->programData($program),
        );

        return response()->json(['data' => $programs]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data = array_merge([
            'kategori' => 'Umum',
            'target' => 0,
            'terkumpul' => 0,
        ], $data);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('programs', 'public');
        }

        $program = Program::create($data);

        return response()->json(['data' => $this->programData($program)], 201);
    }

    public function show(Program $program): JsonResponse
    {
        return response()->json(['data' => $this->programData($program)]);
    }

    public function update(Request $request, Program $program): JsonResponse
    {
        $data = $request->validate($this->rules(false), $this->messages());

        if ($request->hasFile('image')) {
            if ($program->image) {
                Storage::disk('public')->delete($program->image);
            }
            $data['image'] = $request->file('image')->store('programs', 'public');
        }

        $program->update($data);

        return response()->json(['data' => $this->programData($program->refresh())]);
    }

    public function destroy(Program $program): JsonResponse
    {
        if ($program->image) {
            Storage::disk('public')->delete($program->image);
        }

        $program->delete();

        return response()->json(['message' => 'Program berhasil dihapus.']);
    }

    private function rules(bool $creating = true): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'kategori' => ['sometimes', 'string', 'max:100'],
            'target' => ['sometimes', 'integer', 'min:0'],
            'terkumpul' => ['sometimes', 'integer', 'min:0'],
            'image' => [$creating ? 'sometimes' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'nama.required' => 'Nama wajib diisi.',
            'nama.string' => 'Nama harus berupa teks.',
            'nama.max' => 'Nama maksimal 100 karakter.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.',
        ];
    }

    private function programData(Program $program): array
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
}