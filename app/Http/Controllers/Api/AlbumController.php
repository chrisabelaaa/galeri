<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $albums = $request->user()
            ->albums()
            ->withCount('fotos')
            ->latest()
            ->get();

        return response()->json($albums);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_album' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'tanggal_dibuat' => ['nullable', 'date'],
        ]);

        $album = Album::create([
            'user_id' => $request->user()->id,
            'nama_album' => $validated['nama_album'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'tanggal_dibuat' => $validated['tanggal_dibuat'] ?? now()->toDateString(),
        ]);

        return response()->json([
            'message' => 'Album berhasil dibuat.',
            'data' => $album,
        ], 201);
    }

    public function show(Request $request, Album $album): JsonResponse
    {
        abort_if($album->user_id !== $request->user()->id, 403, 'Akses ditolak.');

        $album->load(['fotos' => function ($query) {
            $query->withCount(['komentarFotos', 'likeFotos'])->latest();
        }]);

        return response()->json($album);
    }
}
