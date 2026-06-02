<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.admin.pegawai.index', [
            'title' => 'APM | Pegawai',
            'header' => 'Pegawai',
            'breadcrumb1' => 'Pegawai',
            'breadcrumb2' => 'Index',
            'dataPegawai' => User::whereIn('role', ['Admin', 'Petugas'])->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.admin.pegawai.create', [
            'title' => 'APM | Pegawai',
            'header' => 'Pegawai',
            'breadcrumb1' => 'Pegawai',
            'breadcrumb2' => 'Create',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'textNik' => 'required|unique:users,nik',
            'textNama' => 'required',
            'selectJenisKelamin' => 'required',
            'textNoTelepon' => 'required',
            'textAlamat' => 'required',
            'textEmail' => 'required|unique:users,email',
            'textPassword' => 'required',
            'selectJabatan' => 'required'
        ]);

        User::create([
            'nik' => $request->textNik,
            'name' => $request->textNama,
            'jeniskelamin' => $request->selectJenisKelamin,
            'notelepon' => $request->textNoTelepon,
            'alamat' => $request->textAlamat,
            'email' => $request->textEmail,
            'password' => bcrypt($request->textPassword),

            // Admin atau Petugas
            'role' => $request->selectJabatan
        ]);

        return redirect('/pegawai');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('pages.admin.pegawai.edit', [
            'title' => 'APM | Pegawai',
            'header' => 'Pegawai',
            'breadcrumb1' => 'Pegawai',
            'breadcrumb2' => 'Edit',
            'dataPegawai' => User::findOrFail($id)
        ]);
    }

    /**
     * Update the specified resource.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'textNik' => 'required|unique:users,nik,' . $id,
            'textNama' => 'required',
            'selectJenisKelamin' => 'required',
            'textNoTelepon' => 'required',
            'textAlamat' => 'required',
            'textEmail' => 'required|unique:users,email,' . $id,
            'selectJabatan' => 'required'
        ]);

        $dataPegawai = [
            'nik' => $request->textNik,
            'name' => $request->textNama,
            'jeniskelamin' => $request->selectJenisKelamin,
            'notelepon' => $request->textNoTelepon,
            'alamat' => $request->textAlamat,
            'email' => $request->textEmail,
            //Admin atau Petugas
            'role' => $request->selectJabatan
        ];

        if ($request->filled('textPassword')) {
            $dataPegawai['password'] = bcrypt($request->textPassword);
        }

        User::where('id', $id)->update($dataPegawai);

        return redirect('/pegawai');
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(string $id)
    {
        User::destroy($id);

        return redirect('/pegawai');
    }
}