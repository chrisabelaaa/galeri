<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Foto;
use App\Models\KomentarFoto;
use App\Models\LikeFoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GaleriController extends Controller
{
    public function index(Request $request): View
    {
        // Siapkan data foto lengkap dengan info user, album, komentar, dan status like user saat ini.
        $fotos = Foto::query()
            ->with([
                'user:id,username,nama_lengkap',
                'album:id,nama_album',
                'komentarFotos.user:id,username,nama_lengkap',
            ])
            ->withCount(['komentarFotos', 'likeFotos'])
            ->withExists([
                'likeFotos as liked_by_me' => fn ($query) => $query->where('user_id', $request->user()->id),
            ])
            ->latest()
            ->paginate(12);

        // Kirim data ke halaman galeri.
        return view('galeri.index', [
            'fotos' => $fotos,
            'albumsSaya' => $request->user()->albums()->latest()->get(),
        ]);
    }

    public function create(Request $request): View
    {
        // Tampilkan form upload plus daftar album milik user.
        return view('galeri.create', [
            'albums' => $request->user()->albums()->latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Validasi input upload agar aman dan rapi.
        $validated = $request->validate([
            'judul_foto' => ['required', 'string', 'max:255'],
            'deskripsi_foto' => ['nullable', 'string'],
            'album_id' => [
                'nullable',
                'integer',
                Rule::exists('albums', 'id')->where(fn ($query) => $query->where('user_id', $request->user()->id)),
            ],
            'album_baru' => ['nullable', 'string', 'max:255'],
            'file_foto' => ['required', 'image', 'max:4096'],
        ]);

        $albumId = $validated['album_id'] ?? null;

        // Kalau user belum pilih album, kita buatkan otomatis.
        if (! $albumId) {
            $namaAlbum = $validated['album_baru'] ?? 'Album Saya';
            $album = Album::create([
                'user_id' => $request->user()->id,
                'nama_album' => $namaAlbum,
                'deskripsi' => 'Album otomatis dari upload foto.',
                'tanggal_dibuat' => now()->toDateString(),
            ]);

            $albumId = $album->id;
        }

        // Simpan file fisik ke storage/public/galeri.
        $path = $request->file('file_foto')->store('galeri', 'public');

        // Simpan metadata foto ke database.
        Foto::create([
            'judul_foto' => $validated['judul_foto'],
            'deskripsi_foto' => $validated['deskripsi_foto'] ?? null,
            'tanggal_unggah' => now()->toDateString(),
            'lokasi_file' => $path,
            'album_id' => $albumId,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('galeri.index')->with('status', 'Foto berhasil ditambahkan.');
    }

    public function komentar(Request $request, Foto $foto): RedirectResponse
    {
        // Batasi panjang komentar supaya tetap ringan dibaca.
        $validated = $request->validate([
            'isi_komentar' => ['required', 'string', 'max:500'],
        ]);

        // Cari komentar terakhir user ini di foto yang sama.
        $lastKomentar = $foto->komentarFotos()
            ->where('user_id', $request->user()->id)
            ->latest('created_at')
            ->first();

        // Cooldown 30 detik biar tidak spam komentar.
        $cooldownDetik = 30;

        if ($lastKomentar && $lastKomentar->created_at->gt(now()->subSeconds($cooldownDetik))) {
            $sisaDetik = now()->diffInSeconds($lastKomentar->created_at->addSeconds($cooldownDetik));

            return back()
                ->withInput()
                ->withErrors([
                    'isi_komentar' => "Terlalu cepat komentar. Coba lagi dalam {$sisaDetik} detik.",
                ]);
        }

            // Simpan komentar jika lolos cooldown.
        $foto->komentarFotos()->create([
            'user_id' => $request->user()->id,
            'isi_komentar' => $validated['isi_komentar'],
            'tanggal_komentar' => now()->toDateString(),
        ]);

        return back()->with('status', 'Komentar berhasil ditambahkan.');
    }

    public function hapusKomentar(Request $request, KomentarFoto $komentarFoto): RedirectResponse
    {
        // User biasa hanya boleh hapus komentar miliknya sendiri.
        if ($komentarFoto->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak punya akses menghapus komentar ini.');
        }

        // Hapus komentar target.
        $komentarFoto->delete();

        return back()->with('status', 'Komentar berhasil dihapus.');
    }

    public function toggleLike(Request $request, Foto $foto): RedirectResponse
    {
        // Cek dulu apakah user sudah like foto ini.
        $like = LikeFoto::query()
            ->where('foto_id', $foto->id)
            ->where('user_id', $request->user()->id)
            ->first();

        // Kalau sudah like, aksi berikutnya adalah unlike.
        if ($like) {
            $like->delete();

            return back()->with('status', 'Like dihapus.');
        }

        // Kalau belum like, buat like baru.
        LikeFoto::create([
            'foto_id' => $foto->id,
            'user_id' => $request->user()->id,
            'tanggal_like' => now()->toDateString(),
        ]);

        return back()->with('status', 'Foto disukai.');
    }
}
