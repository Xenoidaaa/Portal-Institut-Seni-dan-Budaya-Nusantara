<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Halaman masuk panel admin Portal Institut Seni dan Budaya Nusantara.">
    <meta name="theme-color" content="#141414">
    <meta name="robots" content="noindex, nofollow">
    <title>Login Admin &mdash; {{ $siteSettings['institution_name'] ?? 'Institut Seni dan Budaya Nusantara' }} (ISBN)</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-body" x-data="{ showPassword: false }">
    <a class="skip-link" href="#konten">Lewati ke konten utama</a>

    <main id="konten" class="auth-page">
        <div class="auth-card">
            <a class="brand" href="{{ route('home') }}" aria-label="{{ $siteSettings['institution_name'] ?? 'Institut Seni dan Budaya Nusantara' }}">
                <svg width="32" height="32" viewBox="0 0 32 32" fill="none" aria-hidden="true" class="brand-emblem">
                    <rect x="1.5" y="1.5" width="29" height="29" rx="2" stroke="#c8a97e" stroke-width="1.2"></rect>
                    <path d="M16 6L24 16L16 26L8 16L16 6Z" stroke="#10b981" stroke-width="1.4"></path>
                    <circle cx="16" cy="16" r="2.5" fill="#c8a97e"></circle>
                </svg>
                <span class="brand-text">
                    <strong>{{ $siteSettings['institution_short_name'] ?? 'ISBN' }}</strong>
                    <small>Seni &amp; Budaya Nusantara</small>
                </span>
            </a>

            <h1>Masuk Panel Admin</h1>
            <p class="body-md">Gunakan akun kurator yang telah terdaftar untuk mengelola konten Portal ISBN.</p>

            @if (session('success'))
                <div class="alert alert-info mt-16" role="status">
                    <x-icon name="check" class="icon icon-16" />
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error mt-16" role="alert">
                    <x-icon name="close" class="icon icon-16" />
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form class="mt-24" method="POST" action="{{ route('admin.login.attempt') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Alamat Surel</label>
                    <input id="email"
                           class="input-field @error('email') admin-input-error @enderror"
                           name="email"
                           type="email"
                           value="{{ old('email') }}"
                           placeholder="nama@institusi.ac.id"
                           autocomplete="username"
                           inputmode="email"
                           maxlength="255"
                           required
                           autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Kata Sandi</label>
                    <div class="admin-password-wrap">
                        <input id="password"
                               class="input-field @error('password') admin-input-error @enderror"
                               name="password"
                               type="password"
                               x-bind:type="showPassword ? 'text' : 'password'"
                               placeholder="Masukkan kata sandi"
                               autocomplete="current-password"
                               required>
                        <button type="button"
                                class="btn btn-outline btn-sm admin-password-toggle"
                                @click="showPassword = !showPassword"
                                x-text="showPassword ? 'Sembunyikan' : 'Tampilkan'"
                                aria-controls="password"
                                aria-label="Tampilkan atau sembunyikan kata sandi">Tampilkan</button>
                    </div>
                </div>

                <div class="admin-checkbox-row mb-16">
                    <input id="remember" name="remember" type="checkbox" value="1" class="admin-checkbox" @checked(old('remember'))>
                    <label for="remember">Ingat saya di perangkat ini</label>
                </div>

                <button class="btn btn-primary btn-block" type="submit">Masuk ke Panel Admin</button>
            </form>

            <p class="form-hint mt-16" style="text-align: center;">
                <a class="btn-link" href="{{ route('home') }}">
                    <x-icon name="arrow-left" class="icon icon-16" />
                    <span>Kembali ke Portal Publik</span>
                </a>
            </p>
        </div>
    </main>
</body>
</html>
