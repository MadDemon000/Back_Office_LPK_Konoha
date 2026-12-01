<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Karyawan - LPK Konoha</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="shortcut icon" href="{{ asset('assets/img/logo2.png') }}" type="image/x-icon">
</head>

<body>

    <div class="login-reference">

        {{-- PANEL KIRI: FOTO --}}
        <section class="login-reference-image">

            <img src="{{ asset('assets/img/form.jpeg') }}" alt="Suasana pembelajaran LPK Konoha"
                class="login-classroom-image">

            <div class="login-image-overlay"></div>

            <div class="login-image-content">
                <div class="login-image-brand">
                    <span class="login-brand-mark"><img src="{{ asset('assets/img/logo2.png') }}"
                            alt="Logo Kiri"></span>
                    <div>
                        <h2>LPK KONOHA</h2>
                        <p>Japanese Language Center</p>
                    </div>
                </div>

                <div class="login-image-caption">
                    <span>JAPANESE LANGUAGE CENTER</span>
                    <h1>Wujudkan Masa Depan dan Raih Kesempatan Berkarir di Jepang.</h1>
                    <p>
                        Disiplin, Terampil, Mandiri, dan Berdaya Saing Global.
                        Bersama LPK Konoha, bangun masa depan yang lebih baik.
                    </p>
                </div>
            </div>
        </section>

        {{-- PANEL KANAN: FORM LOGIN --}}
        <section class="login-reference-form">

            <div class="login-form-main">

                {{-- LOGO --}}
                <div class="login-logo">
                    <img src="{{ asset('assets/img/logo2.png') }}" alt="Logo LPK Konoha">
                </div>

                {{-- JUDUL --}}
                <div class="login-heading">
                    <h1>Login Karyawan</h1>
                    <p>Selamat datang di sistem internal LPK.</p>
                </div>

                {{-- ERROR --}}
                @if ($errors->any())
                    <div class="login-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- FORM --}}
                <form action="{{ route('login.authenticate') }}" method="POST">
                    @csrf

                    {{-- ID / EMAIL --}}
                    <div class="login-field">
                        <div class="login-input-wrapper">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>

                            <input type="text" name="login" id="login" placeholder="ID Karyawan / Email"
                                value="{{ old('login') }}" autocomplete="username" required>
                        </div>
                    </div>

                    {{-- PASSWORD --}}
                    <div class="login-field">
                        <div class="login-input-wrapper">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="4" y="10" width="16" height="11" rx="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 1 1 8 0v3" />
                            </svg>

                            <input type="password" name="password" id="password" placeholder="Kata Sandi"
                                autocomplete="current-password" required>

                            <button type="button" id="toggle-password" class="login-eye" onclick="togglePassword()"
                                aria-label="Tampilkan password">
                                <svg id="eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>

                                <svg id="eye-closed" class="hidden" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10 10 0 0 1 12 5c6.5 0 10 7 10 7a16 16 0 0 1-3.2 3.9M6.2 6.2C3.7 7.8 2 12 2 12s3.5 7 10 7c1.2 0 2.3-.3 3.3-.7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- INGAT SAYA --}}
                    <div class="login-options">
                        <label>
                            <input type="checkbox" name="remember" value="1">
                            <span>Ingat Saya</span>
                        </label>
                    </div>

                    <div class="mb-5 flex justify-end">
                        <a href="#" class="text-sm font-semibold text-[#344B9B] transition hover:text-[#C82036]">
                            Lupa Kata Sandi?
                        </a>
                    </div>

                    {{-- BUTTON --}}
                    <button type="submit" class="login-submit">
                        MASUK
                    </button>
                </form>

            </div>

            {{-- FOOTER --}}
            <footer class="login-reference-footer">
                <p>
                    © {{ date('Y') }} LPK Konoha. All rights reserved.
                </p>
                <span>Japanese Language Center</span>
            </footer>

        </section>

    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');
            const button = document.getElementById('toggle-password');

            const isHidden = password.type === 'password';

            password.type = isHidden ? 'text' : 'password';

            eyeOpen.classList.toggle('hidden', isHidden);
            eyeClosed.classList.toggle('hidden', !isHidden);

            button.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan password' : 'Tampilkan password'
            );
        }
    </script>

</body>

</html>
