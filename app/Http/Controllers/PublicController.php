<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $awal = trim((string) $request->query('stasiun_awal'));
        $tujuan = trim((string) $request->query('stasiun_tujuan'));

        $jadwals = Jadwal::query()
            ->when($awal !== '', fn ($q) => $q->where('stasiun_awal', 'like', "%{$awal}%"))
            ->when($tujuan !== '', fn ($q) => $q->where('stasiun_tujuan', 'like', "%{$tujuan}%"))
            ->orderBy('waktu_keberangkatan')
            ->paginate(6)->withQueryString();

        $daftarStasiun = Jadwal::pluck('stasiun_awal')
            ->merge(Jadwal::pluck('stasiun_tujuan'))
            ->unique()->sort()->values();

        return view('public.index', compact('jadwals', 'daftarStasiun', 'awal', 'tujuan'));
    }
}
