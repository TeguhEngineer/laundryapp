<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Paket;
use Illuminate\Http\Request;

class LayananDanPaketController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index() {
        $dataLayanan = Layanan::all();
        $dataPaket = Paket::all();
        return view('layananDanPaket', compact('dataLayanan', 'dataPaket'));
    }

    public function storeLayanan(Request $request) {
        $validateData = $request->validate([
            'nama_layanan'  => 'required',
            'keterangan'    => 'required',
            'harga'         => 'required',
        ]);
        // dd($validateData);
        Layanan::create($validateData);
        return back();
    }

    public function deleteLayanan($id) {
        Layanan::find($id)->delete();
        return back();
    }


    public function storePaket(Request $request) {
        $validateData = $request->validate([
            'nama_paket'  => 'required',
            'satuan'    => 'required',
            'harga'      => 'required',
        ]);
        // dd($validateData);
        Paket::create($validateData);
        return back();
    }

    public function deletePaket($id) {
        Paket::find($id)->delete();
        return back();
    }

}
