<?php

it('renders all public pages successfully', function (string $uri) {
    $this->get($uri)->assertOk();
})->with([
    'beranda' => '/',
    'tentang kami' => '/tentang',
    'keunggulan' => '/keunggulan',
    'menu' => '/menu',
    'galeri' => '/galeri',
    'reservasi' => '/reservasi',
    'lokasi' => '/lokasi',
]);

it('displays hero, seo metadata, and contact links on homepage', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('eL Tama')
        ->assertSee('Reservasi Sekarang')
        ->assertSee('Lihat Menu')
        ->assertSee('property="og:title"', false)
        ->assertSee('name="description"', false)
        ->assertSee('https://wa.me/6281350056164', false)
        ->assertSee('@eltama_coffe');
});

it('displays about page and clearly marked sample testimonials', function () {
    $this->get('/tentang')
        ->assertOk()
        ->assertSee('Tentang Kami')
        ->assertSee('Jalan Raya, Sengkubang, Kec. Mempawah Hilir')
        ->assertSee('Contoh Testimoni');
});

it('displays features page with facilities and testimonials', function () {
    $this->get('/keunggulan')
        ->assertOk()
        ->assertSee('Keunggulan Tempat')
        ->assertSee('Wi-Fi &amp; Stopkontak Tersedia', false)
        ->assertSee('Contoh Testimoni');
});

it('displays menu page with rupiah prices and category filters', function () {
    $this->get('/menu')
        ->assertOk()
        ->assertSee('Kopi Susu eL Tama')
        ->assertSee('Rp 18.000')
        ->assertSee('Rp 15.000')
        ->assertSee('data-menu-filter="all"', false);
});

it('displays gallery page with ambiance photos', function () {
    $this->get('/galeri')
        ->assertOk()
        ->assertSee('Bar Seduh Minimalis')
        ->assertSee('Sudut Duduk Kayu Hangat');
});

it('displays reservation page with whatsapp form fields', function () {
    $this->get('/reservasi')
        ->assertOk()
        ->assertSee('id="reservation-form"', false)
        ->assertSee('id="res-name"', false)
        ->assertSee('id="res-date"', false)
        ->assertSee('id="res-time"', false)
        ->assertSee('id="res-guests"', false)
        ->assertSee('https://wa.me/6281350056164', false);
});

it('displays location page with exact address, hours, and coordinates', function () {
    $this->get('/lokasi')
        ->assertOk()
        ->assertSee('Jalan Raya, Sengkubang, Kec. Mempawah Hilir')
        ->assertSee('Kab. Mempawah, Kalimantan Barat 78919')
        ->assertSee('09.00 - 23.00')
        ->assertSee('0.421859, 108.946733')
        ->assertSee('https://maps.app.goo.gl/JUnvw7GcfLQZDHX6A', false)
        ->assertSee('https://www.google.com/maps?q=0.421859,108.946733&z=17&output=embed');
});

it('ensures all configured image files exist in public directory', function () {
    $config = config('eltama');

    $paths = array_merge(
        [$config['seo']['og_image'], $config['hero']['image']],
        array_column($config['menu'], 'image'),
        array_column($config['gallery'], 'image'),
    );

    foreach ($paths as $relativePath) {
        $fullPath = public_path(ltrim($relativePath, '/'));
        expect(file_exists($fullPath))->toBeTrue("File gambar tidak ditemukan: {$fullPath}");
    }
});
