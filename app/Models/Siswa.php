<?php

namespace App\Models;//Menentukan lokasi file model.

use Illuminate\Database\Eloquent\Model;//Memanggil class Model dari Laravel.

class Siswa extends Model//Membuat model Siswa yang merupakan turunan dari Model.
{
    protected $fillable = [//Menentukan kolom yang boleh diisi melalui aplikasi.
        'nis',//Kolom nomor induk siswa.
        'nama',//Kolom nama siswa.
        'kelas',//Kolom kelas siswa.
        'jenis_kelamin',//Kolom jenis kelamin siswa.
        'tempat_lahir',//Kolom tempat lahir siswa.
        'tanggal_lahir',//Kolom tanggal lahir siswa.
        'alamat',//Kolom alamat siswa.
        'no_telepon',//Kolom nomor telepon siswa.
        'email'//Kolom email siswa.
    ];
}
