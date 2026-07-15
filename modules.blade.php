<?php
use_module(['berita' => ['guide' => 'https://youtu.be/6FhshcVK1Uk']]);
use_module(['galeri' => true]);
use_module(['berita' => ['guide' => 'https://youtu.be/6FhshcVK1Uk']]);
use_module(['layanan' => ['web' => ['index' => false]], 'download' => ['web' => ['auto_query' => true]]]);
use_module(['faq' => true]);
add_module([
    'position' => 10,
    'name' => 'tim-medis',
    'title' => 'Tim Medis',
    'description' => 'Menu Untuk Mengelola Link Terkait',
    'parent' => false,
    'icon' => 'fa-link',
    'route' => ['index', 'create', 'show', 'update', 'delete'],
    'datatable' => [
        'custom_column' => false,
        'data_title' => 'Nama',
    ],
    'form' => [
        'unique_title' => false,
        'post_parent' => false,
        'thumbnail' => true,
        'editor' => true,
        'category' => true,
        'tag' => false,
        'looping_name' => 'Jadwal',
        'looping_data' => [
            ['Hari', 'text'],
            ['Jam', 'text'],
            ['Tempat', 'text'],
        ],
        'custom_field' => [
            ['Info Tim Medis', 'break'],
            ['No HP', 'phone'],
            ['Email', 'email'],
            ['Hari Praktek', 'text'],
            ['Jam Praktek', 'text'],
        ],
    ],
    'web' => [
        'api' => true,
        'archive' => false,
        'index' => true,
        'detail' => true,
        'history' => false,
        'auto_query' => false,
        'sortable' => false,
    ],
    'public' => true,
    'cache' => false,
    'active' => true,
]);

add_module([
    'position' => 10,
    'name' => 'article',
    'title' => 'Artikel',
    'description' => 'Menu Untuk Mengelola Artikel',
    'parent' => false,
    'icon' => 'fa-link',
    'route' => ['index', 'create', 'show', 'update', 'delete'],
    'datatable' => [
        'custom_column' => false,
        'data_title' => 'Judul Artikel',
    ],
    'form' => [
        'unique_title' => false,
        'post_parent' => false,
        'thumbnail' => true,
        'editor' => true,
        'category' => true,
        'tag' => false,
        'looping_name' => 'Jadwal',
        'looping_data' => false,
        'custom_field' => false,
    ],
    'web' => [
        'api' => true,
        'archive' => false,
        'index' => true,
        'detail' => true,
        'history' => false,
        'auto_query' => false,
        'sortable' => false,
    ],
    'public' => true,
    'cache' => false,
    'active' => true,
]);
add_module([
    'position' => 10,
    'name' => 'wbs',
    'title' => 'Laporan',
    'description' => 'Menu Untuk Mengelola WBS',
    'parent' => false,
    'icon' => 'fa-comments',
    'route' => ['index', 'show', 'update', 'delete'],
    'datatable' => [
        'custom_column' => ['Nama Pelapor', 'Kontak', 'Uraian Laporan', 'Bukti', 'Status Laporan', 'Isi Tanggapan'],
        'data_title' => 'Kode Tiket',
    ],
    'form' => [
        'unique_title' => false,
        'editable_title' => false,
        'post_parent' => false,
        'thumbnail' => false,
        'editor' => false,
        'category' => true,
        'tag' => false,
        'looping_name' => false,
        'looping_data' => false,
        'custom_field' => [
            ['Nama Pelapor', 'text'],
            ['Kontak', 'text'],
            ['Uraian Laporan', 'textarea'],
            ['Bukti', 'file'],
            ['Status Laporan', ['Baru', 'Proses', 'Selesai']],
            ['Tanggapan', 'break'],
            ['Isi Tanggapan', 'textarea'],
        ],
    ],
    'web' => [
        'api' => true,
        'archive' => false,
        'index' => true,
        'detail' => false,
        'history' => false,
        'auto_query' => false,
        'sortable' => false,
    ],
    'public' => true,
    'cache' => false,
    'active' => true,
]);
// add_route('public', [
//     'path' => 'https://wbs.leazycms.test',
//     'method' => ['get', 'post'],
//     'name' => 'cctv.bengkalis.hone',
//     'function' => 'index',
//     'controller' => App\Http\Controllers\CctvController::class
// ]);
// add_route('admin', [
//     'path' => 'wbs',
//     'title' => 'WBS',
//     'icon'=> 'fa-user',
//     'show_in_sidebar'=>true,
//     'method' => ['get', 'post'],
//     'name' => 'admin.wbs',
//     'function' => 'admin',
//     'controller' => App\Http\Controllers\CctvController::class
// ]);