<?php

namespace App\Http\Controllers;

use App\Models\Spk;
use App\Models\Wo;
use Illuminate\Http\Request;
use App\Events\SuratPenugasanDikirim;

class CashierController extends Controller
{
    public function index()
    {
        $spks = Spk::where('status', 'cashier')->get();
        $wos = Wo::where('status', 'cashier')->get();
        return view('cashier.index', compact('spks', 'wos'));
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'nama_cashier' => 'required|string|max:255',
            'jenis' => 'required|in:spk,wo',
        ]);

        $model = $request->jenis === 'spk' ? Spk::class : Wo::class;
        $surat = $model::find($id);
        if (!$surat) {
            return redirect('/cashier')->with('error', 'Surat tidak ditemukan!');
        }

        $surat->update([
            'nama_cashier' => $request->nama_cashier,
            'status' => 'operator',
        ]);

        // Kirim ke Operator sesuai jenis
        $role = $request->jenis === 'spk' ? 'Operator A3' : 'Operator Large Format';
        broadcast(new SuratPenugasanDikirim($surat, $role));

        return redirect('/cashier')->with('success', 'Surat berhasil dikirim ke Operator!');
    }
}