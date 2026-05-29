<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LaporanMasukController extends Controller
{
    public function index()
    {
        return view('pages.admin.laporan-masuk.index',[
             'title' => 'APM | Laporan Masuk ',
            'header' => 'Laporan Masuk',
            'breadcrumb1' => 'Laporan Masuk',
            'breadcrumb2' => 'Index',
        ]);
    }

    //Detail Laporan
    public function detail()
    {
        return view('pages.admin.laporan-masuk.detail',[
              'title' => 'APM | Laporan Masuk ',
            'header' => 'Laporan Masuk',
            'breadcrumb1' => 'Laporan Masuk',
            'breadcrumb2' => 'Detail',
        ]);
    }
}
