<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
        $program = Program::create($request->validate($this->rules(), $this->messages()));

        return response()->json(['data' => $this->programData($program)], 201);
    }

    public function show(Program $program): JsonResponse
    {
        return response()->json(['data' => $this->programData($program)]);
    }

    public function update(Request $request, Program $program): JsonResponse
    {
        $program->update($request->validate($this->rules(), $this->messages()));

        return response()->json(['data' => $this->programData($program->refresh())]);
    }

    public function destroy(Program $program): JsonResponse
    {
        $program->delete();

        return response()->json(['message' => 'Program berhasil dihapus.']);
    }

    private function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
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
        ];
    }
}