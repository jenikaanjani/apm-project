@extends('layouts.layoutadmin')
@section('title', 'Pegawai')
@section('title-page', 'Pegawai')
@section('breadcrumb', 'Pegawai | Create')
@section('content')
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Form Add Data Pegawai</h3>

                    <a href="/pegawai"
                       class="btn float-right btn-outline-warning btn-md">
                        <i class="fa fa-undo"></i> Kembali
                    </a>
                </div>

                <div class="card-body">
                    <div class="row">

                        <div class="col-md-6 col-sm-12">

                            <div class="form-group">
                                <label for="textNik">NIK</label>
                                <input type="text" name="textNik" id="textNik"
                                       class="form-control"
                                       placeholder="Contoh : 320717XXXXXXX">
                            </div>

                            <div class="form-group">
                                <label for="textNama">Nama</label>
                                <input type="text" name="textNama" id="textNama"
                                       class="form-control"
                                       placeholder="Nama Lengkap">
                            </div>

                            <div class="form-group">
                                <label for="selectJenisKelamin">Jenis Kelamin</label>
                                <select name="selectJenisKelamin"
                                        id="selectJenisKelamin"
                                        class="form-control">
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="textNoTelepon">No Telepon</label>
                                <input type="text"
                                       class="form-control"
                                       id="textNoTelepon"
                                       placeholder="Contoh : +6282222777">
                            </div>

                        </div>

                        <div class="col-md-6 col-sm-12">

                            <div class="form-group">
                                <label for="textAlamat">Alamat</label>
                                <textarea name="textAlamat"
                                          id="textAlamat"
                                          cols="30"
                                          rows="1"
                                          class="form-control"
                                          placeholder="Alamat Lengkap"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="textEmail">Email</label>
                                <input type="email"
                                       name="textEmail"
                                       class="form-control"
                                       id="textEmail"
                                       placeholder="contoh : apm@gmail.com">
                            </div>

                            <div class="form-group">
                                <label for="textPassword">Password</label>
                                <input type="password"
                                       name="textPassword"
                                       class="form-control"
                                       id="textPassword">
                            </div>

                            <div class="form-group">
                                <label for="selectJabatan">Jabatan</label>
                                <select name="selectJabatan"
                                        id="selectJabatan"
                                        class="form-control">
                                    <option value="">-- Pilih Jabatan --</option>
                                    <option value="Admin">Admin</option>
                                    <option value="Petugas">Petugas</option>
                                </select>
                            </div>

                        </div>

                        <div class="col-md-12 col-sm-12">

                            <button type="button" class="btn btn-success btn-md float-right">
                                <i class="fa fa-save"></i> Simpan
                            </button>

                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection