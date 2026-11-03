{{-- Ilustrasi produk di hero: dashboard web, aplikasi mobile, dan kartu ekstraksi AI --}}
@php
    $sidebarMenu = [
        ['label' => 'Dashboard', 'icon' => '<rect x="3" y="3" width="6" height="6" rx="1.5" /><rect x="11" y="3" width="6" height="6" rx="1.5" /><rect x="3" y="11" width="6" height="6" rx="1.5" /><rect x="11" y="11" width="6" height="6" rx="1.5" />', 'badge' => null],
        ['label' => 'Pesanan', 'icon' => '<path d="M4 5h12l-1.2 7.2a2 2 0 0 1-2 1.8H7.2a2 2 0 0 1-2-1.8z" /><path d="M7 5V4a3 3 0 0 1 6 0v1" />', 'badge' => '12'],
        ['label' => 'Pelanggan', 'icon' => '<circle cx="8" cy="7" r="3" /><path d="M2.5 16c.7-2.8 2.8-4 5.5-4s4.8 1.2 5.5 4M13.5 4.5a2.5 2.5 0 0 1 0 5M15 12c1.5.5 2.3 1.7 2.5 4" />', 'badge' => null],
        ['label' => 'Inventori', 'icon' => '<path d="M3 6.5 10 3l7 3.5v7L10 17l-7-3.5z" /><path d="M3 6.5 10 10l7-3.5M10 10v7" />', 'badge' => null],
        ['label' => 'Laporan', 'icon' => '<path d="M4 16V9M8 16V4M12 16v-5M16 16V7" />', 'badge' => null],
    ];

    $kpis = [
        ['label' => 'Pesanan', 'value' => '1.284', 'delta' => '+12%', 'spark' => '0,16 10,13 20,14 30,9 40,10 50,5 60,3'],
        ['label' => 'Pendapatan', 'value' => 'Rp 482 jt', 'delta' => '+8,4%', 'spark' => '0,15 10,14 20,10 30,12 40,7 50,8 60,4'],
        ['label' => 'Pelanggan baru', 'value' => '326', 'delta' => '+18%', 'spark' => '0,17 10,15 20,15 30,11 40,8 50,6 60,2'],
    ];

    $recentOrders = [
        ['initials' => 'RS', 'name' => 'Rina S.', 'order' => '#1042', 'amount' => 'Rp 850.000', 'status' => 'Lunas', 'color' => 'bg-teal'],
        ['initials' => 'BA', 'name' => 'Budi A.', 'order' => '#1041', 'amount' => 'Rp 1.240.000', 'status' => 'Diproses', 'color' => 'bg-slate'],
        ['initials' => 'DW', 'name' => 'Dewi W.', 'order' => '#1040', 'amount' => 'Rp 320.000', 'status' => 'Dikirim', 'color' => 'bg-[#8a6d3b]'],
    ];

    $statusStyles = [
        'Lunas' => 'bg-teal-bright/15 text-teal-bright',
        'Diproses' => 'bg-amber/15 text-amber',
        'Dikirim' => 'bg-sky-400/15 text-sky-300',
    ];

    $extractedFields = [
        ['label' => 'No. invoice', 'value' => 'INV/2026/0425', 'confidence' => 99],
        ['label' => 'Vendor', 'value' => 'PT Contoh Jaya', 'confidence' => 97],
        ['label' => 'Jatuh tempo', 'value' => '01 Des 2026', 'confidence' => 95],
        ['label' => 'Total', 'value' => 'Rp 12.500.000', 'confidence' => 98],
    ];
@endphp

