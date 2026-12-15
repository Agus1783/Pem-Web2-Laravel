<?php

namespace App\Http\Controllers;

use App\Models\TbSubbidang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UasController extends Controller
{
    // Daftar sub bidang (tabel tbsubbidang)
    public function uasnav()
    {
        $subbidangs = TbSubbidang::with('indukBidang')->orderBy('id_subbidang')->get();

        return view('uasnav', compact('subbidangs'));
    }

    // Form tambah sub bidang baru
    public function uasnav_tambah()
    {
        // Pilihan bidang diambil dari tbbidang, BUKAN dari tbsubbidang.
        $indukOptions = DB::table('tbbidang')->orderBy('id_bidang')->get();

        return view('uasnav_tambah', compact('indukOptions'));
    }

    // Simpan sub bidang baru
    public function uasnav_tambah_simpan(Request $request)
    {
        $data = $request->validate([
            'subbidang' => 'required|string|max:255',
            // id_bidang wajib ada di tbbidang (foreign key), tidak boleh 0.
            'id_bidang' => 'required|integer|exists:tbbidang,id_bidang',
        ]);

        TbSubbidang::create($data);

        return redirect('/uasnav')->with('sukses', 'Subbidang baru berhasil ditambahkan.');
    }

    // Form edit sub bidang
    public function uasnav_edit(Request $request)
    {
        $subbidang = TbSubbidang::findOrFail($request->id);

        $indukOptions = DB::table('tbbidang')->orderBy('id_bidang')->get();

        return view('uasnav_edit', compact('subbidang', 'indukOptions'));
    }

    // Simpan hasil edit sub bidang
    public function uasnav_edit_simpan(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|integer|exists:tbsubbidang,id_subbidang',
            'subbidang' => 'required|string|max:255',
            'id_bidang' => 'required|integer|exists:tbbidang,id_bidang',
        ]);

        $subbidang = TbSubbidang::findOrFail($data['id']);
        $subbidang->update($data);

        return redirect('/uasnav')->with('sukses', 'Subbidang berhasil diubah.');
    }

    // Hapus sub bidang
    public function uasnav_hapus(Request $request)
    {
        $subbidang = TbSubbidang::findOrFail($request->id);

        // Sub bidang yang masih punya item tidak bisa dihapus (FK tbitem RESTRICT).
        $adaItem = DB::table('tbitem')
            ->where('id_subbidang', $subbidang->id_subbidang)
            ->exists();

        if ($adaItem) {
            return redirect('/uasnav')->with('error', 'Subbidang tidak bisa dihapus karena masih ada item di dalamnya.');
        }

        $subbidang->delete();

        return redirect('/uasnav')->with('sukses', 'Subbidang berhasil dihapus.');
    }
}
