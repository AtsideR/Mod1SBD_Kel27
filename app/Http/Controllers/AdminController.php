<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // Menampilkan semua data admin yang aktif (is_deleted = 0)
    public function index()
    {
        $datas = DB::select('SELECT * FROM admin WHERE is_deleted = 0'); 
        return view('admin.index')->with('datas', $datas);
    }

    // Menampilkan halaman Trash (is_deleted = 1)
    public function trash()
    {
        $datas = DB::select('SELECT * FROM admin WHERE is_deleted = 1');
        return view('admin.trash')->with('datas', $datas);
    }

    public function create()
    {
        return view('admin.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_admin' => 'required', 
            'nama' => 'required', 
            'alamat' => 'required', 
            'username' => 'required', 
            'password' => 'required',
        ]);

        DB::insert(
            'INSERT INTO admin(id_admin, nama, alamat, username, password, is_deleted) VALUES (:id_admin, :nama, :alamat, :username, :password, 0)',
            [
                'id_admin' => $request->id_admin,
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'username' => $request->username,
                'password' => $request->password,
            ]
        );

        return redirect()->route('admin.index')->with('success', 'Data Admin berhasil disimpan');
    }

    public function edit($id)
    {
        $data = DB::table('admin')->where('id_admin', $id)->first();
        return view('admin.edit')->with('data', $data);
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'id_admin' => 'required',
            'nama' => 'required',
            'alamat' => 'required',
            'username' => 'required',
            'password' => 'required',
        ]);

        DB::update(
            'UPDATE admin SET id_admin = :id_admin, nama = :nama, alamat = :alamat, username = :username, password = :password WHERE id_admin = :id',
            [
                'id' => $id,
                'id_admin' => $request->id_admin,
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'username' => $request->username,
                'password' => $request->password,
            ]
        );

        return redirect()->route('admin.index')->with('success', 'Data Admin berhasil diubah');
    }
    
    // Fungsi Soft Delete (Memindahkan data ke Trash)
    public function delete($id)
    {
        DB::update('UPDATE admin SET is_deleted = 1 WHERE id_admin = :id_admin', ['id_admin' => $id]);
        return redirect()->route('admin.index')->with('success', 'Data Admin berhasil dipindahkan ke tempat sampah');
    }

    // Fungsi Restore (Mengembalikan data dari Trash)
    public function restore($id)
    {
        DB::update('UPDATE admin SET is_deleted = 0 WHERE id_admin = :id_admin', ['id_admin' => $id]);
        return redirect()->route('admin.trash')->with('success', 'Data Admin berhasil dikembalikan');
    }

    // Fungsi Force Delete (Hapus Permanen dari Database)
    public function forceDelete($id)
    {
        DB::delete('DELETE FROM admin WHERE id_admin = :id_admin', ['id_admin' => $id]);
        return redirect()->route('admin.trash')->with('success', 'Data Admin berhasil dihapus permanen');
    }
    // Fungsi untuk mengembalikan SEMUA data dari Trash ke halaman utama
    public function restoreAll()
    {
        DB::update('UPDATE admin SET is_deleted = 0 WHERE is_deleted = 1');
        return redirect()->route('admin.trash')->with('success', 'Semua data admin berhasil dikembalikan');
    }
}