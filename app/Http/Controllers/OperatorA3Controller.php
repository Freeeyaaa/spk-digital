<?php

namespace App\Http\Controllers;

use App\Models\Spk;
use Illuminate\Http\Request;
use App\Events\SuratPenugasanDikirim;

class OperatorA3Controller extends Controller
{
    public function index()
    {
        $spks = Spk::where('status', 'operator')->get();
        return view('operator-a3.index', compact('spks'));
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'nama_operator' => 'required|string|max:255',
            'mesin' => 'required|string|max:255',
        ]);

        $spk = Spk::find($id);
        if (!$spk) {
            return redirect('/operator-a3')->with('error', 'SPK tidak ditemukan!');
        }

        $spk->update([
            'nama_operator' => $request->nama_operator,
            'mesin' => $request->mesin,
            'status' => 'finishing',
        ]);

        // Kirim ke Finishing
        broadcast(new SuratPenugasanDikirim($spk, 'Finishing'));

        return redirect('/operator-a3')->with('success', 'SPK berhasil dikirim ke Finishing!');
    }
}