@php
    $contactEmail = config('technorid.contact.email');
    $whatsappNumber = config('technorid.contact.whatsapp');

    $navLinks = [
        '#layanan' => 'Layanan',
        '#proses' => 'Proses',
        '#kerja-sama' => 'Kerja sama',
        '#teknologi' => 'Teknologi',
        '#faq' => 'FAQ',
    ];

    $highlights = [
        ['title' => 'Satu tim, end-to-end', 'body' => 'Analisis, desain, development, sampai deploy dikerjakan tim yang sama.', 'icon' => '<circle cx="9" cy="8" r="3.5" /><circle cx="17" cy="9" r="2.5" /><path d="M3 19c.8-3.4 3.2-5 6-5s5.2 1.6 6 5M15.5 14.2c2.4-.2 4.4 1.2 5 4" />'],
        ['title' => 'Demo tiap 2 minggu', 'body' => 'Progres bisa Anda coba langsung, bukan sekadar laporan persentase.', 'icon' => '<rect x="3" y="4.5" width="18" height="16" rx="3" /><path d="M3 9.5h18M8 3v3M16 3v3M9.5 14.5l2 2 4-4" />'],
        ['title' => 'Kode 100% milik Anda', 'body' => 'Repositori atas nama Anda sejak hari pertama, lengkap dengan dokumentasi.', 'icon' => '<path d="M8.5 8 4 12l4.5 4M15.5 8 20 12l-4.5 4M13.5 5l-3 14" />'],
        ['title' => 'Dukungan pasca-rilis', 'body' => 'Pemantauan, perbaikan bug, dan pengembangan lanjutan setelah aplikasi live.', 'icon' => '<path d="M12 3.5 5 6.5v5c0 4.3 3 7.7 7 9 4-1.3 7-4.7 7-9v-5z" /><path d="m9 12 2 2 4-4" />'],
    ];

    $services = [
        [
            'id' => 'web',
            'title' => 'Aplikasi Web',
            'tagline' => 'Sistem internal & platform pelanggan',
            'lead' => 'Sistem yang dipakai tim Anda setiap hari harus cepat, aman, dan mudah dikembangkan. Kami membangunnya dari proses bisnis Anda, bukan dari template.',
            'examples' => ['ERP & dashboard operasional', 'Portal pelanggan & membership', 'Sistem pemesanan & pembayaran', 'Integrasi API, payment gateway, e-Faktur'],
            'stack' => ['Laravel', 'Vue', 'React', 'PostgreSQL'],
            'duration' => '6–12 minggu untuk versi pertama',
            'icon' => '<rect x="3" y="5" width="26" height="20" rx="3" /><path d="M3 11h26M10 29h12M16 25v4" />',
        ],
        [
            'id' => 'mobile',
            'title' => 'Aplikasi Mobile',
            'tagline' => 'Android & iOS dari satu basis kode',
            'lead' => 'Aplikasi yang nyaman dipakai pelanggan maupun tim lapangan, tetap jalan saat sinyal lemah, dan siap dipublikasikan di store.',
            'examples' => ['Aplikasi pelanggan & loyalty', 'Aplikasi lapangan dengan mode offline', 'Notifikasi, peta, kamera & scan QR', 'Publikasi Play Store & App Store'],
            'stack' => ['Flutter', 'Kotlin', 'Firebase', 'REST/GraphQL'],
            'duration' => '8–14 minggu untuk versi pertama',
            'icon' => '<rect x="8" y="3" width="16" height="26" rx="3" /><path d="M14 24h4" />',
        ],
        [
            'id' => 'ai',
            'title' => 'Model AI',
            'tagline' => 'Dilatih dari data Anda sendiri',
            'lead' => 'Model yang menjawab masalah spesifik bisnis Anda dan dipasang langsung ke sistem yang sudah berjalan, bukan sekadar demo chatbot.',
            'examples' => ['Ekstraksi data dari dokumen & invoice', 'Asisten/chatbot di atas data internal', 'Prediksi permintaan & stok', 'Computer vision untuk inspeksi'],
            'stack' => ['Python', 'PyTorch', 'scikit-learn', 'FastAPI'],
            'duration' => '2–4 minggu uji kelayakan data',
            'icon' => '<circle cx="8" cy="8" r="3" /><circle cx="8" cy="24" r="3" /><circle cx="24" cy="16" r="3" /><path d="M11 9.5l10 5M11 22.5l10-5" />',
        ],
    ];

    $problems = [
        ['quote' => 'File Excel kami sudah puluhan tab, dan cuma satu orang yang paham.', 'answer' => 'Kami ubah jadi aplikasi web dengan hak akses, riwayat perubahan, dan laporan yang bisa diunduh siapa saja.', 'tag' => 'Digitalisasi proses'],
        ['quote' => 'Aplikasinya jalan, tapi developernya sudah tidak bisa dihubungi.', 'answer' => 'Kami audit kodenya, petakan risikonya, lalu lanjutkan pengembangan dari kondisi yang ada.', 'tag' => 'Ambil alih proyek'],
        ['quote' => 'Datanya banyak, tapi belum pernah dipakai untuk mengambil keputusan.', 'answer' => 'Kami uji apakah datanya cukup untuk model prediksi atau klasifikasi, dan bilang jujur kalau belum.', 'tag' => 'Pemanfaatan data'],
    ];

    $steps = [
        ['title' => 'Konsultasi', 'meta' => '1 sesi · gratis', 'body' => 'Diskusi 45 menit tentang tujuan bisnis, pengguna, dan batasan proyek.', 'output' => 'Ringkasan kebutuhan'],
        ['title' => 'Discovery & desain', 'meta' => '1–2 minggu', 'body' => 'Alur pengguna, wireframe, arsitektur sistem, dan prioritas fitur.', 'output' => 'Prototipe + estimasi tertulis'],
        ['title' => 'Development', 'meta' => 'Sprint 2 mingguan', 'body' => 'Fitur dikerjakan bertahap dengan demo dan review di akhir setiap sprint.', 'output' => 'Aplikasi staging yang bisa dicoba'],
        ['title' => 'Rilis & dukungan', 'meta' => 'Berkelanjutan', 'body' => 'Deploy ke production, pelatihan pengguna, serah terima kode, lalu pemeliharaan.', 'output' => 'Aplikasi live + dokumentasi'],
    ];

    $engagements = [
        [
            'title' => 'Proyek lingkup tetap',
            'fit' => 'Kebutuhan sudah cukup jelas dan ingin biaya pasti di awal.',
            'points' => ['Lingkup & biaya disepakati per fitur', 'Jadwal rilis yang terukur', 'Garansi perbaikan bug setelah rilis'],
            'featured' => false,
        ],
        [
            'title' => 'Tim dedikasi',
            'fit' => 'Produk yang terus berkembang dan butuh tim teknis jangka panjang.',
            'points' => ['Engineer khusus untuk produk Anda', 'Prioritas fitur bisa berubah tiap sprint', 'Tagihan bulanan yang transparan'],
            'featured' => true,
        ],
        [
            'title' => 'Perawatan & dukungan',
            'fit' => 'Aplikasi sudah berjalan dan perlu dijaga tetap sehat.',
            'points' => ['Pemantauan server & backup', 'Pembaruan keamanan berkala', 'Kuota jam untuk perbaikan & fitur kecil'],
            'featured' => false,
        ],
    ];

    $stack = [
        'Backend' => ['Laravel', 'Node.js', 'FastAPI', 'PostgreSQL', 'Redis'],
        'Frontend' => ['Vue', 'React', 'Inertia', 'Tailwind CSS'],
        'Mobile' => ['Flutter', 'Kotlin', 'Firebase'],
        'AI & Data' => ['Python', 'PyTorch', 'scikit-learn', 'LangChain'],
        'Infrastruktur' => ['Docker', 'Linux', 'AWS', 'GitHub Actions'],
    ];

    $marqueeItems = collect($stack)->flatten()->unique()->values();

    $principles = [
        ['title' => 'Bukan template', 'body' => 'Kami tidak menjual template yang diganti logonya. Setiap sistem dirancang dari proses bisnis Anda.'],
        ['title' => 'Tidak menghilang', 'body' => 'Dukungan tetap tersedia setelah tagihan terakhir dibayar.'],
        ['title' => 'AI kalau memang perlu', 'body' => 'Kalau masalahnya cukup diselesaikan dengan kode biasa, kami akan bilang begitu.'],
        ['title' => 'Kode tidak disandera', 'body' => 'Repositori, server, dan akses admin atas nama Anda sejak awal.'],
    ];

    $faqs = [
        ['q' => 'Berapa biaya membuat aplikasi?', 'a' => 'Tergantung cakupan fitur dan model kerja sama. Setelah tahap discovery, Anda menerima estimasi tertulis per fitur sehingga mudah memutuskan mana yang dikerjakan lebih dulu.'],
        ['q' => 'Berapa lama sampai aplikasi bisa dipakai?', 'a' => 'Versi pertama umumnya siap dalam 6–12 minggu. Kami menyarankan rilis bertahap: mulai dari fitur inti, lalu dikembangkan berdasarkan pemakaian nyata.'],
        ['q' => 'Siapa pemilik source code-nya?', 'a' => 'Sepenuhnya milik Anda. Repositori dibuat di akun Anda dan dokumentasi teknis diserahkan di akhir proyek.'],
        ['q' => 'Bisa melanjutkan proyek yang sudah setengah jadi?', 'a' => 'Bisa. Kami mulai dengan audit kode singkat agar Anda tahu kondisi sebenarnya sebelum mengeluarkan biaya lebih jauh.'],
        ['q' => 'Apakah bisnis saya perlu AI?', 'a' => 'Belum tentu. AI masuk akal ketika polanya terlalu rumit untuk ditulis sebagai aturan dan datanya tersedia. Kami akan menguji kelayakannya lebih dulu.'],
        ['q' => 'Bagaimana komunikasi selama proyek berjalan?', 'a' => 'Satu project lead sebagai kontak utama, grup chat untuk koordinasi harian, dan demo terjadwal di akhir setiap sprint.'],
    ];

    $checkIcon = '<path d="M4 10.5l4 4 8-9" />';
    $arrowIcon = '<path d="M4 10h12M11 5l5 5-5 5" />';

    $seo = [
        'title' => 'Technorid | Jasa Pembuatan Aplikasi Web, Mobile & AI',
        'description' => 'Technorid adalah software house di Indonesia untuk jasa pembuatan aplikasi web, aplikasi mobile Android & iOS, dan model AI. Konsultasi awal gratis.',
        'url' => route('home'),
        'image' => asset('img/og-image.jpg'),
        'imageAlt' => 'Technorid, jasa pembuatan aplikasi web, mobile & AI',
    ];

    $structuredData = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => $seo['url'].'#organization',
                'name' => 'Technorid',
                'url' => $seo['url'],
                'logo' => asset('img/icon-512.png'),
                'image' => $seo['image'],
                'description' => $seo['description'],
                'email' => $contactEmail,
                'areaServed' => ['@type' => 'Country', 'name' => 'Indonesia'],
                'knowsAbout' => ['Pembuatan aplikasi web', 'Pembuatan aplikasi mobile', 'Machine learning', 'Artificial intelligence'],
                'contactPoint' => array_filter([
                    '@type' => 'ContactPoint',
                    'contactType' => 'sales',
                    'email' => $contactEmail,
                    'telephone' => $whatsappNumber ? '+'.$whatsappNumber : null,
                    'availableLanguage' => ['Indonesian', 'English'],
                ]),
                'makesOffer' => array_map(fn (array $service) => [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => 'Jasa pembuatan '.strtolower($service['title']),
                        'description' => $service['lead'],
                        'serviceType' => $service['title'],
                        'areaServed' => 'ID',
                    ],
                ], $services),
            ],
            [
                '@type' => 'WebSite',
                '@id' => $seo['url'].'#website',
                'url' => $seo['url'],
                'name' => 'Technorid',
                'inLanguage' => 'id-ID',
                'publisher' => ['@id' => $seo['url'].'#organization'],
            ],
            [
                '@type' => 'WebPage',
                '@id' => $seo['url'].'#webpage',
                'url' => $seo['url'],
                'name' => $seo['title'],
                'description' => $seo['description'],
                'inLanguage' => 'id-ID',
                'isPartOf' => ['@id' => $seo['url'].'#website'],
                'about' => ['@id' => $seo['url'].'#organization'],
                'primaryImageOfPage' => $seo['image'],
            ],
            [
                '@type' => 'FAQPage',
                '@id' => $seo['url'].'#faq',
                'mainEntity' => array_map(fn (array $faq) => [
                    '@type' => 'Question',
                    'name' => $faq['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
                ], $faqs),
            ],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#0a131f">

        <title>{{ $seo['title'] }}</title>
        <meta name="description" content="{{ $seo['description'] }}">
        <meta name="robots" content="{{ app()->isProduction() ? 'index, follow, max-image-preview:large, max-snippet:-1' : 'noindex, nofollow' }}">
        <link rel="canonical" href="{{ $seo['url'] }}">

        {{-- Open Graph & Twitter --}}
        <meta property="og:type" content="website">
        <meta property="og:locale" content="id_ID">
        <meta property="og:site_name" content="Technorid">
        <meta property="og:title" content="{{ $seo['title'] }}">
        <meta property="og:description" content="{{ $seo['description'] }}">
        <meta property="og:url" content="{{ $seo['url'] }}">
        <meta property="og:image" content="{{ $seo['image'] }}">
        <meta property="og:image:type" content="image/jpeg">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="{{ $seo['imageAlt'] }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $seo['title'] }}">
        <meta name="twitter:description" content="{{ $seo['description'] }}">
        <meta name="twitter:image" content="{{ $seo['image'] }}">
        <meta name="twitter:image:alt" content="{{ $seo['imageAlt'] }}">

        {{-- Ikon --}}
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
        <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('img/icon-192.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
        <link rel="manifest" href="{{ asset('site.webmanifest') }}">

        <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

        {{-- Animasi reveal hanya aktif kalau app.js benar-benar jalan; kalau gagal dimuat, konten tetap tampil --}}
        <script>
            document.documentElement.classList.add('js');
            setTimeout(() => window.technoridReady || document.documentElement.classList.remove('js'), 3000);
        </script>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white font-sans text-ink antialiased">
        <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[60] focus:rounded-full focus:bg-white focus:px-4 focus:py-2 focus:font-semibold">Lewati ke konten</a>

        <div data-scroll-progress class="fixed inset-x-0 top-0 z-[60] h-0.5 origin-left scale-x-0 bg-teal-bright" aria-hidden="true"></div>

        {{-- Navigasi melayang --}}
        <header class="fixed inset-x-0 top-0 z-50 px-3 pt-3 sm:px-6 sm:pt-4">
            <nav data-site-nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 rounded-full border border-white/10 bg-ink/55 py-2 pr-2 pl-2.5 backdrop-blur-xl transition-all duration-300 data-scrolled:bg-ink/85 data-scrolled:shadow-xl data-scrolled:shadow-ink/20">
                <a href="#" class="flex items-center gap-2.5" aria-label="Technorid, kembali ke atas">
                    <span class="size-9 overflow-hidden rounded-full bg-white">
                        <img src="{{ asset('img/logo-mark.png') }}" alt="" width="128" height="128" class="size-full object-contain">
                    </span>
                    <span class="font-display text-[17px] font-extrabold tracking-tight text-white">Technorid</span>
                </a>

                <ul class="hidden items-center text-sm font-medium text-white/60 lg:flex">
                    @foreach ($navLinks as $href => $label)
                        <li>
                            <a href="{{ $href }}" data-nav-link aria-current="false" class="rounded-full px-4 py-2 transition hover:text-white aria-[current=true]:bg-white/10 aria-[current=true]:text-white">{{ $label }}</a>
                        </li>
                    @endforeach
                </ul>

                <div class="flex items-center gap-1.5">
                    <a href="#kontak" class="group hidden items-center gap-1.5 rounded-full bg-white py-2 pr-3 pl-4 text-sm font-semibold text-ink transition hover:bg-teal-bright sm:inline-flex">
                        Konsultasi gratis
                        <svg viewBox="0 0 20 20" class="size-4 transition group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">{!! $arrowIcon !!}</svg>
                    </a>
                    <button type="button" data-nav-toggle aria-expanded="false" aria-controls="mobile-nav" class="grid size-10 place-items-center rounded-full text-white transition hover:bg-white/10 lg:hidden">
                        <span class="sr-only">Buka menu</span>
                        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 8h16M4 16h16" /></svg>
                    </button>
                </div>
            </nav>

            <div id="mobile-nav" data-nav-panel class="mx-auto mt-2 hidden max-w-6xl rounded-3xl border border-white/10 bg-ink/95 p-3 backdrop-blur-xl lg:hidden">
                <ul class="grid gap-1 text-white/80">
                    @foreach ($navLinks as $href => $label)
                        <li><a href="{{ $href }}" class="block rounded-2xl px-4 py-3 hover:bg-white/5">{{ $label }}</a></li>
                    @endforeach
                    <li><a href="#kontak" class="mt-1 block rounded-full bg-teal-bright px-4 py-3 text-center font-semibold text-ink">Konsultasi gratis</a></li>
                </ul>
            </div>
        </header>

        <main id="konten">
            {{-- Hero --}}
            <section class="relative overflow-hidden bg-ink text-white">
                <div class="bg-grid absolute inset-0 [mask-image:radial-gradient(ellipse_80%_70%_at_70%_20%,black,transparent)]" aria-hidden="true"></div>
                <div class="absolute top-[-160px] right-[-200px] h-[620px] w-[760px] rounded-full bg-teal/30 blur-[140px]" aria-hidden="true"></div>
                <div class="bg-noise absolute inset-0 opacity-[0.04] mix-blend-overlay" aria-hidden="true"></div>

                <div class="relative mx-auto grid max-w-6xl items-center gap-16 px-4 pt-32 pb-28 sm:px-6 lg:grid-cols-[1fr_1.05fr] lg:gap-12 lg:pt-40 lg:pb-36">
                    <div>
                        <h1 data-reveal class="font-display text-[2.6rem] leading-[1.05] font-extrabold text-pretty sm:text-6xl lg:text-[3.2rem] xl:text-[3.6rem]">
                            Software yang dibangun untuk <span class="text-teal-bright">dipakai setiap hari</span>, bukan sekadar dipamerkan.
                        </h1>

                        <p data-reveal style="--reveal-delay: 1" class="mt-6 max-w-xl text-lg leading-relaxed text-pretty text-white/65">
                            Technorid adalah software house di Indonesia yang merancang dan membangun aplikasi web, aplikasi mobile, dan model AI untuk perusahaan yang ingin prosesnya lebih cepat dan datanya lebih berguna.
                        </p>

                        <div data-reveal style="--reveal-delay: 2" class="mt-9 flex flex-wrap items-center gap-3">
                            <a href="#kontak" class="group inline-flex items-center gap-2 rounded-full bg-teal-bright py-3.5 pr-5 pl-7 font-semibold text-ink transition hover:bg-white">
                                Jadwalkan konsultasi
                                <span class="grid size-7 place-items-center rounded-full bg-ink/10 transition group-hover:translate-x-0.5">
                                    <svg viewBox="0 0 20 20" class="size-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">{!! $arrowIcon !!}</svg>
                                </span>
                            </a>
                            <a href="#layanan" class="rounded-full border border-white/15 px-7 py-3.5 font-semibold text-white transition hover:border-white/30 hover:bg-white/5">
                                Lihat layanan
                            </a>
                        </div>

                        <dl data-reveal style="--reveal-delay: 3" class="mt-12 grid max-w-lg grid-cols-3 divide-x divide-white/10 border-t border-white/10 pt-6">
                            @foreach (['Konsultasi awal' => 'Gratis', 'Respon pertama' => '1 hari kerja', 'Versi pertama' => '6–12 minggu'] as $label => $value)
                                <div class="px-4 first:pl-0">
                                    <dt class="text-xs text-white/45 sm:text-sm">{{ $label }}</dt>
                                    <dd class="mt-1 font-display text-base font-bold sm:text-lg">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>

                    {{-- Ilustrasi produk --}}
                    <div data-reveal style="--reveal-delay: 2" class="relative mx-auto w-full max-w-xl lg:max-w-none" aria-hidden="true">
                        <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-navy/90 shadow-2xl shadow-black/50">
                            <div class="flex items-center gap-2 border-b border-white/10 px-4 py-3">
                                <span class="size-2.5 rounded-full bg-[#ff6b5f]/80"></span>
                                <span class="size-2.5 rounded-full bg-[#f6c343]/80"></span>
                                <span class="size-2.5 rounded-full bg-[#34c759]/80"></span>
                                <span class="mx-auto flex h-6 w-full max-w-60 items-center justify-center gap-1.5 rounded-md bg-white/5 text-[11px] text-white/40">
                                    <svg viewBox="0 0 20 20" class="size-3" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="9" width="10" height="8" rx="1.5" /><path d="M7 9V7a3 3 0 0 1 6 0v2" /></svg>
                                    app.perusahaan-anda.co.id
                                </span>
                            </div>

                            <div class="grid grid-cols-1 xl:grid-cols-[124px_1fr]">
                                <div class="hidden space-y-1 border-r border-white/10 p-3 xl:block">
                                    @foreach (['Dashboard', 'Pesanan', 'Pelanggan', 'Inventori', 'Laporan'] as $menuItem)
                                        <div @class(['rounded-lg px-2.5 py-2 text-[11px]', 'bg-white/10 font-semibold text-white' => $loop->first, 'text-white/40' => ! $loop->first])>{{ $menuItem }}</div>
                                    @endforeach
                                </div>
                                <div class="p-4 sm:p-5">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-[11px] text-white/40">Ringkasan minggu ini</p>
                                            <p class="font-display font-bold">Dashboard operasional</p>
                                        </div>
                                        <span class="rounded-full bg-teal-bright/15 px-2.5 py-0.5 text-[11px] font-medium text-teal-bright">Live</span>
                                    </div>
                                    <div class="mt-4 grid grid-cols-3 gap-2.5">
                                        @foreach ([['Pesanan', '1.284', '+12%'], ['Diproses', '312', '+4%'], ['Selesai', '972', '+18%']] as [$label, $value, $delta])
                                            <div class="rounded-xl border border-white/10 bg-white/[0.03] p-3">
                                                <p class="text-[10px] text-white/45">{{ $label }}</p>
                                                <p class="mt-0.5 font-display text-lg font-bold sm:text-xl">{{ $value }}</p>
                                                <p class="text-[10px] font-medium text-teal-bright">{{ $delta }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="mt-3 rounded-xl border border-white/10 bg-white/[0.03] p-3">
                                        <svg viewBox="0 0 400 140" class="h-28 w-full sm:h-36" preserveAspectRatio="none" fill="none">
                                            <defs>
                                                <linearGradient id="chart-fill" x1="0" y1="0" x2="0" y2="1">
                                                    <stop offset="0" stop-color="#5cc8c0" stop-opacity="0.35" />
                                                    <stop offset="1" stop-color="#5cc8c0" stop-opacity="0" />
                                                </linearGradient>
                                            </defs>
                                            @foreach ([35, 70, 105] as $gridLine)
                                                <path d="M0 {{ $gridLine }}H400" stroke="white" stroke-opacity="0.06" />
                                            @endforeach
                                            <path d="M0 110 C40 100 60 80 100 86 S160 60 200 64 S260 30 300 40 S360 18 400 12 V140 H0Z" fill="url(#chart-fill)" />
                                            <path d="M0 110 C40 100 60 80 100 86 S160 60 200 64 S260 30 300 40 S360 18 400 12" stroke="#5cc8c0" stroke-width="2.5" />
                                            <path d="M0 122 C50 118 90 108 140 112 S220 96 270 98 S350 84 400 80" stroke="#f2b84b" stroke-width="2" stroke-dasharray="5 5" />
                                        </svg>
                                    </div>
                                    <div class="mt-3 space-y-1.5">
                                        @foreach (['Menunggu', 'Dikirim', 'Selesai'] as $status)
                                            <div class="flex items-center gap-3 rounded-lg bg-white/[0.03] px-3 py-2">
                                                <span class="size-5 rounded-full bg-white/10"></span>
                                                <span class="h-1.5 flex-1 rounded bg-white/10"></span>
                                                <span @class(['rounded-full px-2 py-0.5 text-[10px] font-medium', 'bg-amber/15 text-amber' => $status === 'Menunggu', 'bg-teal-bright/15 text-teal-bright' => $status !== 'Menunggu'])>{{ $status }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Ponsel --}}
                        <div class="animate-float absolute -right-2 -bottom-16 hidden w-40 rounded-[1.9rem] border-[5px] border-navy-light bg-ink p-2.5 shadow-2xl shadow-black/60 sm:block xl:-right-8">
                            <div class="mx-auto h-1 w-9 rounded-full bg-white/20"></div>
                            <div class="mt-2.5 rounded-2xl bg-gradient-to-br from-teal to-teal-bright p-3">
                                <p class="text-[10px] text-white/80">Poin Anda</p>
                                <p class="font-display text-lg font-bold">2.450</p>
                            </div>
                            <div class="mt-2 space-y-1.5">
                                @foreach (range(1, 3) as $i)
                                    <div class="flex items-center gap-2 rounded-xl bg-white/5 p-2">
                                        <span class="size-4 shrink-0 rounded-md bg-white/15"></span>
                                        <span class="h-1.5 flex-1 rounded bg-white/15"></span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Kartu ekstraksi AI --}}
                        <div class="animate-float absolute -bottom-14 -left-2 hidden w-56 rounded-2xl border border-white/60 bg-white p-4 text-ink shadow-2xl shadow-black/40 [animation-delay:-3s] sm:block xl:-left-10">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-semibold">Ekstraksi invoice</p>
                                <span class="rounded-full bg-teal-soft px-2 py-0.5 text-[10px] font-semibold text-teal">AI</span>
                            </div>
                            <dl class="mt-3 space-y-1.5 text-[11px]">
                                @foreach (['No. invoice' => 'INV/0425', 'Vendor' => 'PT Contoh', 'Total' => 'Rp 12.500.000'] as $field => $value)
                                    <div class="flex justify-between gap-2 border-b border-line pb-1.5 last:border-0">
                                        <dt class="text-muted">{{ $field }}</dt>
                                        <dd class="font-semibold">{{ $value }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    </div>
                </div>

                {{-- Marquee teknologi --}}
                <div class="relative border-t border-white/10 bg-ink py-6">
                    <div class="flex overflow-hidden [mask-image:linear-gradient(90deg,transparent,black_12%,black_88%,transparent)]">
                        <div class="animate-marquee flex shrink-0 items-center gap-12 pr-12 hover:[animation-play-state:paused]">
                            @foreach ([1, 2] as $copy)
                                @foreach ($marqueeItems as $tool)
                                    <span class="flex shrink-0 items-center gap-12 font-display text-lg font-bold whitespace-nowrap text-white/35" @if ($copy === 2) aria-hidden="true" @endif>
                                        {{ $tool }}
                                        <span class="size-1.5 rounded-full bg-teal-bright/50"></span>
                                    </span>
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            {{-- Keunggulan --}}
            <section class="px-4 py-20 sm:px-6">
                <div class="mx-auto grid max-w-6xl gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($highlights as $highlight)
                        <div data-reveal style="--reveal-delay: {{ $loop->index }}" class="spotlight rounded-3xl border border-line bg-white p-6 transition hover:border-teal/30">
                            <span class="grid size-11 place-items-center rounded-2xl bg-teal-soft text-teal">
                                <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $highlight['icon'] !!}</svg>
                            </span>
                            <h3 class="mt-5 font-display text-lg font-bold">{{ $highlight['title'] }}</h3>
                            <p class="mt-2 text-[15px] leading-relaxed text-muted">{{ $highlight['body'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Layanan --}}
            <section id="layanan" class="bg-mist px-4 py-24 sm:px-6 lg:py-32">
                <div class="mx-auto max-w-6xl">
                    <div data-reveal class="flex flex-wrap items-end justify-between gap-6">
                        <div class="max-w-2xl">
                            <p class="inline-flex rounded-full border border-teal/20 bg-white px-3 py-1 text-xs font-semibold tracking-wider text-teal uppercase">Layanan</p>
                            <h2 class="mt-4 font-display text-3xl leading-tight font-extrabold text-balance sm:text-5xl">Tiga keahlian inti, satu tim yang bertanggung jawab.</h2>
                        </div>
                        <p class="max-w-sm text-muted">Dikerjakan tim kami sendiri dari awal sampai rilis, tanpa dilempar ke subkontraktor.</p>
                    </div>

                    <div data-tabs data-reveal class="mt-14 grid gap-6 lg:grid-cols-[320px_1fr]">
                        <div role="tablist" aria-label="Pilih layanan" class="flex gap-2 overflow-x-auto pb-1 lg:flex-col lg:overflow-visible lg:pb-0">
                            @foreach ($services as $service)
                                <button
                                    type="button"
                                    role="tab"
                                    id="tab-{{ $service['id'] }}"
                                    aria-controls="panel-{{ $service['id'] }}"
                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                    tabindex="{{ $loop->first ? '0' : '-1' }}"
                                    class="group flex min-w-max shrink-0 items-center gap-4 rounded-2xl border border-transparent p-3 pr-5 text-left transition hover:bg-white aria-selected:border-line aria-selected:bg-white aria-selected:shadow-lg aria-selected:shadow-ink/5 lg:min-w-0 lg:p-4"
                                >
                                    <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-white text-ink ring-1 ring-line transition group-aria-selected:bg-ink group-aria-selected:text-teal-bright group-aria-selected:ring-ink">
                                        <svg viewBox="0 0 32 32" class="size-5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">{!! $service['icon'] !!}</svg>
                                    </span>
                                    <span>
                                        <span class="block font-display font-bold">{{ $service['title'] }}</span>
                                        <span class="hidden text-sm text-muted lg:block">{{ $service['tagline'] }}</span>
                                    </span>
                                </button>
                            @endforeach
                        </div>

                        @foreach ($services as $service)
                            <div
                                id="panel-{{ $service['id'] }}"
                                role="tabpanel"
                                aria-labelledby="tab-{{ $service['id'] }}"
                                data-tab-panel
                                @unless ($loop->first) hidden @endunless
                                class="grid overflow-hidden rounded-3xl border border-line bg-white md:grid-cols-[1.1fr_0.9fr]"
                            >
                                <div class="p-7 sm:p-10">
                                    <h3 class="font-display text-2xl font-extrabold sm:text-3xl">{{ $service['title'] }}</h3>
                                    <p class="mt-3 leading-relaxed text-muted">{{ $service['lead'] }}</p>

                                    <p class="mt-8 text-xs font-semibold tracking-wider text-ink/45 uppercase">Contoh solusi</p>
                                    <ul class="mt-3 grid gap-2.5">
                                        @foreach ($service['examples'] as $example)
                                            <li class="flex items-center gap-3 rounded-xl bg-mist px-4 py-2.5 text-[15px]">
                                                <svg viewBox="0 0 20 20" class="size-4 shrink-0 text-teal" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">{!! $checkIcon !!}</svg>
                                                {{ $example }}
                                            </li>
                                        @endforeach
                                    </ul>

                                    <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-6">
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach ($service['stack'] as $tool)
                                                <span class="rounded-full border border-line px-2.5 py-1 text-xs font-medium text-muted">{{ $tool }}</span>
                                            @endforeach
                                        </div>
                                        <p class="flex items-center gap-2 text-sm font-medium">
                                            <svg viewBox="0 0 20 20" class="size-4 text-teal" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="10" cy="10" r="7.5" /><path d="M10 6v4l2.5 2" /></svg>
                                            {{ $service['duration'] }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Visual per layanan --}}
                                <div class="relative hidden overflow-hidden bg-ink p-8 md:flex md:items-center md:justify-center" aria-hidden="true">
                                    <div class="bg-grid absolute inset-0 [mask-image:radial-gradient(circle_at_center,black,transparent_75%)]"></div>
                                    <div class="absolute size-72 rounded-full bg-teal/40 blur-[90px]"></div>

                                    @if ($service['id'] === 'web')
                                        <div class="relative w-full max-w-sm rounded-2xl border border-white/10 bg-navy p-4 text-white shadow-2xl">
                                            <div class="flex items-center justify-between text-xs">
                                                <span class="font-semibold">Pesanan terbaru</span>
                                                <span class="text-white/40">Hari ini</span>
                                            </div>
                                            <div class="mt-3 divide-y divide-white/5 text-[11px]">
                                                @foreach ([['#1042', 'Rp 850.000', 'Lunas'], ['#1041', 'Rp 1.240.000', 'Diproses'], ['#1040', 'Rp 320.000', 'Lunas'], ['#1039', 'Rp 2.100.000', 'Dikirim']] as [$order, $amount, $status])
                                                    <div class="flex items-center justify-between py-2.5">
                                                        <span class="font-mono text-white/60">{{ $order }}</span>
                                                        <span class="font-semibold">{{ $amount }}</span>
                                                        <span @class(['rounded-full px-2 py-0.5 font-medium', 'bg-teal-bright/15 text-teal-bright' => $status !== 'Diproses', 'bg-amber/15 text-amber' => $status === 'Diproses'])>{{ $status }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @elseif ($service['id'] === 'mobile')
                                        <div class="relative flex items-end gap-4">
                                            @foreach (['from-teal to-teal-bright', 'from-slate to-navy-light'] as $phoneGradient)
                                                <div @class(['w-36 rounded-[1.8rem] border-[5px] border-navy-light bg-navy p-2.5 text-white shadow-2xl', 'translate-y-6' => $loop->last])>
                                                    <div class="mx-auto h-1 w-8 rounded-full bg-white/20"></div>
                                                    <div class="mt-2.5 h-20 rounded-xl bg-gradient-to-br {{ $phoneGradient }}"></div>
                                                    <div class="mt-2 space-y-1.5">
                                                        @foreach (range(1, 3) as $i)
                                                            <div class="flex items-center gap-2 rounded-lg bg-white/5 p-1.5">
                                                                <span class="size-4 rounded bg-white/15"></span>
                                                                <span class="h-1.5 flex-1 rounded bg-white/15"></span>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="relative w-full max-w-sm space-y-3">
                                            <div class="rounded-2xl bg-white p-4 text-ink shadow-2xl">
                                                <div class="flex items-center gap-3">
                                                    <span class="grid size-9 place-items-center rounded-lg bg-mist">
                                                        <svg viewBox="0 0 20 20" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="M5 2.5h7l3.5 3.5v11.5H5z" /><path d="M12 2.5V6h3.5" /></svg>
                                                    </span>
                                                    <div class="text-xs">
                                                        <p class="font-semibold">invoice-april.pdf</p>
                                                        <p class="text-muted">Diproses oleh model</p>
                                                    </div>
                                                </div>
                                                <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-mist"><div class="h-full w-4/5 rounded-full bg-teal"></div></div>
                                            </div>
                                            <pre class="overflow-hidden rounded-2xl border border-white/10 bg-navy p-4 font-mono text-[11px] leading-relaxed text-white/70 shadow-2xl">{
  <span class="text-teal-bright">"vendor"</span>: <span class="text-amber">"PT Contoh"</span>,
  <span class="text-teal-bright">"total"</span>: <span class="text-amber">12500000</span>,
  <span class="text-teal-bright">"jatuh_tempo"</span>: <span class="text-amber">"2026-12-01"</span>
}</pre>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Masalah & solusi --}}
            <section class="px-4 py-24 sm:px-6 lg:py-32">
                <div class="mx-auto max-w-6xl">
                    <div data-reveal class="flex flex-wrap items-end justify-between gap-6">
                        <div class="max-w-2xl">
                            <p class="inline-flex rounded-full border border-teal/20 bg-teal-soft/60 px-3 py-1 text-xs font-semibold tracking-wider text-teal uppercase">Masalah yang sering kami temui</p>
                            <h2 class="mt-4 font-display text-3xl leading-tight font-extrabold text-balance sm:text-5xl">Kemungkinan besar, kami sudah pernah menangani yang mirip.</h2>
                        </div>
                        <a href="#kontak" class="group inline-flex items-center gap-2 font-semibold text-teal">
                            Ceritakan masalah Anda
                            <svg viewBox="0 0 20 20" class="size-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">{!! $arrowIcon !!}</svg>
                        </a>
                    </div>

                    <div class="mt-14 grid gap-4 lg:grid-cols-3">
                        @foreach ($problems as $problem)
                            <figure data-reveal style="--reveal-delay: {{ $loop->index }}" class="spotlight flex flex-col rounded-3xl border border-line bg-white p-7 transition hover:-translate-y-1 hover:shadow-xl hover:shadow-ink/5">
                                <span class="self-start rounded-full bg-mist px-3 py-1 text-xs font-semibold text-muted">{{ $problem['tag'] }}</span>
                                <svg viewBox="0 0 32 32" class="mt-6 size-8 text-teal-bright" fill="currentColor" aria-hidden="true"><path d="M13 8c-4.4 1.6-7 5.2-7 10.2V24h8v-8H9.6c.3-2.6 1.8-4.6 4.4-5.8zm13 0c-4.4 1.6-7 5.2-7 10.2V24h8v-8h-4.4c.3-2.6 1.8-4.6 4.4-5.8z" /></svg>
                                <blockquote class="mt-3 font-display text-xl leading-snug font-bold">{{ $problem['quote'] }}</blockquote>
                                <figcaption class="mt-auto pt-6">
                                    <div class="rounded-2xl bg-mist p-4 text-[15px] leading-relaxed text-muted">
                                        <span class="mb-1 block text-xs font-semibold tracking-wider text-teal uppercase">Pendekatan kami</span>
                                        {{ $problem['answer'] }}
                                    </div>
                                </figcaption>
                            </figure>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Proses --}}
            <section id="proses" class="relative overflow-hidden bg-ink px-4 py-24 text-white sm:px-6 lg:py-32">
                <div class="bg-grid absolute inset-0 [mask-image:radial-gradient(ellipse_80%_60%_at_50%_0%,black,transparent)]" aria-hidden="true"></div>
                <div class="absolute -bottom-40 left-1/4 size-[480px] rounded-full bg-teal/25 blur-[140px]" aria-hidden="true"></div>

                <div class="relative mx-auto max-w-6xl">
                    <div data-reveal class="flex flex-wrap items-end justify-between gap-6">
                        <div class="max-w-2xl">
                            <p class="inline-flex rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold tracking-wider text-teal-bright uppercase">Proses kerja</p>
                            <h2 class="mt-4 font-display text-3xl leading-tight font-extrabold text-balance sm:text-5xl">Transparan di setiap tahap, sampai aplikasi live.</h2>
                        </div>
                        <p class="max-w-sm text-white/55">Anda selalu tahu proyek sedang di tahap mana, apa yang sudah selesai, dan apa yang dikerjakan berikutnya.</p>
                    </div>

                    <ol class="relative mt-16 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                        <span class="absolute top-[52px] right-[12%] left-[12%] hidden h-px bg-gradient-to-r from-teal-bright/60 via-white/15 to-white/5 lg:block" aria-hidden="true"></span>
                        @foreach ($steps as $step)
                            <li data-reveal style="--reveal-delay: {{ $loop->index }}" class="spotlight relative flex flex-col rounded-3xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur transition hover:border-white/20">
                                <div class="flex items-center justify-between">
                                    <span class="grid size-12 place-items-center rounded-2xl bg-ink font-display text-lg font-extrabold text-teal-bright ring-1 ring-teal-bright/40">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="rounded-full bg-white/5 px-3 py-1 text-xs text-white/55">{{ $step['meta'] }}</span>
                                </div>
                                <h3 class="mt-6 font-display text-xl font-bold">{{ $step['title'] }}</h3>
                                <p class="mt-2 leading-relaxed text-white/60">{{ $step['body'] }}</p>
                                <p class="mt-auto flex items-center gap-2 border-t border-white/10 pt-4 text-sm text-white/85">
                                    <svg viewBox="0 0 20 20" class="size-4 shrink-0 text-teal-bright" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h7l3 3v11H5z" /><path d="M8 10h4M8 13h4" /></svg>
                                    {{ $step['output'] }}
                                </p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>

            {{-- Model kerja sama --}}
            <section id="kerja-sama" class="px-4 py-24 sm:px-6 lg:py-32">
                <div class="mx-auto max-w-6xl">
                    <div data-reveal class="mx-auto max-w-2xl text-center">
                        <p class="inline-flex rounded-full border border-teal/20 bg-teal-soft/60 px-3 py-1 text-xs font-semibold tracking-wider text-teal uppercase">Model kerja sama</p>
                        <h2 class="mt-4 font-display text-3xl leading-tight font-extrabold text-balance sm:text-5xl">Pilih cara kerja sama yang sesuai tahap bisnis Anda.</h2>
                        <p class="mt-5 text-lg text-muted">Biaya dihitung setelah tahap discovery, dirinci per fitur atau per bulan, dan dituangkan dalam penawaran tertulis.</p>
                    </div>

                    <div class="mt-16 grid items-stretch gap-4 lg:grid-cols-3">
                        @foreach ($engagements as $engagement)
                            <article data-reveal style="--reveal-delay: {{ $loop->index }}" @class([
                                'relative flex flex-col rounded-3xl p-8 transition',
                                'border-glow text-white shadow-2xl shadow-teal/20 lg:scale-[1.04]' => $engagement['featured'],
                                'border border-line bg-white hover:border-ink/20' => ! $engagement['featured'],
                            ])>
                                @if ($engagement['featured'])
                                    <span class="absolute -top-3 left-8 rounded-full bg-teal-bright px-3 py-1 text-xs font-semibold text-ink">Paling fleksibel</span>
                                @endif
                                <h3 class="font-display text-xl font-bold">{{ $engagement['title'] }}</h3>
                                <p @class(['mt-3 text-[15px] leading-relaxed', 'text-white/65' => $engagement['featured'], 'text-muted' => ! $engagement['featured']])>
                                    <span @class(['font-semibold', 'text-white' => $engagement['featured'], 'text-ink' => ! $engagement['featured']])>Cocok untuk:</span> {{ $engagement['fit'] }}
                                </p>
                                <ul @class(['mt-6 mb-8 space-y-3 border-t pt-6', 'border-white/10' => $engagement['featured'], 'border-line' => ! $engagement['featured']])>
                                    @foreach ($engagement['points'] as $point)
                                        <li class="flex gap-3">
                                            <span @class(['mt-0.5 grid size-5 shrink-0 place-items-center rounded-full', 'bg-teal-bright/15 text-teal-bright' => $engagement['featured'], 'bg-teal-soft text-teal' => ! $engagement['featured']])>
                                                <svg viewBox="0 0 20 20" class="size-3" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">{!! $checkIcon !!}</svg>
                                            </span>
                                            {{ $point }}
                                        </li>
                                    @endforeach
                                </ul>
                                <a href="#kontak" @class([
                                    'mt-auto block rounded-full px-4 py-3 text-center font-semibold transition',
                                    'bg-teal-bright text-ink hover:bg-white' => $engagement['featured'],
                                    'bg-mist hover:bg-ink hover:text-white' => ! $engagement['featured'],
                                ])>Diskusikan</a>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Teknologi --}}
            <section id="teknologi" class="bg-mist px-4 py-24 sm:px-6 lg:py-32">
                <div class="mx-auto grid max-w-6xl gap-12 lg:grid-cols-[0.85fr_1.15fr]">
                    <div data-reveal class="lg:sticky lg:top-32 lg:self-start">
                        <p class="inline-flex rounded-full border border-teal/20 bg-white px-3 py-1 text-xs font-semibold tracking-wider text-teal uppercase">Teknologi</p>
                        <h2 class="mt-4 font-display text-3xl leading-tight font-extrabold text-balance sm:text-5xl">Teknologi yang matang dan mudah dirawat.</h2>
                        <p class="mt-5 text-lg text-muted">Kami memilih teknologi dengan komunitas besar dan talenta yang mudah dicari, sehingga aplikasi Anda tidak bergantung pada kami selamanya.</p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach ($stack as $category => $tools)
                            <div data-reveal style="--reveal-delay: {{ $loop->index }}" @class(['spotlight rounded-3xl border border-line bg-white p-6', 'sm:col-span-2' => $loop->first])>
                                <div class="flex items-center justify-between">
                                    <h3 class="font-display text-lg font-bold">{{ $category }}</h3>
                                    <span class="text-sm text-muted">{{ count($tools) }} alat</span>
                                </div>
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach ($tools as $tool)
                                        <span class="rounded-full bg-mist px-3 py-1.5 text-sm font-medium">{{ $tool }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Prinsip --}}
            <section class="px-4 py-24 sm:px-6 lg:py-32">
                <div class="mx-auto max-w-6xl">
                    <div data-reveal class="max-w-2xl">
                        <p class="inline-flex rounded-full border border-teal/20 bg-teal-soft/60 px-3 py-1 text-xs font-semibold tracking-wider text-teal uppercase">Komitmen kami</p>
                        <h2 class="mt-4 font-display text-3xl leading-tight font-extrabold text-balance sm:text-5xl">Hal-hal yang kami pegang di setiap proyek.</h2>
                    </div>
                    <div class="mt-14 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($principles as $principle)
                            <div data-reveal style="--reveal-delay: {{ $loop->index }}" class="group relative overflow-hidden rounded-3xl border border-line bg-white p-7 transition hover:border-ink hover:bg-ink hover:text-white">
                                <span class="font-display text-5xl font-extrabold text-line transition group-hover:text-teal-bright/40">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <h3 class="mt-6 font-display text-lg font-bold">{{ $principle['title'] }}</h3>
                                <p class="mt-2 text-[15px] leading-relaxed text-muted transition group-hover:text-white/65">{{ $principle['body'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- FAQ --}}
            <section id="faq" class="border-t border-line px-4 py-24 sm:px-6 lg:py-32">
                <div class="mx-auto grid max-w-6xl gap-12 lg:grid-cols-[0.85fr_1.15fr]">
                    <div data-reveal class="lg:sticky lg:top-32 lg:self-start">
                        <p class="inline-flex rounded-full border border-teal/20 bg-teal-soft/60 px-3 py-1 text-xs font-semibold tracking-wider text-teal uppercase">FAQ</p>
                        <h2 class="mt-4 font-display text-3xl leading-tight font-extrabold sm:text-5xl">Pertanyaan yang sering diajukan</h2>
                        <p class="mt-5 text-lg text-muted">Belum menemukan jawabannya? <a href="#kontak" class="font-semibold text-teal underline decoration-teal/30 underline-offset-4 hover:decoration-teal">Hubungi kami</a>.</p>
                    </div>
                    <div data-reveal class="grid gap-3">
                        @foreach ($faqs as $faq)
                            <details class="group rounded-2xl border border-line bg-white transition open:border-teal/30 open:bg-mist" @if ($loop->first) open @endif>
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-6 px-6 py-5 font-display text-[17px] font-bold">
                                    {{ $faq['q'] }}
                                    <span class="grid size-8 shrink-0 place-items-center rounded-full bg-mist transition group-open:rotate-45 group-open:bg-ink group-open:text-white">
                                        <svg viewBox="0 0 20 20" class="size-4" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M10 4v12M4 10h12" /></svg>
                                    </span>
                                </summary>
                                <p class="px-6 pb-6 leading-relaxed text-muted">{{ $faq['a'] }}</p>
                            </details>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Kontak --}}
            <section id="kontak" class="px-4 pb-24 sm:px-6">
                <div data-reveal class="relative mx-auto max-w-6xl overflow-hidden rounded-[2rem] bg-ink text-white sm:rounded-[2.5rem]">
                    <div class="bg-grid absolute inset-0 [mask-image:radial-gradient(ellipse_at_top_right,black_10%,transparent_65%)]" aria-hidden="true"></div>
                    <div class="absolute -top-40 -right-20 size-[520px] rounded-full bg-teal/45 blur-[120px]" aria-hidden="true"></div>
                    <div class="absolute -bottom-40 -left-20 size-80 rounded-full bg-amber/15 blur-[100px]" aria-hidden="true"></div>
                    <div class="bg-noise absolute inset-0 opacity-[0.05] mix-blend-overlay" aria-hidden="true"></div>

                    <div class="relative grid gap-12 p-8 sm:p-12 lg:grid-cols-[1.25fr_0.75fr] lg:p-16">
                        <div>
                            <h2 class="font-display text-4xl leading-[1.05] font-extrabold text-balance sm:text-6xl">Siap membahas <span class="text-shine">proyek Anda?</span></h2>
                            <p class="mt-6 max-w-xl text-lg text-white/65">
                                Konsultasi awal gratis dan tanpa kewajiban. Ceritakan kebutuhan Anda, kami balas dalam satu hari kerja dengan pertanyaan lanjutan atau jadwal diskusi.
                            </p>
                            <div class="mt-10 flex flex-wrap gap-3">
                                <a href="mailto:{{ $contactEmail }}?subject={{ rawurlencode('Konsultasi proyek dengan Technorid') }}" class="group inline-flex items-center gap-3 rounded-full bg-teal-bright py-3.5 pr-5 pl-6 font-semibold text-ink shadow-[0_0_40px_-8px] shadow-teal-bright/60 transition hover:bg-white">
                                    <svg viewBox="0 0 20 20" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><rect x="2.5" y="4.5" width="15" height="11" rx="2" /><path d="M3 5.5l7 5.5 7-5.5" /></svg>
                                    {{ $contactEmail }}
                                    <svg viewBox="0 0 20 20" class="size-4 transition group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">{!! $arrowIcon !!}</svg>
                                </a>
                                @if ($whatsappNumber)
                                    <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" rel="noopener" class="rounded-full border border-white/15 px-6 py-3.5 font-semibold transition hover:bg-white/5">
                                        Chat via WhatsApp
                                    </a>
                                @endif
                            </div>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6 backdrop-blur-md">
                            <p class="font-display font-bold">Agar diskusi lebih efektif, sertakan:</p>
                            <ol class="mt-5 space-y-3">
                                @foreach (['Masalah atau tujuan bisnis yang ingin dicapai', 'Siapa pengguna aplikasinya', 'Target waktu peluncuran', 'Kisaran anggaran (jika sudah ada)'] as $item)
                                    <li class="flex items-start gap-3 text-white/75">
                                        <span class="grid size-6 shrink-0 place-items-center rounded-full bg-white/10 text-xs font-bold text-teal-bright">{{ $loop->iteration }}</span>
                                        {{ $item }}
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="relative overflow-hidden border-t border-line bg-mist px-4 pt-16 sm:px-6">
            <div class="mx-auto max-w-6xl">
                <div class="grid gap-10 md:grid-cols-[1.4fr_1fr_1fr]">
                    <div>
                        <a href="#" class="flex items-center gap-3">
                            <span class="size-10 overflow-hidden rounded-full bg-white ring-1 ring-line">
                                <img src="{{ asset('img/logo-mark.png') }}" alt="" width="128" height="128" class="size-full object-contain">
                            </span>
                            <span class="font-display text-lg font-extrabold tracking-tight">Technorid</span>
                        </a>
                        <p class="mt-4 max-w-xs text-sm leading-relaxed text-muted">Software house yang membangun aplikasi web, aplikasi mobile, dan model AI untuk bisnis di Indonesia.</p>
                    </div>
                    <div>
                        <p class="font-display text-sm font-bold">Layanan</p>
                        <ul class="mt-4 space-y-2.5 text-sm text-muted">
                            @foreach ($services as $service)
                                <li><a href="#layanan" class="transition hover:text-ink">{{ $service['title'] }}</a></li>
                            @endforeach
                            <li><a href="#kerja-sama" class="transition hover:text-ink">Perawatan & dukungan</a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="font-display text-sm font-bold">Kontak</p>
                        <ul class="mt-4 space-y-2.5 text-sm text-muted">
                            <li><a href="mailto:{{ $contactEmail }}" class="transition hover:text-ink">{{ $contactEmail }}</a></li>
                            @if ($whatsappNumber)
                                <li><a href="https://wa.me/{{ $whatsappNumber }}" class="transition hover:text-ink">WhatsApp</a></li>
                            @endif
                            <li>Indonesia</li>
                        </ul>
                    </div>
                </div>
                <div class="mt-12 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-6 text-sm text-muted">
                    <p>&copy; {{ date('Y') }} Technorid. Hak cipta dilindungi.</p>
                    <ul class="flex flex-wrap gap-5">
                        @foreach ($navLinks as $href => $label)
                            <li><a href="{{ $href }}" class="transition hover:text-ink">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <p class="pointer-events-none mt-6 -mb-[0.22em] text-center font-display text-[22vw] leading-none font-extrabold tracking-tighter text-ink/[0.04] select-none" aria-hidden="true">technorid</p>
        </footer>

        <a href="#" data-back-to-top aria-label="Kembali ke atas" class="fixed right-5 bottom-20 z-40 grid size-11 translate-y-3 place-items-center rounded-full bg-ink text-white opacity-0 shadow-xl transition pointer-events-none data-visible:pointer-events-auto data-visible:translate-y-0 data-visible:opacity-100 hover:bg-teal">
            <svg viewBox="0 0 20 20" class="size-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 16V4M5 9l5-5 5 5" /></svg>
        </a>
    </body>
</html>
