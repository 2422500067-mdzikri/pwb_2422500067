<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'dashboard';
$route['404_override'] = 'errors/page_missing';
$route['translate_uri_dashes'] = FALSE;

// BIAR BISA BUKA TOKO PAKE / ATAU /dashboard ATAU /home
$route['dashboard'] = 'dashboard/index';
$route['home'] = 'dashboard/index';

// ADMIN ROUTE YANG BENER - SESUAI FILE KAMU SEKARANG
$route['administrator/produk'] = 'administrator/produk/index';
$route['administrator/produk/tambah'] = 'administrator/produk/tambah';
$route['administrator/produk/ubah/(:num)'] = 'administrator/produk/ubah/$1';
$route['administrator/produk/hapus/(:num)'] = 'administrator/produk/hapus/$1';

$route['administrator/kategori'] = 'administrator/kategori/index';
$route['administrator/kategori/tambah'] = 'administrator/kategori/tambah';
$route['administrator/kategori/ubah/(:num)'] = 'administrator/kategori/ubah/$1';
$route['administrator/kategori/hapus/(:num)'] = 'administrator/kategori/hapus/$1';

// ROUTE EKSPEDISI 067
$route['administrator/Ekspedisi'] = 'administrator/Ekspedisi2422500067_controller';
$route['administrator/Ekspedisi/tambah'] = 'administrator/Ekspedisi2422500067_controller/tambah';
$route['administrator/Ekspedisi/ubah/(:any)'] = 'administrator/Ekspedisi2422500067_controller/ubah/$1';
$route['administrator/Ekspedisi/hapus/(:any)'] = 'administrator/Ekspedisi2422500067_controller/hapus/$1';

// INI ROUTE UTAMA - BIAR /admin TANPA index.php & GAK 404
$route['admin'] = 'administrator/admin_dashboard_controller';
$route['admin/login'] = 'administrator/admin_auth_controller';
$route['admin/logout'] = 'administrator/admin_auth_controller/logout';

// INI FIX LOGOUT - KARENA TEMPLATE KAMU MASIH MANGGIL administrator/login/logout
$route['administrator/login'] = 'administrator/admin_auth_controller';
$route['administrator/login/logout'] = 'administrator/admin_auth_controller/logout';
$route['administrator/admin_auth_controller'] = 'administrator/admin_auth_controller';
$route['administrator/admin_auth_controller/logout'] = 'administrator/admin_auth_controller/logout';

#pelanggan
$route['login'] = 'pelanggan_controller/login';
$route['register'] = 'pelanggan_controller/register';
$route['logout'] = 'pelanggan_controller/logout';
$route['profil'] = 'pelanggan_controller/profil';

#ecom
$route['produk'] = 'produk_controller/detail';
$route['produk/(:num)'] = 'produk_controller/detail/$1';

#Keranjang
$route['keranjang'] = 'keranjang_controller/index';
$route['keranjang/tambah'] = 'keranjang_controller/tambah';
$route['keranjang/ubah'] = 'keranjang_controller/ubah_keranjang';
$route['keranjang/hapus'] = 'keranjang_controller/hapus_produk_keranjang';

#Pesanan
$route['pesanan'] = 'pesanan_controller/index';
$route['pesanan/tambah'] = 'pesanan_controller/tambah_pesanan';
