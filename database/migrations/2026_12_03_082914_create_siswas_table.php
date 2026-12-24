<?php

use Illuminate\Database\Migrations\Migration;//Memanggil class Migration.
use Illuminate\Database\Schema\Blueprint;//Memanggil Blueprint untuk membuat struktur tabel.
use Illuminate\Support\Facades\Schema;//Memanggil Schema untuk mengatur tabel database.

return new class extends Migration//Membuat class migration baru.
{
    /**
     * Run the migrations.
     */
    public function up(): void//Fungsi untuk membuat tabel database.
    {
        Schema::create('siswas', function (Blueprint $table) {//Membuat tabel bernama siswas.
            $table->id();//Membuat kolom ID sebagai primary key.
            $table->string('nis')->unique();//Membuat kolom NIS yang tidak boleh sama.
            $table->string('nama');//Membuat kolom nama siswa.
            $table->string('kelas');//Membuat kolom kelas siswa.
            $table->string('jenis_kelamin');//Membuat kolom jenis kelamin.
            $table->string('tempat_lahir');//Membuat kolom tempat lahir.
            $table->date('tanggal_lahir');//Membuat kolom tanggal lahir.
            $table->text('alamat');//Membuat kolom alamat.
            $table->string('no_telepon');//Membuat kolom nomor telepon.
            $table->string('email')->unique();//Membuat kolom email yang tidak boleh sama.
            $table->timestamps();//Membuat kolom created_at dan updated_at.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void//Fungsi untuk membatalkan migration.
    {
        Schema::dropIfExists('siswas');//Menghapus tabel siswas jika tersedia.
    }
};