<?php

namespace App\Http\Controllers;

use App\Models\Spk;
use App\Models\Wo;
use Illuminate\Http\Request;
use App\Events\SuratPenugasanDikirim; // Pastikan event ada

class DeskprintController extends Controller
{
    public function index()
    {
        $spks = Spk::where('status', 'draft')->get();
        $wos = Wo::where('status', 'draft')->get();
        return view('deskprint.index', compact('spks', 'wos'));
    }

    public function create(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:spk,wo',
            'nama_surat' => 'required|string|max:255',
            'detail' => 'nullable|string',
            'divisi' => 'nullable|string',
        ]);

        $model = $request->jenis === 'spk' ? Spk::class : Wo::class;
        $surat = $model::create([
            'nama_surat' => $request->nama_surat,
            'detail' => $request->detail,
            'divisi' => $request->divisi,
            'status' => 'draft',
        ]);

        // Kirim notif ke Cashier
        broadcast(new SuratPenugasanDikirim($surat, 'Cashier'));

        return redirect('/deskprint')->with('success', 'Surat penugasan berhasil dibuat dan dikirim ke Cashier!');
    }

    public function edit($id, Request $request)
    {
        $request->validate([
            'nama_surat' => 'required|string|max:255',
            'detail' => 'nullable|string',
            'divisi' => 'nullable|string',
        ]);

        $spk = Spk::find($id);
        if (!$spk) {
            return redirect('/deskprint')->with('error', 'SPK tidak ditemukan!');
        }

        $spk->update($request->only(['nama_surat', 'detail', 'divisi']));
        return redirect('/deskprint')->with('success', 'SPK berhasil diedit!');
    }
}