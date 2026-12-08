<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class CobaController extends Controller
{
    // Laporan Keuangan: Bidang -> Sub Bidang -> Item, beserta total nilai.
    public function laporan()
    {
        $bidangs = DB::table('tbbidang')->orderBy('id_bidang')->get();

        $total = 0;

        foreach ($bidangs as $bidang) {
            $bidang->subbidangs = DB::table('tbsubbidang')
                ->where('id_bidang', $bidang->id_bidang)
                ->orderBy('id_subbidang')
                ->get();

            foreach ($bidang->subbidangs as $subbidang) {
                $subbidang->items = DB::table('tbitem')
                    ->where('id_subbidang', $subbidang->id_subbidang)
                    ->orderBy('id_item')
                    ->get();

                foreach ($subbidang->items as $item) {
                    $total += $item->nilai;
                }
            }
        }

        return view('laporan', compact('bidangs', 'total'));
    }
}
