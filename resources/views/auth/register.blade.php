<x-layouts.app :title="'Register'">
    <section class="panel auth-panel">
        <h1>Daftar Akun Baru</h1>
        <p>Buat akun untuk mulai upload foto ke galeri.</p>

        {{-- Form daftar akun baru. --}}
        <form method="POST" action="{{ route('register.store') }}" class="form-grid">
            @csrf
            <label>
                Username
                <input type="text" name="username" value="{{ old('username') }}" required>
            </label>

            <label>
                Nama Lengkap
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required>
            </label>

            <label>
                Email
                <input type="email" name="email" value="{{ old('email') }}" required>
            </label>

            <label>
                Alamat
                <textarea name="alamat" rows="2">{{ old('alamat') }}</textarea>
            </label>

            <label>
                Password
                <input type="password" name="password" required>
            </label>

            <label>
                Konfirmasi Password
                <input type="password" name="password_confirmation" required>
            </label>

            <button type="submit" class="btn btn-primary">Register</button>
        </form>

        {{-- Arahkan user lama ke halaman login. --}}
        <p class="auth-link">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
    </section>
</x-layouts.app>
