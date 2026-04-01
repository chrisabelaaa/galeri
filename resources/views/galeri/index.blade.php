<x-layouts.app :title="'Galeri Foto'">
    {{-- Header ringkas halaman galeri + tombol cepat upload. --}}
    <section class="hero">
        <div>
            <h1>Galeri Foto</h1>
            <p>Koleksi foto terbaru dari pengguna aplikasi.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('galeri.create') }}">Tambah Foto</a>
    </section>

    {{-- Ringkasan kecil biar user tahu total data yang tampil. --}}
    <section class="panel meta-panel">
        <span>Album Saya: <strong>{{ $albumsSaya->count() }}</strong></span>
        <span>Total Foto Tampil: <strong>{{ $fotos->total() }}</strong></span>
    </section>

    {{-- Grid kartu foto utama. --}}
    <section class="photo-grid">
        @forelse ($fotos as $foto)
            <article class="photo-card">
                {{-- Tampilkan foto dari storage public. --}}
                <img src="{{ asset('storage/' . $foto->lokasi_file) }}" alt="{{ $foto->judul_foto }}">
                <div class="photo-content">
                    <h3>{{ $foto->judul_foto }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit($foto->deskripsi_foto, 80) }}</p>
                    <div class="photo-meta">
                        <span>{{ $foto->album->nama_album ?? '-' }}</span>
                        <span>{{ $foto->user->username ?? '-' }}</span>
                    </div>
                    <div class="photo-meta subtle">
                        <span>{{ $foto->komentar_fotos_count }} komentar</span>
                        <span>{{ $foto->like_fotos_count }} like</span>
                    </div>

                    {{-- Tombol like/unlike sesuai status like user sekarang. --}}
                    <div class="photo-actions">
                        <form method="POST" action="{{ route('galeri.like', $foto) }}">
                            @csrf
                            <button type="submit" class="btn btn-like {{ $foto->liked_by_me ? 'is-liked' : '' }}">
                                {{ $foto->liked_by_me ? 'Batal Like' : 'Like' }}
                            </button>
                        </form>
                    </div>

                    {{-- Tampilkan 3 komentar terbaru biar kartu tetap ringkas. --}}
                    <div class="comment-list">
                        @forelse ($foto->komentarFotos->sortByDesc('created_at')->take(3) as $komentar)
                            <div class="comment-item">
                                <p>
                                    <strong>{{ $komentar->user->username ?? 'user' }}:</strong>
                                    {{ $komentar->isi_komentar }}
                                </p>
                                @if ($komentar->user_id === auth()->id())
                                    <form method="POST" action="{{ route('galeri.komentar.hapus', $komentar) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-comment-delete">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        @empty
                            <p>Belum ada komentar.</p>
                        @endforelse
                    </div>

                    {{-- Form kirim komentar langsung di kartu foto. --}}
                    <form method="POST" action="{{ route('galeri.komentar', $foto) }}" class="comment-form">
                        @csrf
                        <input type="text" name="isi_komentar" value="{{ old('isi_komentar') }}" placeholder="Tulis komentar..." maxlength="500" required>
                        <button type="submit" class="btn btn-ghost">Kirim</button>
                    </form>
                </div>
            </article>
        @empty
            {{-- Pesan ini muncul kalau belum ada foto sama sekali. --}}
            <p class="empty">Belum ada foto. Yuk upload foto pertama.</p>
        @endforelse
    </section>

    @if ($fotos->hasPages())
        {{-- Pager sederhana untuk pindah halaman galeri. --}}
        <section class="pager">
            @if ($fotos->onFirstPage())
                <span class="btn btn-disabled">Sebelumnya</span>
            @else
                <a class="btn btn-ghost" href="{{ $fotos->previousPageUrl() }}">Sebelumnya</a>
            @endif

            <span>Halaman {{ $fotos->currentPage() }} / {{ $fotos->lastPage() }}</span>

            @if ($fotos->hasMorePages())
                <a class="btn btn-ghost" href="{{ $fotos->nextPageUrl() }}">Berikutnya</a>
            @else
                <span class="btn btn-disabled">Berikutnya</span>
            @endif
        </section>
    @endif
</x-layouts.app>
