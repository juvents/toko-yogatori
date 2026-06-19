<?php

/**
 * Konfigurasi Hero Section
 * 
 * Untuk mengubah background image, update value 'background_image'
 * 
 * Opsi:
 * 1. URL eksternal (mis: https://example.com/image.jpg)
 * 2. Path lokal (mis: /storage/hero/toraja.jpg)
 */

return [
    'hero' => [
        // URL gambar background hero section
        // Ganti dengan URL atau path gambar Anda
        'background_image' => env('HERO_BACKGROUND_IMAGE', 
            '/Tongkonan.jpg'
        ),
        
        // Overlay opacity (0-1)
        'overlay_opacity' => 0.42,
        
        // Deskripsi dan instruksi
        'instructions' => [
            'Untuk mengubah gambar background:',
            '1. Update nilai HERO_BACKGROUND_IMAGE di .env',
            '2. Atau upload gambar ke storage/hero/ dan gunakan path-nya',
            '3. Contoh path lokal: /storage/hero/nama-gambar.jpg',
            '',
            'Rekomendasi ukuran gambar: 1600x900 px atau lebih',
            'Format: JPG, PNG, WebP',
        ]
    ]
];
