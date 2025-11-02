<?php

namespace App\Http\Controllers;

use App\Models\Wo;
use Illuminate\Http\Request;
use App\Events\SuratPenugasanDikirim;

class OperatorLargeFormatController extends Controller
{
    public function index()
    {
        $wos = Wo::where('status', 'operator')->get();
        return view('operator-large-format.index', compact('wos'));
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'nama_operator' => 'required|string|max:255',
            'mesin' => 'required|string|max:255',
        ]);

        $wo = Wo::find($id);
        if (!$wo) {
            return redirect('/operator-large-format')->with('error', 'WO tidak ditemukan!');
        }

        $wo->update([
            'nama_operator' => $request->nama_operator,
            'mesin' => $request->mesin,
            'status' => 'finishing',
        ]);

        // Kirim ke Finishing
        broadcast(new SuratPenugasanDikirim($wo, 'Finishing'));

        return redirect('/operator-large-format')->with('success', 'WO berhasil dikirim ke Finishing!');
    }
}