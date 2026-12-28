<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| Data halaman Contact Us. Semua isinya masih contoh (dummy).
| 'email' juga menjadi tujuan formulir "Send Us a Message".
*/
$config['email']   = 'halo@melawaieats.example';
$config['telepon'] = '+62 812-0000-0000';
$config['alamat']  = 'Kelurahan Melawai, Kebayoran Baru, Jakarta Selatan 12160';
$config['jam']     = 'Senin–Jumat, 09.00–17.00 WIB';

/*
| 'url' : kosongkan ('') selama akunnya belum ada. Kalau diisi, kartunya bisa diklik.
| 'icon': nama ikon Font Awesome 5.
*/
$config['sosmed'] = array(
    array('nama' => 'Instagram', 'akun' => '@melawaieats',  'icon' => 'fab fa-instagram',  'url' => ''),
    array('nama' => 'TikTok',    'akun' => '@melawaieats',  'icon' => 'fab fa-tiktok',     'url' => ''),
    array('nama' => 'Facebook',  'akun' => 'Melawai Eats',  'icon' => 'fab fa-facebook',   'url' => ''),
    array('nama' => 'YouTube',   'akun' => 'Melawai Eats',  'icon' => 'fab fa-youtube',    'url' => ''),
);
