<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanMasukController extends Controller
{
    public function index()
    {
        return view('pages.admin.laporan-masuk.index', [
            'title' => 'APM | Laporan Masuk',
            'header' => 'Laporan Masuk',
            'breadcrumb1' => 'Laporan Masuk',
            'breadcrumb2' => 'Index',
        ]);
    }

    public function detail()
    {
        return view('pages.admin.laporan-masuk.detail', [
            'title' => 'APM | Laporan Masuk',
            'header' => 'Laporan Masuk',
            'breadcrumb1' => 'Laporan Masuk',
            'breadcrumb2' => 'Detail',
        ]);
    }

    public function getDetailLaporan(Request $request)
{
    $orderBy = 'pengaduan.id';

    switch ($request->input('order.0.column')) {
        case '0':
            $orderBy = 'pengaduan.tanggalpengaduan';
            break;
        case '1':
            $orderBy = 'pengaduan.judul';
            break;
        case '2':
            $orderBy = 'users.name';
            break;
        case '3':
            $orderBy = 'kategoripengaduan.namakategori';
            break;
        case '4':
            $orderBy = 'pengaduan.status';
            break;
    }

    $query = DB::table('pengaduan')
        ->leftJoin('users', 'pengaduan.masyarakat_id', '=', 'users.id')
        ->leftJoin('kategoripengaduan', 'pengaduan.kategori_id', '=', 'kategoripengaduan.id')
        ->select('pengaduan.*', 'users.name', 'kategoripengaduan.namakategori');

    $recordsTotal = DB::table('pengaduan')->count();

    if ($request->input('search.value')) {
        $search = $request->input('search.value');

        $query->where(function ($q) use ($search) {
            $q->whereRaw('LOWER(pengaduan.judul) like ?', ['%' . strtolower($search) . '%'])
              ->orWhereRaw('LOWER(users.name) like ?', ['%' . strtolower($search) . '%'])
              ->orWhereRaw('LOWER(kategoripengaduan.namakategori) like ?', ['%' . strtolower($search) . '%']);
        });
    }

    $recordsFiltered = $query->count();

    $data = $query
        ->orderBy($orderBy, $request->input('order.0.dir', 'desc'))
        ->skip($request->input('start'))
        ->take($request->input('length'))
        ->get();

    return response()->json([
        'draw' => $request->input('draw'),
        'recordsTotal' => $recordsTotal,
        'recordsFiltered' => $recordsFiltered,
        'data' => $data
    ]);
}
}