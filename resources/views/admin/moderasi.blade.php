<x-layouts.app :title="'Moderasi Admin'">
    {{-- Header ringkas biar admin tahu tugas utamanya di halaman ini. --}}
    <section class="hero">
        <div>
            <h1>Moderasi Admin</h1>
            <p>Admin hanya bertugas menghapus komentar dan foto dari user lain.</p>
        </div>
    </section>

    {{-- Blok moderasi foto user lain. --}}
    <section class="panel admin-panel">
        <h3>Foto User Lain</h3>
        <div class="admin-grid">
            @forelse ($fotos as $foto)
                <article class="admin-card">
                    {{-- Tombol ini khusus aksi hapus foto user lain. --}}
                    <img src="{{ asset('storage/' . $foto->lokasi_file) }}" alt="{{ $foto->judul_foto }}">
                    <div>
                        <strong>{{ $foto->judul_foto }}</strong>
                        <p>Pemilik: {{ $foto->user->username ?? '-' }}</p>
                        <p>Album: {{ $foto->album->nama_album ?? '-' }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.foto.hapus', $foto) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus Foto</button>
                    </form>
                </article>
            @empty
                <p>Tidak ada foto user lain untuk dimoderasi.</p>
            @endforelse
        </div>

        @if ($fotos->hasPages())
            {{-- Pager khusus daftar foto biar data panjang tetap enak dilihat. --}}
            <section class="pager">
                @if ($fotos->onFirstPage())
                    <span class="btn btn-disabled">Sebelumnya</span>
                @else
                    <a class="btn btn-ghost" href="{{ $fotos->previousPageUrl() }}">Sebelumnya</a>
                @endif

                <span>Halaman Foto {{ $fotos->currentPage() }} / {{ $fotos->lastPage() }}</span>

                @if ($fotos->hasMorePages())
                    <a class="btn btn-ghost" href="{{ $fotos->nextPageUrl() }}">Berikutnya</a>
                @else
                    <span class="btn btn-disabled">Berikutnya</span>
                @endif
            </section>
        @endif
    </section>

    {{-- Blok moderasi komentar user lain. --}}
    <section class="panel admin-panel">
        <h3>Komentar User Lain</h3>
        <div class="admin-list">
            @forelse ($komentar as $item)
                <article class="admin-row">
                    {{-- Menampilkan isi komentar + asal fotonya supaya admin bisa menilai konteks. --}}
                    <div>
                        <strong>{{ $item->user->username ?? '-' }}</strong>
                        <p>{{ $item->isi_komentar }}</p>
                        <small>Di foto: {{ $item->foto->judul_foto ?? '-' }}</small>
                    </div>
                    <form method="POST" action="{{ route('admin.komentar.hapus', $item) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus Komentar</button>
                    </form>
                </article>
            @empty
                <p>Tidak ada komentar user lain untuk dimoderasi.</p>
            @endforelse
        </div>

        @if ($komentar->hasPages())
            {{-- Pager khusus daftar komentar. --}}
            <section class="pager">
                @if ($komentar->onFirstPage())
                    <span class="btn btn-disabled">Sebelumnya</span>
                @else
                    <a class="btn btn-ghost" href="{{ $komentar->previousPageUrl() }}">Sebelumnya</a>
                @endif

                <span>Halaman Komentar {{ $komentar->currentPage() }} / {{ $komentar->lastPage() }}</span>

                @if ($komentar->hasMorePages())
                    <a class="btn btn-ghost" href="{{ $komentar->nextPageUrl() }}">Berikutnya</a>
                @else
                    <span class="btn btn-disabled">Berikutnya</span>
                @endif
            </section>
        @endif
    </section>
</x-layouts.app>
