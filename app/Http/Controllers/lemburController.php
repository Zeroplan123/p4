<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class lemburController extends Controller
{
    public function index()
    {
        $lembur = DB::table('tblembur')->get();
        return view('lembur', ['lembur' => $lembur]);
    }

    public function tambah()
    {
        return view('tambahlembur');
    }

    public function storetambah(Request $request)
    {
        DB::table('tblembur')->insert([
            'pegawa_id' => $request->pegawai_id,
            'Bulan_lembur' => $request->Bulan_lembur,
            'jumlah_lembur' => $request->jumlah_lembur,
        ]);

        return redirect('/lembur')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $lembur = DB::table('tblembur')->where('lembur_id', $id)->get();
        return view('editlembur', ['lembur' => $lembur]);
    }

    public function storeupdate(Request $request)
    {
        DB::table('tblembur')->where('lembur_id', $request->lembur_id)->update([
            'pegawa_id' => $request->pegawa_id,
            'Bulan_lembur' => $request->Bulan_lembur,
            'jumlah_lembur' => $request->jumlah_lembur,
        ]);
        return redirect('/lembur')->with('success', 'data berhasil diupdate');
    }


    public function hapus($id)
    {
        DB::table('tblembur')->where('lembur_id', $id)->delete();

        return redirect('/lembur');
    }
}
