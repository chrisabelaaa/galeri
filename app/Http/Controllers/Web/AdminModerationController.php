<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Foto;
use App\Models\KomentarFoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminModerationController extends Controller
{
    public function index(Request $request): View
    {
        // Ambil foto milik user lain, bukan milik admin yang sedang login.
        $fotos = Foto::query()
            ->with(['user:id,username,nama_lengkap', 'album:id,nama_album'])
            ->where('user_id', '!=', $request->user()->id)
            ->latest()
            ->paginate(10, ['*'], 'foto_page');

        // Ambil komentar milik user lain untuk dimoderasi.
        $komentar = KomentarFoto::query()
            ->with(['user:id,username,nama_lengkap', 'foto:id,judul_foto'])
            ->where('user_id', '!=', $request->user()->id)
            ->latest()
            ->paginate(10, ['*'], 'komentar_page');

        return view('admin.moderasi', [
            'fotos' => $fotos,
            'komentar' => $komentar,
        ]);
    }

    public function destroyFoto(Request $request, Foto $foto): RedirectResponse
    {
        // Aturan utama: admin tidak boleh menghapus konten miliknya sendiri.
        if ($foto->user_id === $request->user()->id) {
            return back()->withErrors([
                'admin' => 'Admin hanya boleh menghapus foto user lain.',
            ]);
        }

        // Hapus foto target jika lolos validasi aturan di atas.
        $foto->delete();

        return back()->with('status', 'Foto user berhasil dihapus oleh admin.');
    }

    public function destroyKomentar(Request $request, KomentarFoto $komentarFoto): RedirectResponse
    {
        // Sama seperti foto, komentar milik admin sendiri tidak boleh dihapus dari panel ini.
        if ($komentarFoto->user_id === $request->user()->id) {
            return back()->withErrors([
                'admin' => 'Admin hanya boleh menghapus komentar user lain.',
            ]);
        }

        // Hapus komentar milik user lain.
        $komentarFoto->delete();

        return back()->with('status', 'Komentar user berhasil dihapus oleh admin.');
    }
}
