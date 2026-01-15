<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.auth.login');
});

Route::get('/mahasiswa/e-ta/lihat_template_skripsi', function () {
    return view('pages.mahasiswa.lihat_template_skripsi');
})->name('mahasiswa.lihat_template_skripsi');

Route::get('/mahasiswa/e-ta/lihat_judul_skripsi', function () {
    return view('pages.mahasiswa.lihat_judul_skripsi');
})->name('mahasiswa.lihat_judul_skripsi');

Route::get('/mahasiswa/e-ta/lihat_jadwal_skripsi', function () {
    return view('pages.mahasiswa.lihat_jadwal_skripsi');
})->name('mahasiswa.lihat_jadwal_skripsi');

Route::get('/mahasiswa/e-ta/lihat_data_proposal', function () {
    return view('pages.mahasiswa.lihat_data_proposal');
})->name('mahasiswa.lihat_data_proposal');

Route::get('/mahasiswa/e-ta/lihat_data_hasil', function () {
    return view('pages.mahasiswa.lihat_data_hasil');
})->name('mahasiswa.lihat_data_hasil');

Route::get('/mahasiswa/e-ta/lihat_data_pendadaran', function () {
    return view('pages.mahasiswa.lihat_data_pendadaran');
})->name('mahasiswa.lihat_data_pendadaran');

Route::get('/mahasiswa/e-ta/lihat_bimbingan_skripsi', function () {
    return view('pages.mahasiswa.lihat_bimbingan_skripsi');
})->name('mahasiswa.lihat_bimbingan_skripsi');

Route::get('/mahasiswa/e-ta/aplikasi', function () {
    return view('pages.mahasiswa.aplikasi');
})->name('mahasiswa.aplikasi');