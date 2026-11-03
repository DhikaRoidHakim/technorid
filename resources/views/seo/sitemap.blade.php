{{-- Deklarasi XML sengaja ditambahkan di route (routes/web.php), bukan di sini: Blade membiarkan tag pembuka PHP pendek apa adanya, dan server dengan short_open_tag=On akan gagal mem-parse-nya. --}}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ route('home') }}</loc>
        <lastmod>{{ date('Y-m-d', filemtime(resource_path('views/landing.blade.php'))) }}</lastmod>
    </url>
</urlset>
