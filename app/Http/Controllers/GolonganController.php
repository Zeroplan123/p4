<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class GolonganController extends Controller
{
    public function index() {
        $golongan = DB::table('tbgolongan')->get();
        return view('golongan', ['golongan' => $golongan]);
    }

        public function tambah() {
        return view('tambahgolongan');
    }

        public function storetambah(Request $request) {
        DB::table('tbgolongan')->insert([
            'Golongan_nama' => $request->nama_golongan,
            'Gaji_pokok' => $request->Gaji_pokok,
            'Tunjangan_keluarga' => $request->Tunjangan_keluarga,
            'Tunjangan_transport' => $request->Tunjangan_transport,
            'Tunjangan_makan' => $request->Tunjangan_makan
        ]);

        return redirect('/golongan')->with('success', 'Data berhasil ditambahkan!');
    }

        public function edit($id) {
        $golongan = DB::table('tbgolongan')->where('Golongan_id', $id)->get();
        return view('editgolongan', ['golongan' => $golongan]);
    }

    public function storeupdate(Request $request) {
        DB::table('tbgolongan')->where('Golongan_id', $request->Golongan_id)->update([
            'Golongan_nama' => $request->nama_golongan,
            'Gaji_pokok' => $request->Gaji_pokok,
            'Tunjangan_keluarga' => $request->Tunjangan_keluarga,
            'Tunjangan_transport' => $request->Tunjangan_transport,
            'Tunjangan_makan' => $request->Tunjangan_makan
        ]);
                return redirect('/golongan')->with('success', 'data berhasil diupdate');
    }


    public function hapus($id)
    {
        DB::table('tbgolongan')->where('Golongan_id', $id)->delete();

        return redirect('/golongan');
    }
}