<div data-reveal style="--reveal-delay: 2" class="relative mx-auto w-full max-w-xl lg:max-w-none" aria-hidden="true">
    {{-- Notifikasi --}}
    <div class="animate-pop absolute -top-7 right-6 z-20 hidden items-center gap-3 rounded-2xl border border-white/10 bg-navy-light/95 py-2.5 pr-4 pl-2.5 shadow-2xl shadow-black/40 backdrop-blur [animation-delay:1.4s] sm:flex">
        <span class="grid size-8 place-items-center rounded-xl bg-teal-bright/15 text-teal-bright">
            <svg viewBox="0 0 20 20" class="size-4" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10.5l4 4 8-9" /></svg>
        </span>
        <div class="text-[11px] leading-tight">
            <p class="font-semibold text-white">Pembayaran diterima</p>
            <p class="mt-0.5 text-white/50">Rp 850.000 · #1042 · baru saja</p>
        </div>
    </div>

    {{-- Jendela browser --}}
    <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-navy/95 shadow-2xl shadow-black/50">
        <div class="flex items-center gap-2 border-b border-white/10 bg-white/[0.02] px-4 py-3">
            <span class="size-2.5 rounded-full bg-[#ff6b5f]/80"></span>
            <span class="size-2.5 rounded-full bg-[#f6c343]/80"></span>
            <span class="size-2.5 rounded-full bg-[#34c759]/80"></span>
            <span class="mx-auto flex h-6 w-full max-w-60 items-center justify-center gap-1.5 rounded-md bg-white/5 text-[11px] text-white/40">
                <svg viewBox="0 0 20 20" class="size-3" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="9" width="10" height="8" rx="1.5" /><path d="M7 9V7a3 3 0 0 1 6 0v2" /></svg>
                app.perusahaan-anda.co.id
            </span>
            <span class="hidden w-[46px] sm:block"></span>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-[136px_1fr]">
            {{-- Sidebar --}}
            <aside class="hidden flex-col border-r border-white/10 p-3 xl:flex">
                <div class="flex items-center gap-2 rounded-lg bg-white/[0.04] p-1.5">
                    <span class="grid size-6 place-items-center rounded-md bg-gradient-to-br from-teal to-teal-bright text-[9px] font-bold text-ink">PA</span>
                    <span class="flex-1 text-[11px] font-semibold">PT Anda</span>
                    <svg viewBox="0 0 20 20" class="size-3 text-white/40" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m6 8 4 4 4-4" /></svg>
                </div>

                <p class="mt-4 mb-1.5 px-2 text-[9px] font-semibold tracking-wider text-white/30 uppercase">Menu</p>
                <div class="space-y-0.5">
                    @foreach ($sidebarMenu as $menuItem)
                        <div @class(['flex items-center gap-2 rounded-lg px-2 py-1.5 text-[11px]', 'bg-white/10 font-semibold text-white' => $loop->first, 'text-white/45' => ! $loop->first])>
                            <svg viewBox="0 0 20 20" @class(['size-3.5 shrink-0', 'text-teal-bright' => $loop->first]) fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">{!! $menuItem['icon'] !!}</svg>
                            <span class="flex-1">{{ $menuItem['label'] }}</span>
                            @if ($menuItem['badge'])
                                <span class="rounded-full bg-teal-bright px-1.5 text-[9px] font-bold text-ink">{{ $menuItem['badge'] }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="mt-auto flex items-center gap-2 border-t border-white/10 pt-3">
                    <span class="grid size-6 place-items-center rounded-full bg-teal text-[9px] font-bold">RS</span>
                    <div class="text-[10px] leading-tight">
                        <p class="font-semibold">Rina S.</p>
                        <p class="text-white/40">Admin</p>
                    </div>
                </div>
            </aside>

            {{-- Konten dashboard --}}
            <div class="p-4 sm:p-5">
                <div class="flex flex-wrap items-end justify-between gap-2">
                    <div>
                        <p class="text-[11px] text-white/40">Selamat pagi, Rina</p>
                        <p class="font-display font-bold">Dashboard operasional</p>
                    </div>
                    <div class="flex items-center gap-1.5 text-[10px]">
                        <span class="flex items-center gap-1 rounded-md border border-white/10 px-2 py-1 text-white/60">
                            <svg viewBox="0 0 20 20" class="size-3" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="4.5" width="14" height="12" rx="2" /><path d="M3 8.5h14M7 3v3M13 3v3" /></svg>
                            7 hari terakhir
                        </span>
                        <span class="flex items-center gap-1 rounded-md bg-teal-bright/15 px-2 py-1 font-medium text-teal-bright">
                            <span class="size-1.5 animate-pulse rounded-full bg-teal-bright"></span>
                            Live
                        </span>
                    </div>
                </div>

                {{-- KPI --}}
                <div class="mt-4 grid grid-cols-3 gap-2.5">
                    @foreach ($kpis as $kpi)
                        <div class="rounded-xl border border-white/10 bg-white/[0.03] p-2.5 sm:p-3">
                            <p class="truncate text-[10px] text-white/45">{{ $kpi['label'] }}</p>
                            <p class="mt-0.5 truncate font-display text-sm font-bold sm:text-lg">{{ $kpi['value'] }}</p>
                            <div class="mt-1.5 flex items-center justify-between gap-1">
                                <span class="flex items-center gap-0.5 rounded bg-teal-bright/10 px-1 text-[9px] font-semibold text-teal-bright">
                                    <svg viewBox="0 0 20 20" class="size-2.5" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M10 15V5M5 10l5-5 5 5" /></svg>
                                    {{ $kpi['delta'] }}
                                </span>
                                <svg viewBox="0 0 60 20" class="hidden h-4 w-12 sm:block" fill="none"><polyline points="{{ $kpi['spark'] }}" stroke="#5cc8c0" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Grafik pendapatan --}}
                <div class="mt-3 rounded-xl border border-white/10 bg-white/[0.03] p-3 sm:p-4">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <p class="text-[10px] text-white/45">Pendapatan mingguan</p>
                            <p class="font-display text-base font-bold">Rp 482,6 jt <span class="ml-1 text-[10px] font-semibold text-teal-bright">+8,4%</span></p>
                        </div>
                        <div class="flex items-center gap-3 text-[9px] text-white/50">
                            <span class="flex items-center gap-1"><span class="h-0.5 w-3 rounded bg-teal-bright"></span>Minggu ini</span>
                            <span class="flex items-center gap-1"><span class="h-0.5 w-3 rounded border-t border-dashed border-amber"></span>Minggu lalu</span>
                        </div>
                    </div>

                    <div class="relative mt-3">
                        <svg viewBox="0 0 420 160" class="h-28 w-full sm:h-36" preserveAspectRatio="none" fill="none">
                            <defs>
                                <linearGradient id="hero-chart-fill" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0" stop-color="#5cc8c0" stop-opacity="0.3" />
                                    <stop offset="1" stop-color="#5cc8c0" stop-opacity="0" />
                                </linearGradient>
                            </defs>
                            @foreach ([40, 80, 120] as $gridLine)
                                <path d="M0 {{ $gridLine }}H420" stroke="white" stroke-opacity="0.06" stroke-dasharray="3 4" />
                            @endforeach
                            <path d="M280 0V160" stroke="white" stroke-opacity="0.15" stroke-dasharray="3 3" />
                            <path d="M0 120 C35 112 35 96 70 98 S105 70 140 76 S175 52 210 58 S245 30 280 44 S315 26 350 22 S385 14 420 10 V160 H0Z" fill="url(#hero-chart-fill)" />
                            <path d="M0 132 C35 128 35 120 70 122 S105 108 140 112 S175 100 210 104 S245 92 280 96 S315 86 350 88 S385 80 420 78" stroke="#f2b84b" stroke-width="1.8" stroke-dasharray="5 5" vector-effect="non-scaling-stroke" />
                            <path class="animate-draw [animation-delay:600ms]" pathLength="1" d="M0 120 C35 112 35 96 70 98 S105 70 140 76 S175 52 210 58 S245 30 280 44 S315 26 350 22 S385 14 420 10" stroke="#5cc8c0" stroke-width="2.5" stroke-linecap="round" />
                        </svg>

                        {{-- Titik & tooltip pada hari Jumat --}}
                        <span class="absolute top-[27.5%] left-[66.67%] size-2.5 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-navy bg-teal-bright ring-4 ring-teal-bright/20"></span>
                        <div class="absolute top-[27.5%] left-[66.67%] -translate-x-1/2 -translate-y-[calc(100%+12px)] rounded-lg bg-white px-2.5 py-1.5 text-[10px] whitespace-nowrap text-ink shadow-lg">
                            <p class="text-muted">Jumat</p>
                            <p class="font-bold">Rp 78,4 jt</p>
                        </div>

                        <div class="mt-1.5 flex justify-between text-[9px] text-white/35">
                            @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $day)
                                <span @class(['font-semibold text-white/70' => $day === 'Jum'])>{{ $day }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Pesanan terbaru --}}
                <div class="mt-3 rounded-xl border border-white/10 bg-white/[0.03] p-3">
                    <div class="flex items-center justify-between">
                        <p class="text-[11px] font-semibold">Pesanan terbaru</p>
                        <span class="text-[10px] text-teal-bright">Lihat semua</span>
                    </div>
                    <div class="mt-2 divide-y divide-white/5">
                        @foreach ($recentOrders as $order)
                            <div class="flex items-center gap-2.5 py-2 text-[10px]">
                                <span class="grid size-6 shrink-0 place-items-center rounded-full {{ $order['color'] }} text-[9px] font-bold">{{ $order['initials'] }}</span>
                                <div class="min-w-0 flex-1 leading-tight">
                                    <p class="truncate font-semibold">{{ $order['name'] }}</p>
                                    <p class="font-mono text-white/40">{{ $order['order'] }}</p>
                                </div>
                                <span class="font-semibold">{{ $order['amount'] }}</span>
                                <span class="w-14 rounded-full py-0.5 text-center font-medium {{ $statusStyles[$order['status']] }}">{{ $order['status'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Aplikasi mobile --}}
    <div class="animate-float absolute -right-3 -bottom-32 z-10 hidden w-44 rounded-[2rem] border-[5px] border-navy-light bg-ink p-2.5 shadow-2xl shadow-black/60 sm:block xl:-right-12">
        <div class="flex items-center justify-between px-1.5 text-[8px] font-semibold text-white/70">
            <span>09:41</span>
            <span class="h-3.5 w-12 rounded-full bg-navy-light"></span>
            <span class="flex items-center gap-0.5">
                <svg viewBox="0 0 16 12" class="h-2 w-2.5" fill="currentColor"><rect x="0" y="8" width="3" height="4" rx="0.5" /><rect x="4.3" y="5" width="3" height="7" rx="0.5" /><rect x="8.6" y="2" width="3" height="10" rx="0.5" /><rect x="13" y="0" width="3" height="12" rx="0.5" opacity=".4" /></svg>
                <span class="h-2 w-3.5 rounded-[2px] border border-current p-px"><span class="block h-full w-3/4 rounded-[1px] bg-current"></span></span>
            </span>
        </div>

        <div class="mt-2.5 flex items-center justify-between px-1">
            <div class="leading-tight">
                <p class="text-[8px] text-white/45">Selamat datang</p>
                <p class="text-[11px] font-bold">Halo, Rina</p>
            </div>
            <span class="grid size-6 place-items-center rounded-full bg-teal text-[8px] font-bold">RS</span>
        </div>

        <div class="relative mt-2.5 overflow-hidden rounded-2xl bg-gradient-to-br from-teal to-teal-bright p-3">
            <span class="absolute -top-6 -right-6 size-16 rounded-full bg-white/15"></span>
            <p class="text-[9px] text-white/80">Poin Anda</p>
            <p class="font-display text-xl leading-tight font-bold">2.450</p>
            <div class="mt-2 h-1 overflow-hidden rounded-full bg-ink/20"><div class="h-full w-[72%] rounded-full bg-white"></div></div>
            <p class="mt-1 text-[8px] text-white/85">550 poin lagi ke level Gold</p>
        </div>

        <div class="mt-2.5 grid grid-cols-4 gap-1 text-center text-[8px] text-white/60">
            @foreach ([
                'Pesan' => '<path d="M4 5h12l-1.2 7.2a2 2 0 0 1-2 1.8H7.2a2 2 0 0 1-2-1.8z" />',
                'Riwayat' => '<circle cx="10" cy="10" r="7" /><path d="M10 6v4l2.5 2" />',
                'Promo' => '<path d="M10.5 3H16v5.5l-7 7-5.5-5.5z" /><circle cx="13" cy="6" r="1" />',
                'Akun' => '<circle cx="10" cy="7" r="3" /><path d="M4 17c.8-3 3.2-4.5 6-4.5s5.2 1.5 6 4.5" />',
            ] as $action => $icon)
                <div>
                    <span class="mx-auto grid size-7 place-items-center rounded-xl bg-white/5 text-teal-bright">
                        <svg viewBox="0 0 20 20" class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $icon !!}</svg>
                    </span>
                    <span class="mt-1 block">{{ $action }}</span>
                </div>
            @endforeach
        </div>

        <div class="mt-2.5 flex items-center gap-2 rounded-xl bg-amber/15 p-2">
            <span class="grid size-6 shrink-0 place-items-center rounded-lg bg-amber text-[9px] font-extrabold text-ink">%</span>
            <div class="leading-tight">
                <p class="text-[9px] font-semibold text-amber">Diskon 20%</p>
                <p class="text-[8px] text-white/50">Berlaku sampai Minggu</p>
            </div>
        </div>

        <div class="mt-2.5 flex items-center justify-around border-t border-white/10 pt-2 text-white/35">
            @foreach (['<path d="M3 9.5 10 4l7 5.5V16a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z" />', '<circle cx="9" cy="9" r="5" /><path d="m13 13 3.5 3.5" />', '<path d="M4 5h12l-1.2 7.2a2 2 0 0 1-2 1.8H7.2a2 2 0 0 1-2-1.8z" />', '<circle cx="10" cy="7" r="3" /><path d="M4 17c.8-3 3.2-4.5 6-4.5s5.2 1.5 6 4.5" />'] as $tabIcon)
                <svg viewBox="0 0 20 20" @class(['size-3.5', 'text-teal-bright' => $loop->first]) fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $tabIcon !!}</svg>
            @endforeach
        </div>
    </div>

    {{-- Kartu ekstraksi AI --}}
    <div class="animate-float absolute -bottom-36 -left-3 z-10 hidden w-60 rounded-2xl border border-white/60 bg-white p-3.5 text-ink shadow-2xl shadow-black/40 [animation-delay:-3s] sm:block xl:-left-14">
        <div class="flex items-center gap-2.5">
            <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-[#fdecea] text-[8px] font-bold text-[#d64545]">PDF</span>
            <div class="min-w-0 flex-1 leading-tight">
                <p class="truncate text-xs font-semibold">invoice-0425.pdf</p>
                <p class="flex items-center gap-1 text-[10px] text-teal">
                    <svg viewBox="0 0 20 20" class="size-3" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10.5l4 4 8-9" /></svg>
                    Diekstrak dalam 0,4 detik
                </p>
            </div>
            <span class="rounded-full bg-teal-soft px-2 py-0.5 text-[10px] font-semibold text-teal">AI</span>
        </div>

        <dl class="mt-3 space-y-2 border-t border-line pt-3 text-[10px]">
            @foreach ($extractedFields as $field)
                <div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">{{ $field['label'] }}</dt>
                        <dd class="font-semibold">{{ $field['value'] }}</dd>
                    </div>
                    <div class="mt-1 flex items-center gap-2">
                        <div class="h-1 flex-1 overflow-hidden rounded-full bg-mist"><div class="h-full rounded-full bg-teal" style="width: {{ $field['confidence'] }}%"></div></div>
                        <span class="w-7 text-right text-[9px] text-muted">{{ $field['confidence'] }}%</span>
                    </div>
                </div>
            @endforeach
        </dl>

        <div class="mt-3 flex items-center justify-between rounded-lg bg-ink px-3 py-2 text-[10px] font-semibold text-white">
            Kirim ke sistem akuntansi
            <svg viewBox="0 0 20 20" class="size-3" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5" /></svg>
        </div>
    </div>
</div>
