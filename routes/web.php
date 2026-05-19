<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('dashboard', function () {
    return view('admin.dashboard');
});
Route::get('report-periode', function () {
    return view('admin.report-periode');
});
Route::get('report-rekap', function () {
    return view('admin.report-rekap');
});
Route::get('report', function () {
    return view('admin.report');
});
Route::get('index', function () {
    return view('admin.index');
});  
Route::get('kategori-add', function () {
    return view('admin.kategori-add');
});
Route::get('kategori', function () {
    return view('admin.kategori');
});
Route::get('laporan_masuk_detail', function () {
    return view('admin.laporan_masuk_detail');
});
Route::get('laporan-masuk', function () {
    return view('admin.laporan-masuk');
});
Route::get('login-admin', function () {
    return view('admin.login-admin');
});
Route::get('masyarakat-add', function () {
    return view('admin.masyarakat-add');
});
Route::get('masyarakat', function () {
    return view('admin.masyarakat');
});
Route::get('pegawai-add', function () {
    return view('admin.pegawai-add');
});
Route::get('pegawai-detail', function () {
    return view('admin.pegawai-detail');
});
Route::get('pegawai', function () {
    return view('admin.pegawai');
});
Route::get('profile-edit', function () {
    return view('admin.profile-edit');
});
Route::get('profile', function () {
    return view('admin.profile');
});
Route::get('user-add-pengaduan', function () {
    return view('admin.user-add-pengaduan');
});
Route::get('user-detail-pengaduan', function () {
    return view('admin.user-detail-pengaduan');
});
Route::get('user-pengaduanku', function () {
    return view('admin.user-pengaduanku');
});
Route::get('user-profile', function () {
    return view('admin.user-profile');
});