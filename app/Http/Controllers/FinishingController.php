<?php

namespace App\Http\Controllers;

use App\Models\Spk;
use App\Models\Wo;
use Illuminate\Http\Request;
use App\Events\SuratPenugasanDikirim;

class FinishingController extends Controller
{
    public function index()
    {
        $spks = Spk::where('status', 'finishing')->get();
        $wos = Wo::where('status', 'finishing')->get();
        return view('finishing.index', compact('spks', 'wos'));
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'nama_finishing' => 'required|string|max:255',
            'mesin' => 'required|string|max:255',
            'jenis' => 'required|in:spk,wo',
        ]);

        $model = $request->jenis === 'spk' ? Spk::class : Wo::class;
        $surat = $model::find($id);
        if (!$surat) {
            return redirect('/finishing')->with('error', 'Surat tidak ditemukan!');
        }

        $surat->update([
            'nama_finishing' => $request->nama_finishing,
            'mesin' => $request->mesin,  // Update mesin jika perlu
            'status' => 'selesai',
        ]);

        // Kirim notif ke CS dan Cashier
        broadcast(new SuratPenugasanDikirim($surat, 'CS'));
        broadcast(new SuratPenugasanDikirim($surat, 'Cashier'));

        return redirect('/finishing')->with('success', 'Surat selesai dan notifikasi dikirim ke CS dan Cashier!');
    }
}