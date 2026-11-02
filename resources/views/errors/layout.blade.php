{{--
    Layout halaman error.

    Sengaja tidak memakai @vite: halaman ini juga harus tampil saat build aset
    belum ada, aplikasi error, atau saat mode maintenance (php artisan down --render="errors::503").
    Karena itu semua gaya ditulis inline dan hanya bergantung pada file statis di /public.
--}}
@php
    $contactEmail = config('technorid.contact.email');
    $homeUrl = url('/');
@endphp
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <meta name="theme-color" content="#0a131f">

        <title>@yield('code') · @yield('label') | Technorid</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link rel="stylesheet" href="https://fonts.bunny.net/css?family=plus-jakarta-sans:700,800|instrument-sans:400,500,600&display=swap">

        <style>
            :root {
                --ink: #0a131f;
                --navy: #0f1d2e;
                --teal: #2e7c83;
                --teal-bright: #5cc8c0;
                --amber: #f2b84b;
                --text-soft: rgb(255 255 255 / 0.65);
                --text-faint: rgb(255 255 255 / 0.45);
                --border: rgb(255 255 255 / 0.1);
                --display: 'Plus Jakarta Sans', 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            }

            *, *::before, *::after { box-sizing: border-box; margin: 0; }

            html { -webkit-text-size-adjust: 100%; }

            body {
                position: relative;
                min-height: 100vh;
                min-height: 100dvh;
                display: flex;
                flex-direction: column;
                overflow-x: hidden;
                background: var(--ink);
                color: #fff;
                font-family: 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif;
                line-height: 1.5;
                -webkit-font-smoothing: antialiased;
            }

            body::before {
                content: '';
                position: fixed;
                inset: 0;
                background-image:
                    linear-gradient(rgb(255 255 255 / 0.045) 1px, transparent 1px),
                    linear-gradient(90deg, rgb(255 255 255 / 0.045) 1px, transparent 1px);
                background-size: 64px 64px;
                -webkit-mask-image: radial-gradient(ellipse 80% 70% at 70% 30%, #000, transparent);
                mask-image: radial-gradient(ellipse 80% 70% at 70% 30%, #000, transparent);
                pointer-events: none;
            }

            body::after {
                content: '';
                position: fixed;
                top: -220px;
                right: -200px;
                width: 760px;
                height: 620px;
                border-radius: 50%;
                background: rgb(46 124 131 / 0.32);
                filter: blur(140px);
                pointer-events: none;
            }

            a { color: inherit; text-decoration: none; }

            ::selection { background: var(--teal-bright); color: var(--ink); }

            .container {
                position: relative;
                z-index: 1;
                width: 100%;
                max-width: 1152px;
                margin: 0 auto;
                padding: 0 24px;
            }

            /* Header */
            .site-header { padding-top: 24px; }

            .brand {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                font-family: var(--display);
                font-weight: 800;
                font-size: 17px;
                letter-spacing: -0.02em;
            }

            .brand-mark {
                display: grid;
                place-items: center;
                width: 36px;
                height: 36px;
                border-radius: 50%;
                background: #fff;
                overflow: hidden;
            }

            .brand-mark img { width: 100%; height: 100%; object-fit: contain; }

            /* Konten utama */
            main {
                flex: 1;
                display: flex;
                align-items: center;
                padding: 64px 0;
            }

            .error {
                display: grid;
                gap: 48px;
                align-items: center;
            }

            .eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                font-size: 13px;
                font-weight: 600;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: var(--teal-bright);
            }

            .eyebrow::before {
                content: '';
                width: 24px;
                height: 2px;
                border-radius: 2px;
                background: currentColor;
            }

            h1 {
                margin-top: 18px;
                font-family: var(--display);
                font-weight: 800;
                font-size: clamp(2.1rem, 5vw, 3.4rem);
                line-height: 1.08;
                letter-spacing: -0.03em;
                text-wrap: balance;
            }

            .message {
                margin-top: 18px;
                max-width: 34rem;
                font-size: 1.125rem;
                color: var(--text-soft);
                text-wrap: pretty;
            }

            .actions {
                margin-top: 36px;
                display: flex;
                flex-wrap: wrap;
                gap: 12px;
            }

            .button {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                border-radius: 999px;
                padding: 14px 26px;
                font: inherit;
                font-weight: 600;
                cursor: pointer;
                transition: background-color 150ms ease, border-color 150ms ease, color 150ms ease;
            }

            .button svg { width: 16px; height: 16px; }

            .button-primary { border: 0; background: var(--teal-bright); color: var(--ink); }
            .button-primary:hover { background: #fff; }

            .button-secondary { border: 1px solid rgb(255 255 255 / 0.18); background: transparent; color: #fff; }
            .button-secondary:hover { border-color: rgb(255 255 255 / 0.35); background: rgb(255 255 255 / 0.05); }

            .button:focus-visible { outline: 2px solid var(--teal-bright); outline-offset: 3px; }

            /* Tautan bantuan */
            .links {
                margin-top: 44px;
                padding-top: 24px;
                border-top: 1px solid var(--border);
            }

            .links p { font-size: 14px; color: var(--text-faint); }

            .links ul {
                margin-top: 12px;
                padding: 0;
                list-style: none;
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
            }

            .links a {
                display: inline-block;
                border-radius: 999px;
                border: 1px solid var(--border);
                background: rgb(255 255 255 / 0.03);
                padding: 8px 16px;
                font-size: 14px;
                color: rgb(255 255 255 / 0.8);
                transition: border-color 150ms ease, color 150ms ease;
            }

            .links a:hover { border-color: rgb(92 200 192 / 0.5); color: #fff; }

            /* Angka kode error bergaya balok, mengikuti logo */
            .code {
                position: relative;
                justify-self: start;
                font-family: var(--display);
                font-weight: 800;
                font-size: clamp(7rem, 26vw, 17rem);
                line-height: 0.85;
                letter-spacing: -0.05em;
                user-select: none;
            }

            .code span { display: block; }

            .code .code-depth {
                position: absolute;
                inset: 0;
                transform: translate(0.06em, 0.06em);
                color: var(--teal);
                opacity: 0.55;
            }

            .code .code-face {
                position: relative;
                background: linear-gradient(160deg, #ffffff 15%, var(--teal-bright) 95%);
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
            }

            .code-note {
                margin-top: 28px;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                border-radius: 999px;
                border: 1px solid var(--border);
                background: rgb(255 255 255 / 0.04);
                padding: 6px 14px;
                font-size: 13px;
                color: var(--text-soft);
            }

            .code-note::before {
                content: '';
                width: 8px;
                height: 8px;
                border-radius: 50%;
                background: var(--amber);
            }

            /* Footer */
            .site-footer {
                padding: 24px 0 32px;
                font-size: 14px;
                color: var(--text-faint);
            }

            .site-footer .container {
                display: flex;
                flex-wrap: wrap;
                justify-content: space-between;
                gap: 8px 24px;
            }

            .site-footer a:hover { color: #fff; }

            @media (min-width: 900px) {
                .error { grid-template-columns: 1.1fr 0.9fr; gap: 64px; }
                .code { justify-self: end; }
                .code-wrap { text-align: right; }
            }

            @media (max-width: 899px) {
                .code-wrap { order: -1; }
            }
        </style>
    </head>
    <body>
        <header class="site-header">
            <div class="container">
                <a href="{{ $homeUrl }}" class="brand" aria-label="Technorid, ke beranda">
                    <span class="brand-mark"><img src="/img/logo-mark.png" alt="" width="128" height="128"></span>
                    Technorid
                </a>
            </div>
        </header>

        <main>
            <div class="container error">
                <div>
                    <p class="eyebrow">Error @yield('code') · @yield('label')</p>
                    <h1>@yield('title')</h1>
                    <p class="message">@yield('message')</p>

                    <div class="actions">
                        @hasSection('retry')
                            <button type="button" class="button button-primary" onclick="window.location.reload()">
                                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 10a6 6 0 1 1-1.8-4.3M16 3.5v3.7h-3.7" /></svg>
                                Muat ulang
                            </button>
                            <a href="{{ $homeUrl }}" class="button button-secondary">Ke beranda</a>
                        @else
                            <a href="{{ $homeUrl }}" class="button button-primary">
                                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 10H4M9 5l-5 5 5 5" /></svg>
                                Kembali ke beranda
                            </a>
                        @endif
                        <a href="mailto:{{ $contactEmail }}?subject={{ rawurlencode('Kendala di situs Technorid (error '.trim($__env->yieldContent('code')).')') }}" class="button button-secondary">Hubungi kami</a>
                    </div>

                    @hasSection('links')
                        <nav class="links" aria-label="Tautan bantuan">
                            <p>Mungkin Anda mencari:</p>
                            <ul>
                                @foreach (['#layanan' => 'Layanan', '#proses' => 'Proses kerja', '#kerja-sama' => 'Model kerja sama', '#faq' => 'FAQ', '#kontak' => 'Kontak'] as $anchor => $label)
                                    <li><a href="{{ $homeUrl.'/'.$anchor }}">{{ $label }}</a></li>
                                @endforeach
                            </ul>
                        </nav>
                    @endif
                </div>

                <div class="code-wrap" aria-hidden="true">
                    <div class="code">
                        <span class="code-depth">@yield('code')</span>
                        <span class="code-face">@yield('code')</span>
                    </div>
                    @hasSection('note')
                        <p class="code-note">@yield('note')</p>
                    @endif
                </div>
            </div>
        </main>

        <footer class="site-footer">
            <div class="container">
                <span>&copy; {{ date('Y') }} Technorid</span>
                <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
            </div>
        </footer>
    </body>
</html>
