<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Foto;
use App\Models\LikeFoto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FotoController extends Controller
{
    public function index(): JsonResponse
    {
        $fotos = Foto::query()
            ->with(['user:id,username,nama_lengkap', 'album:id,nama_album'])
            ->withCount(['komentarFotos', 'likeFotos'])
            ->latest()
            ->get();

        return response()->json($fotos);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'judul_foto' => ['required', 'string', 'max:255'],
            'deskripsi_foto' => ['nullable', 'string'],
            'tanggal_unggah' => ['nullable', 'date'],
            'album_id' => [
                'required',
                'integer',
                Rule::exists('albums', 'id')->where(fn ($query) => $query->where('user_id', $request->user()->id)),
            ],
            'file_foto' => ['required', 'image', 'max:4096'],
        ]);

        $path = $request->file('file_foto')->store('galeri', 'public');

        $foto = Foto::create([
            'judul_foto' => $validated['judul_foto'],
            'deskripsi_foto' => $validated['deskripsi_foto'] ?? null,
            'tanggal_unggah' => $validated['tanggal_unggah'] ?? now()->toDateString(),
            'lokasi_file' => $path,
            'album_id' => $validated['album_id'],
            'user_id' => $request->user()->id,
        ]);

        return response()->json([
            'message' => 'Foto berhasil ditambahkan.',
            'data' => $foto->load(['album:id,nama_album', 'user:id,username,nama_lengkap']),
        ], 201);
    }

    public function show(Foto $foto): JsonResponse
    {
        $foto->load([
            'album:id,nama_album',
            'user:id,username,nama_lengkap',
            'komentarFotos.user:id,username,nama_lengkap',
        ])->loadCount(['komentarFotos', 'likeFotos']);

        return response()->json($foto);
    }

    public function komentar(Request $request, Foto $foto): JsonResponse
    {
        $validated = $request->validate([
            'isi_komentar' => ['required', 'string'],
            'tanggal_komentar' => ['nullable', 'date'],
        ]);

        $komentar = $foto->komentarFotos()->create([
            'user_id' => $request->user()->id,
            'isi_komentar' => $validated['isi_komentar'],
            'tanggal_komentar' => $validated['tanggal_komentar'] ?? now()->toDateString(),
        ])->load('user:id,username,nama_lengkap');

        return response()->json([
            'message' => 'Komentar berhasil ditambahkan.',
            'data' => $komentar,
        ], 201);
    }

    public function toggleLike(Request $request, Foto $foto): JsonResponse
    {
        $like = LikeFoto::query()
            ->where('foto_id', $foto->id)
            ->where('user_id', $request->user()->id)
            ->first();

        if ($like) {
            $like->delete();

            return response()->json([
                'message' => 'Like dihapus.',
                'liked' => false,
            ]);
        }

        LikeFoto::create([
            'foto_id' => $foto->id,
            'user_id' => $request->user()->id,
            'tanggal_like' => now()->toDateString(),
        ]);

        return response()->json([
            'message' => 'Foto disukai.',
            'liked' => true,
        ], 201);
    }
}
