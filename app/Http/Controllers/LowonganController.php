<?php

namespace App\Http\Controllers;

use App\Models\Lowongan;
use Illuminate\Http\Request;

class LowonganController extends Controller
{
   public function index(Request $request)
{
    $query = Lowongan::query();

    // Search
    if ($request->has('search')) {
        $search = $request->search;
        $query->where('nama_perusahaan', 'like', "%{$search}%")
              ->orWhere('posisi', 'like', "%{$search}%")
              ->orWhere('kompetensi', 'like', "%{$search}%");
    }

    // Filter kompetensi
    if ($request->has('kompetensi') && $request->kompetensi != '') {
        $query->where('kompetensi', $request->kompetensi);
    }

    // Filter sort by tanggal
    if ($request->has('sort') && in_array($request->sort, ['asc', 'desc'])) {
        $query->orderBy('tanggal', $request->sort);
    } else {
        $query->orderBy('tanggal', 'desc'); // default terbaru
    }

    $lowongans = $query->paginate(6);

    // ambil list kompetensi unik buat dropdown
    $kompetensis = Lowongan::select('kompetensi')->distinct()->pluck('kompetensi');

    return view('lowongan.index', compact('lowongans', 'kompetensis'));
}

}
