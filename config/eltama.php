<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Informasi Bisnis eL Tama
    |--------------------------------------------------------------------------
    | Ubah data di bawah ini jika ada perubahan alamat, jam buka, nomor
    | WhatsApp, atau akun media sosial tanpa perlu menyentuh kode tampilan.
    */
    'business' => [
        'name' => 'eLTama',
        'category' => 'Coffee Shop',
        'address' => 'Jalan Raya, Sengkubang, Kec. Mempawah Hilir',
        'region' => 'Kab. Mempawah, Kalimantan Barat 78919',
        'full_address' => 'Jalan Raya, Sengkubang, Kec. Mempawah Hilir, Kab. Mempawah, Kalimantan Barat 78919',
        'coordinates' => '0.421859, 108.946733',
        'hours' => '09.00 - 23.00',
        'hours_unit' => 'WIB',
        'hours_note' => 'Buka setiap hari',
        'whatsapp_display' => '0813-5005-6164',
        'whatsapp_number' => '6281350056164',
        'instagram_handle' => 'eltama_coffee',
        'instagram_url' => 'https://www.instagram.com/eltama_coffee/',
        'maps_embed_url' => 'https://www.google.com/maps?q=0.421859,108.946733&z=17&output=embed',
        'maps_link' => 'https://maps.app.goo.gl/JUnvw7GcfLQZDHX6A',
    ],

    /*
    |--------------------------------------------------------------------------
    | Pengaturan SEO Dasar
    |--------------------------------------------------------------------------
    */
    'seo' => [
        'title' => 'eLTama — Coffee Shop di Sengkubang, Mempawah Hilir, Kab. Mempawah',
        'description' => 'eLTama adalah kedai kopi di Jalan Raya, Sengkubang, Kec. Mempawah Hilir, Kab. Mempawah, Kalimantan Barat 78919. Buka setiap hari pukul 09.00 - 23.00 WIB.',
        'og_image' => '/images/hero/eltama-hero.jpg',
    ],

    /*
    |--------------------------------------------------------------------------
    | Bagian Hero
    |--------------------------------------------------------------------------
    | Sesuai arahan, hero hanya menampilkan nama "eL Tama" tanpa slogan,
    | disertai tombol "Reservasi Sekarang" dan "Lihat Menu".
    */
    'hero' => [
        'title' => 'eL Tama',
        'primary_cta' => 'Reservasi Sekarang',
        'secondary_cta' => 'Lihat Menu',
        'image' => '/images/hero/eltama-hero.jpg',
        'image_alt' => 'Sajian kopi susu dingin dan espresso hangat di eL Tama, Sengkubang, Mempawah Hilir, Kab. Mempawah',
    ],

    /*
    |--------------------------------------------------------------------------
    | Tentang Kami
    |--------------------------------------------------------------------------
    */
    'about' => [
        'eyebrow' => 'Tentang Kami',
        'title' => 'Kedai kopi hangat untuk singgah setiap hari.',
        'paragraphs' => [
            'eL Tama hadir di Jalan Raya, Sengkubang, Kec. Mempawah Hilir, Kabupaten Mempawah sebagai tempat singgah yang sederhana, rapi, dan ramah bagi siapa saja—mulai dari penikmat kopi pagi hingga teman berbincang sampai malam.',
            'Kami meracik kopi susu harian dan minuman non-kopi dengan takaran yang konsisten, harga bersahabat, serta ruang duduk yang nyaman agar Anda betah berlama-lama.',
        ],
        'highlights' => [
            [
                'label' => 'Jam Buka',
                'value' => '09.00 - 23.00 WIB',
            ],
            [
                'label' => 'Lokasi',
                'value' => 'Sengkubang, Mempawah Hilir',
            ],
            [
                'label' => 'Suasana',
                'value' => 'Minimalis & Nyaman',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Keunggulan Tempat (Suasana & Fasilitas)
    |--------------------------------------------------------------------------
    */
    'features' => [
        [
            'icon' => 'coffee',
            'title' => 'Racikan Harian Konsisten',
            'description' => 'Kopi susu dan seduhan pilihan disiapkan segar setiap hari dengan rasa yang seimbang dan ramah di lidah.',
        ],
        [
            'icon' => 'sofa',
            'title' => 'Ruang Sederhana & Tenang',
            'description' => 'Tata ruang minimalis bernuansa cokelat hangat dan krem yang pas untuk santai maupun diskusi ringan.',
        ],
        [
            'icon' => 'wifi',
            'title' => 'Wi-Fi & Stopkontak Tersedia',
            'description' => 'Mendukung aktivitas kerja, kuliah, atau mengerjakan tugas dengan nyaman hingga pukul 23.00 WIB.',
        ],
        [
            'icon' => 'map-pin',
            'title' => 'Mudah Dijangkau',
            'description' => 'Berada tepat di Jalan Raya, Sengkubang, Kec. Mempawah Hilir, Kab. Mempawah dengan area singgah yang praktis.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Menu Favorit (Harga dalam Rupiah)
    |--------------------------------------------------------------------------
    | Tambahkan, ubah, atau hapus item menu di bawah ini sesuai ketersediaan.
    */
    'menu' => [
        [
            'name' => 'Bestari Coffee',
            'category' => 'Signature',
            'price' => 20000,
            'description' => 'Perpaduan espresso house blend, susu segar creamy.',
            'image' => '/images/menu/Bestari-Coffee.jpg',
            'is_favorite' => true,
        ],
        [
            'name' => 'Lemon Rock',
            'category' => 'Americano Series',
            'price' => 23000,
            'description' => 'A refreshing combination of citrus and coffee, served to brighten your day.',
            'image' => '/images/menu/Lemon-Rock.jpg',
            'is_favorite' => true,
        ],
        [
            'name' => 'Caramel Latte',
            'category' => 'Kopi Susu',
            'price' => 22000,
            'description' => 'Espresso lembut berpadu susu steamed dan saus karamel manis gurih.',
            'image' => '/images/menu/caramel-latte.jpg',
            'is_favorite' => true,
        ],
        [
            'name' => 'Cokelat Klasik',
            'category' => 'Non-Kopi',
            'price' => 20000,
            'description' => 'Minuman cokelat pekat dengan tekstur halus, cocok dinikmati hangat maupun dingin.',
            'image' => '/images/menu/cokelat-klasik.jpg',
            'is_favorite' => false,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Galeri Suasana
    |--------------------------------------------------------------------------
    */
    'gallery' => [
        [
            'title' => 'Behind Every Cup',
            'caption' => 'A welcoming coffee bar where every cup is prepared with care, served in a warm and comfortable atmosphere..',
            'image' => '/images/gallery/bar-seduh.jpg',
        ],
        [
            'title' => "Nature's Corner",
            'caption' => 'A cozy corner with natural wooden textures and soft daylight. The perfect spot to slow down, have a conversation, and enjoy the moment.',
            'image' => '/images/gallery/sudut-duduk.jpg',
        ],
        [
            'title' => 'Sajian Kopi Susu Harian',

            'caption' => 'Disajikan segar sepanjang hari dari pukul 09.00 hingga 23.00 WIB.',
            'image' => '/images/hero/eltama-hero.jpg',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Testimoni Pengunjung
    |--------------------------------------------------------------------------
    | PENTING: Data di bawah ini adalah TEKS CONTOH.
    | Silakan ganti nama, peran, dan ulasan dengan testimoni asli pelanggan eL Tama.
    */
    'testimonials' => [
        [
            'name' => 'Rizky Pratama [Contoh — Ganti]',
            'role' => 'Pengunjung Rutin, Mempawah',
            'quote' => 'Contoh ulasan: Tempatnya bersih dan tenang, kopi susunya pas tidak kemanisan. Enak buat singgah sore sepulang kerja.',
            'is_sample' => true,
        ],
        [
            'name' => 'Nadia Putri [Contoh — Ganti]',
            'role' => 'Mahasiswa',
            'quote' => 'Contoh ulasan: Wi-Fi lancar, colokan gampang dicari, dan buka sampai malam. Nyaman banget buat nugas bareng teman.',
            'is_sample' => true,
        ],
        [
            'name' => 'Hendra Wijaya [Contoh — Ganti]',
            'role' => 'Pelanggan Akhir Pekan',
            'quote' => 'Contoh ulasan: Lokasinya strategis di Jalan Raya, Sengkubang, Kec. Mempawah Hilir. Reservasi meja lewat WhatsApp juga cepat direspons.',
            'is_sample' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Reservasi WhatsApp
    |--------------------------------------------------------------------------
    */
    'reservation' => [
        'title' => 'Reservasi Tempat Lebih Mudah',
        'subtitle' => 'Ingin datang bersama teman, keluarga, atau butuh meja kerja? Lengkapi data singkat berikut untuk mengirim pesan reservasi otomatis ke WhatsApp eL Tama.',
        'button_label' => 'Kirim Reservasi via WhatsApp',
        'quick_whatsapp_label' => 'Chat WhatsApp Langsung',
    ],
];
