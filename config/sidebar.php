<?php

return [
    [
        'title' => 'Beranda',
        'icon' => 'home',
        'route-name' => 'home',
        'is-active' => 'home',
        'description' => 'Untuk melihat ringkasan aplikasi.',
        'roles' => ['developer', 'superadmin', 'admin', 'user'],
    ],

    [
        'title' => 'Master Data',
        'description' => 'Mengelola data utama aplikasi.',
        'icon' => 'database',
        'route-name' => 'admin.category.index',
        'is-active' => 'admin.*',
        'roles' => ['developer', 'superadmin', 'admin'],
        'sub-menus' => [
            [
                'title' => 'Kategori Produk',
                'description' => 'Mengelola kategori produk.',
                'route-name' => 'admin.category.index',
                'is-active' => 'admin.category*',
            ],
            [
                'title' => 'Daftar Produk',
                'description' => 'Mengelola katalog produk.',
                'route-name' => 'admin.product.index',
                'is-active' => 'admin.product*',
            ],
            [
                'title' => 'Manajemen Pengguna',
                'description' => 'Mengelola pengguna aplikasi.',
                'route-name' => 'admin.user.index',
                'is-active' => 'admin.user*',
            ],
        ],
    ],

    [
        'title' => 'Pengaturan',
        'description' => 'Menampilkan pengaturan aplikasi.',
        'icon' => 'cog',
        'route-name' => 'setting.profile.index',
        'is-active' => 'setting*',
        'roles' => ['developer', 'superadmin', 'admin', 'user'],
        'sub-menus' => [
            [
                'title' => 'Profil',
                'description' => 'Melihat pengaturan profil.',
                'route-name' => 'setting.profile.index',
                'is-active' => 'setting.profile*',
            ],
            [
                'title' => 'Akun',
                'description' => 'Melihat pengaturan akun.',
                'route-name' => 'setting.account.index',
                'is-active' => 'setting.account*',
            ],
            [
                'title' => 'Informasi Toko',
                'description' => 'Mengelola informasi & QRIS toko.',
                'route-name' => 'admin.setting.store.index',
                'is-active' => 'admin.setting.store*',
                'roles' => ['developer', 'superadmin', 'admin'],
            ],
        ],
    ],
];
