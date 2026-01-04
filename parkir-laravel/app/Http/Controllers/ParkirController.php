<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Parkir;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;


class ParkirController extends Controller
{
    // kendaraan masuk
    public function index()
    {
        $data = Parkir::where('status', 'masuk')->get();
        return view('parkir.index', compact('data'));
    }

    public function masuk(Request $request)
    {
        $request->validate([
            'plat_nomor' => 'required',
            'jenis_kendaraan' => 'required'
        ]);

        Parkir::create([
            'plat_nomor' => $request->plat_nomor,
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'jam_masuk' => Carbon::now(),
            'tarif_per_jam' => $request->jenis_kendaraan == 'motor' ? 2000 : 5000,
            'status' => 'masuk'
        ]);

        return redirect()->back()->with('success', 'Kendaraan berhasil masuk');
    }

    // kendaraan keluar
    public function keluar($id)
    {
        $parkir = Parkir::findOrFail($id);

        $parkir->jam_keluar = Carbon::now();

        $lamaJam = Carbon::parse($parkir->jam_masuk)
                    ->diffInHours($parkir->jam_keluar);
        if ($lamaJam == 0) {
            $lamaJam = 1;
        }

        $parkir->total_bayar = $lamaJam * $parkir->tarif_per_jam;
        $parkir->status = 'keluar';
        $parkir->save();

        return redirect()->back()->with('success', 'Kendaraan keluar, bayar parkir');
    }

    public function riwayat()
    {
        $data = Parkir::where('status', 'keluar')->get();
        return view('parkir.riwayat', compact('data'));
    }

    public function laporan(Request $request)
    {
        $query = Parkir::where('status', 'keluar');

        // filter tanggal (jika dipilih)
        if ($request->tanggal) {
            $query->whereDate('jam_keluar', $request->tanggal);
        }

        $data = $query->get();

        $totalPendapatan = $query->sum('total_bayar');

        return view('parkir.laporan', compact('data', 'totalPendapatan'));
    }
    
    public function cetakLaporan(Request $request)
    {
        $query = Parkir::where('status', 'keluar');

        if ($request->tanggal) {
            $query->whereDate('jam_keluar', $request->tanggal);
        }

        $data = $query->get();
        $totalPendapatan = $query->sum('total_bayar');

        $pdf = Pdf::loadView('parkir.cetak', compact('data', 'totalPendapatan'))
                ->setPaper('A4', 'portrait');

        return $pdf->download('laporan-parkir.pdf');
    }

    public function cetakStruk($id)
    {
        $parkir = Parkir::findOrFail($id);

        $lamaJam = Carbon::parse($parkir->jam_masuk)
                    ->diffInHours($parkir->jam_keluar);
        if ($lamaJam == 0) {
            $lamaJam = 1;
        }

        $pdf = Pdf::loadView('parkir.struk', [
            'p' => $parkir,
            'lamaJam' => $lamaJam
        ])->setPaper([0, 0, 226.77, 425.20]); // ukuran struk kecil

        return $pdf->download('struk-parkir-'.$parkir->plat_nomor.'.pdf');
    }




}
