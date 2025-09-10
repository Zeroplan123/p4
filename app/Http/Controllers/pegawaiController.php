<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class pegawaiController extends Controller
{
    public function index(){
        $pegawai = DB::table('tbpegawai')->get();
        $jumlahPegawai = DB::table('tbpegawai')->count();
        $jumlahPosisi = DB::table('tbpegawai')->distinct('pegawai_jabatan')->count('pegawai_jabatan');

        return view('pegawai', [
            'pegawai' => $pegawai,
            'jumlahPegawai' => $jumlahPegawai,
            'jumlahPosisi' => $jumlahPosisi
        ]);
    }

    public function tambah() {
        return view('tambahpegawai');
    }

    public function storetambah(Request $request) {
        DB::table('tbpegawai')->insert([
            'pegawai_nama' => $request->nama,
            'pegawai_jabatan' => $request->jabatan,
            'pegawai_umur' => $request->umur,
            'pegawai_alamat' => $request->alamat
        ]);

        return redirect('/pegawai')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id) {
        $pegawai = DB::table('tbpegawai')->where('pegawai_id', $id)->get();
        return view('editpegawai', ['pegawai' => $pegawai]);
    }

    public function storeupdate(Request $request) {
        DB::table('tbpegawai')->where('pegawai_id', $request->Golongan_id)->update([
            'pegawai_nama' => $request->nama,
            'pegawai_jabatan' => $request->jabatan,
            'pegawai_umur' => $request->umur,
            'pegawai_alamat' => $request->alamat
        ]);
                return redirect('/pegawai')->with('success', 'data berhasil diupdate');
    }

    public function hapus($id) {
        DB::table('tbpegawai')->where('pegawai_id', $id)->delete();

        return redirect('/pegawai')->with('success', 'data berhasil dihapus');
    }

}
