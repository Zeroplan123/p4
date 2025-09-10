<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class gajiController extends Controller
{
    public function index()
    {
        $gaji = DB::table('tbgaji')->get();
        return view('gaji', ['gaji' => $gaji]);
    }

    public function tambah()
    {
        return view('tambahgaji');
    }

    public function storetambah(Request $request)
    {
        DB::table('tbgaji')->insert([
            'pegawai_id' => $request->pegawai_id,
            'jumlah_gaji' => $request->jumlah_gaji,
            'jumlah_lembur' => $request->jumlah_lembur,
            'potongan' => $request->potongan,
            'gaji_diterima' => $request->gaji_diterima,
            'tanggal_gaji' => $request->tanggal_gaji
        ]);

        return redirect('/gaji')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $gaji = DB::table('tbgaji')->where('gaji_id', $id)->get();
        return view('editgaji', ['gaji' => $gaji]);
    }

    public function storeupdate(Request $request)
    {
        DB::table('tbgaji')->where('gaji_id', $request->gaji_id)->update([
            'pegawai_id' => $request->pegawai_id,
            'jumlah_gaji' => $request->jumlah_gaji,
            'jumlah_lembur' => $request->jumlah_lembur,
            'potongan' => $request->potongan,
            'gaji_diterima' => $request->gaji_diterima,
            'tanggal_gaji' => $request->tanggal_gaji
        ]);
        return redirect('/gaji')->with('success', 'data berhasil diupdate');
    }


    public function hapus($id)
    {
        DB::table('tbgaji')->where('gaji_id', $id)->delete();

        return redirect('/gaji');
    }
}
