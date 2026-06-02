@extends('layouts.layoutadmin')
@section('title', 'Pegawai')
@section('title-page', 'Pegawai')
@section('breadcrumb', 'Pegawai | Edit')
@section('content')
<section class="content">
    <div class="row">
        <div class="col-12">

            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Form Edit Data Pegawai</h3>

                    <a href="/pegawai"
                       class="btn btn-warning float-right">
                        Kembali
                    </a>
                </div>

                <div class="card-body">

                    <form action="/pegawai/{{ $dataPegawai->id }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">
                                    <label>NIK</label>
                                    <input type="text"
                                           name="textNik"
                                           class="form-control"
                                           value="{{ $dataPegawai->nik }}">
                                </div>

                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text"
                                           name="textNama"
                                           class="form-control"
                                           value="{{ $dataPegawai->name }}">
                                </div>

                                <div class="form-group">
                                    <label>Jenis Kelamin</label>

                                    <select name="selectJenisKelamin"
                                            class="form-control">

                                        <option value="">-- Pilih Jenis Kelamin --</option>

                                        <option value="Laki-laki"
                                            {{ $dataPegawai->jeniskelamin == 'Laki-laki' ? 'selected' : '' }}>
                                            Laki-laki
                                        </option>

                                        <option value="Perempuan"
                                            {{ $dataPegawai->jeniskelamin == 'Perempuan' ? 'selected' : '' }}>
                                            Perempuan
                                        </option>

                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>No Telepon</label>

                                    <input type="text"
                                           name="textNoTelepon"
                                           class="form-control"
                                           value="{{ $dataPegawai->notelepon }}">
                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">
                                    <label>Alamat</label>

                                    <textarea name="textAlamat"
                                              class="form-control"
                                              rows="2">{{ $dataPegawai->alamat }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label>Email</label>

                                    <input type="email"
                                           name="textEmail"
                                           class="form-control"
                                           value="{{ $dataPegawai->email }}">
                                </div>

                                <div class="form-group">
                                    <label>Jabatan</label>

                                    <select name="selectJabatan"
                                            class="form-control">

                                        <option value="">-- Pilih Jabatan --</option>

                                        <option value="Admin"
                                            {{ $dataPegawai->role == 'Admin' ? 'selected' : '' }}>
                                            Admin
                                        </option>

                                        <option value="Petugas"
                                            {{ $dataPegawai->role == 'Petugas' ? 'selected' : '' }}>
                                            Petugas
                                        </option>

                                    </select>

                                </div>

                                <div class="form-group">
                                <label for="textPassword">Password Baru</label>

                                <div class="input-group">

                                    <input type="password"
                                           name="textPassword"
                                           class="form-control"
                                           id="textPassword"
                                           placeholder="Kosongkan jika tidak ingin mengubah password">

                                    <div class="input-group-append">
                                        <button type="button"
                                                class="btn btn-outline-secondary"
                                                onclick="lihatPassword()">
                                            Lihat
                                        </button>
                                    </div>

                                </div>

                            <div class="col-md-12">

                                <button type="submit"
                                        class="btn btn-success float-right">

                                    <i class="fa fa-save"></i>
                                    Simpan

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>
</section>

@endsection