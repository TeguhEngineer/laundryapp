<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Layanan;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TransaksiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $dataPaket = Paket::all();
        $dataLayanan = Layanan::all();
        $dataTransaksi = Transaksi::with('detail_transaksi')->get();
        return view('transaksi', compact('dataPaket', 'dataLayanan', 'dataTransaksi'));
    }

    public function transaksi(Request $request)
    {
        // dd(request()->all());
        $pelanggan = Pelanggan::updateOrCreate([
            'nama_pelanggan' => $request->nama_pelanggan,
            'no_hp' => $request->no_hp,
        ]);

        $transaksi = Transaksi::create([
            'no_trx'   => '-',
            'users_id' => $request->users_id,
            'pelanggan_id' => $pelanggan->id,
            'total_harga' => str_replace(['Rp', '.', ','], '', $request->total_harga),
        ]);

        // Mendapatkan NO_TRX
        $tanggal = now();
        $tahun = $tanggal->format('Y'); 
        $bulan = $tanggal->format('m');
        $tanggalHari = $tanggal->format('d');
        $no_trx = 'TRX-' . $tahun . $bulan . $tanggalHari . '-' . $transaksi->id;
        $transaksi->update(['no_trx' => $no_trx]);

        foreach ($request->paket as $detail) {
            DetailTransaksi::create([
                'transaksi_id' => $transaksi->id,
                'paket_id' => $detail['paket_id'],
                'layanan_id' => $detail['layanan_id'],
                'bobot_cuci' => $detail['bobot_cuci'],
                'harga' => str_replace(['Rp', '.', ','], '', $detail['harga']), // Bersihkan format Rupiah
            ]);
        }

        return back();
    }
}
