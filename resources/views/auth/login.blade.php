<x-layouts.app :title="'Login'">
    <section class="panel auth-panel">
        <h1>Masuk ke Galeri</h1>
        <p>Gunakan username atau email untuk lanjut.</p>

        {{-- Form login user. --}}
        <form method="POST" action="{{ route('login.attempt') }}" class="form-grid">
            @csrf
            <label>
                Username atau Email
                <input type="text" name="login" value="{{ old('login') }}" required autofocus>
            </label>

            <label>
                Password
                <input type="password" name="password" required>
            </label>

            <button type="submit" class="btn btn-primary">Login</button>
        </form>

        {{-- Arahkan user yang belum punya akun ke halaman register. --}}
        <p class="auth-link">Belum punya akun? <a href="{{ route('register') }}">Register</a></p>
    </section>
</x-layouts.app>
