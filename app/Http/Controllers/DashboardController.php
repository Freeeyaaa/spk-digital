<?php

namespace App\Http\Controllers;

use App\Models\Spk;
use App\Models\Wo;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $spks = Spk::all();
        $wos = Wo::all();
        return view('dashboard', compact('spks', 'wos'));
    }

    public function updateStatus($id, Request $request)
    {
        $request->validate([
            'status' => 'required|in:draft,cashier,operator,finishing,selesai',
            'jenis' => 'required|in:spk,wo',
        ]);

        $model = $request->jenis === 'spk' ? Spk::class : Wo::class;
        $surat = $model::find($id);
        if (!$surat) {
            return redirect('/dashboard')->with('error', 'Surat tidak ditemukan!');
        }

        $surat->update(['status' => $request->status]);
        return redirect('/dashboard')->with('success', 'Status berhasil diupdate!');
    }
}