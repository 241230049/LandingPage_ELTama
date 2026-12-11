<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Halaman Beranda utama eL Tama.
     */
    public function index(): View
    {
        return view('home', $this->sharedData());
    }

    /**
     * Halaman Tentang Kami.
     */
    public function about(): View
    {
        return view('pages.about', $this->sharedData([
            'pageTitle' => 'Tentang Kami — eL Tama',
            'pageDescription' => 'Kenali lebih dekat eL Tama Coffee Shop di Jalan Raya, Sengkubang, Kec. Mempawah Hilir, Kab. Mempawah, Kalimantan Barat 78919.',
        ]));
    }

    /**
     * Halaman Keunggulan Tempat & Testimoni.
     */
    public function features(): View
    {
        return view('pages.features', $this->sharedData([
            'pageTitle' => 'Keunggulan Tempat — eL Tama',
            'pageDescription' => 'Suasana hangat, Wi-Fi, stopkontak, dan fasilitas nyaman di eL Tama Mempawah.',
        ]));
    }

    /**
     * Halaman Menu Favorit.
     */
    public function menu(): View
    {
        return view('pages.menu', $this->sharedData([
            'pageTitle' => 'Menu Favorit — eL Tama',
            'pageDescription' => 'Daftar menu kopi susu, americano, caramel latte, dan minuman favorit eL Tama dengan harga Rupiah.',
        ]));
    }

    /**
     * Halaman Galeri Suasana.
     */
    public function gallery(): View
    {
        return view('pages.gallery', $this->sharedData([
            'pageTitle' => 'Galeri Suasana — eL Tama',
            'pageDescription' => 'Lihat suasana bar seduh dan sudut duduk hangat di eL Tama Mempawah.',
        ]));
    }

    /**
     * Halaman Reservasi WhatsApp.
     */
    public function reservation(): View
    {
        return view('pages.reservation', $this->sharedData([
            'pageTitle' => 'Reservasi Meja — eL Tama',
            'pageDescription' => 'Pesan meja di eL Tama dengan mudah melalui pesan WhatsApp otomatis.',
        ]));
    }

    /**
     * Halaman Lokasi & Jam Buka.
     */
    public function location(): View
    {
        return view('pages.location', $this->sharedData([
            'pageTitle' => 'Lokasi & Jam Buka — eL Tama',
            'pageDescription' => 'Alamat eL Tama di Jalan Raya, Sengkubang, Kec. Mempawah Hilir, Kab. Mempawah, Kalimantan Barat 78919. Buka setiap hari pukul 09.00 - 23.00 WIB.',
        ]));
    }

    /**
     * Mengumpulkan data terpusat dari config/eltama.php untuk setiap halaman.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function sharedData(array $overrides = []): array
    {
        $eltama = config('eltama');

        return array_merge([
            'business' => $eltama['business'],
            'seo' => $eltama['seo'],
            'hero' => $eltama['hero'],
            'about' => $eltama['about'],
            'features' => $eltama['features'],
            'menu' => $eltama['menu'],
            'gallery' => $eltama['gallery'],
            'testimonials' => $eltama['testimonials'],
            'reservation' => $eltama['reservation'],
        ], $overrides);
    }
}
