<?php

namespace App\Http\Controllers;

use App\Models\KategoriPengaduan;
use Illuminate\Http\Request;

class KategoriPengaduanController extends Controller
{
    public function index()
    {
        return view('pages.admin.kategori.index', [
            'title' => 'APM | Kategori',
            'header' => 'Kategori',
            'breadcrumb1' => 'Kategori',
            'breadcrumb2' => 'Index',
            'dataKategori' => KategoriPengaduan::all()
        ]);
    }

    public function create()
    {
        return view('pages.admin.kategori.create', [
            'title' => 'APM | Kategori',
            'header' => 'Kategori',
            'breadcrumb1' => 'Kategori',
            'breadcrumb2' => 'Create',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'textNamaKategori' => 'required',
            'textDeskripsi' => 'required'
        ]);

        KategoriPengaduan::create([
            'namakategori' => $request->textNamaKategori,
            'deskripsi' => $request->textDeskripsi
        ]);

        return redirect('/kategori');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        return view('pages.admin.kategori.edit', [
            'title' => 'APM | Kategori',
            'header' => 'Kategori',
            'breadcrumb1' => 'Kategori',
            'breadcrumb2' => 'Edit',
            'dataKategori' => KategoriPengaduan::findOrFail($id)
        ]);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'textNamaKategori' => 'required',
            'textDeskripsi' => 'required'
        ]);

        KategoriPengaduan::where('id', $id)->update([
            'namakategori' => $request->textNamaKategori,
            'deskripsi' => $request->textDeskripsi
        ]);

        return redirect('/kategori');
    }

    public function destroy(string $id)
    {
        KategoriPengaduan::destroy($id);

        return redirect('/kategori');
    }
}