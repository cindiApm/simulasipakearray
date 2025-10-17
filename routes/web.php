<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EskulController;
use App\Http\Controllers\GaleriController;

Route::get('/', function () {
    return view('index');
});
Route::get('/home', function () {
    return view('index');
});
Route::get('/profil', function () {
    $data = [
        'nama_sekolah'=>'SMKN 4 TASIKMALAYA',
        'NPSN'=>'20276063',
        'Nomor_Statistik_Sekolah'=>'401327810004',
        'Alamat'=>'Jl. Depok RT 02 RW 05, Sukamenak, Purbaratu, Kota Tasikmalaya,
        Jawa Barat 46196
        Telp/Faks: (0265) 7528981
        Website: www.smkn4-tsm.sch.id
        E-Mail: info@smkn4-tsm.sch.id',
        'Tahun_Berdiri'=>'2010',
        'Nomor_SK_Pendirian'=>'420/9/SK-BPPT/2012 (06 Februari 2012)',
        'Lahan/Bangunan'=>'Kepemilikan: Pemerintah Daerah, Status Tanah: Sertifikat Hak Milik (13.229 m²), Luas Bangunan: 2400 m²',
        'Akreditasi'=>'No Sertifikat: 782/BAN-S/M/SK/2019, Berlaku Sampai: 17 September 2024, Nilai: A (UNGGUL) dengan Nilai 92',
        'Kepala_Sekolah'=>'Kurniawan, S.Pd, M.Pd
NIP: 19720809 199702 1 002
Pangkat/Golongan: Pembina IV/b
No SK: 821.2/Kep.373-BKD/2020 (10 Juli 2020)',
    ];
    return view('profil', compact('data'));
});
Route::get('/galeri', function () {
    return view('galeri');
});
Route::get('/aboutme', function () {
    return view('about');
});
//eskul
Route::get('/eskul',[EskulController::class, 'index']);

//galeri
Route::get('/galeri',[GaleriController::class, 'index']);

//berita


