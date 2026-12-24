<?php

namespace App\Http\Controllers;//lokasi file

use App\Models\Siswa;//memanggil model Siswa
use Illuminate\Http\Request;//memanggil class Request

class SiswaController extends Controller
{
    // Menampilkan daftar siswa
    public function index(Request $request)
    {
        $siswa = Siswa::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nama', 'like', "%$search%")
                      ->orWhere('nis', 'like', "%$search%");
            })
            ->latest()
            ->get();

        return view('siswa.index', compact('siswa'));
    }

    // Menampilkan form tambah
    public function create()
    {
        return view('siswa.create');
    }

    // Menyimpan data siswa
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswas,nis',
            'nama' => 'required',
            'kelas' => 'required',//Kelas wajib diisi.
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'no_telepon' => 'required',
            'email' => 'required|email|unique:siswas,email',
        ], [
            'nis.unique' => 'NIS sudah terdaftar!',
            'email.unique' => 'Email sudah terdaftar!',
        ]);

        Siswa::create($request->all());

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan!');
    }

    // Menampilkan detail siswa
    public function show(Siswa $siswa)
    {
        return view('siswa.show', compact('siswa'));
    }

    // Menampilkan form edit
    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    // Memperbarui data siswa
    public function update(Request $request, Siswa $siswa)
    {
        $data = $request->validate([
            'nis' => 'required|unique:siswas,nis,' . $siswa->id,
            'nama' => 'required',
            'kelas' => 'required',//Kelas wajib diisi.
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'no_telepon' => 'required',
            'email' => 'required|email|unique:siswas,email,' . $siswa->id,
        ], [
            'nis.unique' => 'NIS sudah terdaftar!',
            'email.unique' => 'Email sudah terdaftar!',
        ]);

        $siswa->update($data);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diubah!');
    }

    // Menghapus data siswa
    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus!');
    }
}
