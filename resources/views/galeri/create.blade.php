<x-layouts.app :title="'Tambah Foto'">
    <section class="panel">
        <h1>Tambah Foto</h1>
        <p>Upload foto baru ke album yang sudah ada atau buat album otomatis.</p>

        {{-- Form upload foto utama. --}}
        <form method="POST" action="{{ route('galeri.store') }}" enctype="multipart/form-data" class="form-grid">
            @csrf
            <label>
                Judul Foto
                <input type="text" name="judul_foto" value="{{ old('judul_foto') }}" required>
            </label>

            <label>
                Deskripsi Foto
                <textarea name="deskripsi_foto" rows="3">{{ old('deskripsi_foto') }}</textarea>
            </label>

            <label>
                Pilih Album
                {{-- Kalau tidak pilih album, sistem akan buat album otomatis. --}}
                <select name="album_id">
                    <option value="">-- Buat otomatis jika kosong --</option>
                    @foreach ($albums as $album)
                        <option value="{{ $album->id }}" @selected(old('album_id') == $album->id)>
                            {{ $album->nama_album }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>
                Nama Album Baru (opsional)
                <input type="text" name="album_baru" value="{{ old('album_baru') }}" placeholder="Contoh: Liburan 2026">
            </label>

            <label>
                File Foto
                <input type="file" name="file_foto" accept="image/*" required>
            </label>

            <div class="actions">
                {{-- Tombol kembali + submit form. --}}
                <a href="{{ route('galeri.index') }}" class="btn btn-ghost">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Foto</button>
            </div>
        </form>
    </section>
</x-layouts.app>
