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

                    <h3 class="card-title">
                        Form Add Data Pegawai
                    </h3>

                    <a href="/pegawai"
                       class="btn float-right btn-outline-warning btn-md">

                        <i class="fa fa-undo"></i> Kembali

                    </a>

                </div>

                <div class="card-body">

                    <form action="/pegawai" method="POST">

                        @csrf

                        <div class="row">

                            <div class="col-md-6">

                                {{-- NIK --}}
                                <div class="form-group">
                                    <label>NIK</label>

                                    <input type="text"
                                           name="textNik"
                                           value="{{ old('textNik') }}"
                                           class="form-control @error('textNik') is-invalid @enderror">

                                    @error('textNik')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror
                                </div>

                                {{-- Nama --}}
                                <div class="form-group">
                                    <label>Nama</label>

                                    <input type="text"
                                           name="textNama"
                                           value="{{ old('textNama') }}"
                                           class="form-control">
                                </div>

                                {{-- Jenis Kelamin --}}
                                <div class="form-group">
                                    <label>Jenis Kelamin</label>

                                    <select name="selectJenisKelamin"
                                            class="form-control">

                                        <option value="">-- Pilih --</option>

                                        <option value="Laki-laki"
                                            {{ old('selectJenisKelamin') == 'Laki-laki' ? 'selected' : '' }}>
                                            Laki-laki
                                        </option>

                                        <option value="Perempuan"
                                            {{ old('selectJenisKelamin') == 'Perempuan' ? 'selected' : '' }}>
                                            Perempuan
                                        </option>

                                    </select>
                                </div>

                                {{-- No Telepon --}}
                                <div class="form-group">
                                    <label>No Telepon</label>

                                    <input type="text"
                                           name="textNoTelepon"
                                           value="{{ old('textNoTelepon') }}"
                                           class="form-control @error('textNoTelepon') is-invalid @enderror">

                                    @error('textNoTelepon')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror
                                </div>

                            </div>

                            <div class="col-md-6">

                                {{-- Alamat --}}
                                <div class="form-group">
                                    <label>Alamat</label>

                                    <textarea name="textAlamat"
                                              class="form-control @error('textAlamat') is-invalid @enderror">{{ old('textAlamat') }}</textarea>

                                    @error('textAlamat')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror
                                </div>

                                {{-- Email --}}
                                <div class="form-group">
                                    <label>Email</label>

                                    <input type="email"
                                           name="textEmail"
                                           value="{{ old('textEmail') }}"
                                           class="form-control @error('textEmail') is-invalid @enderror">

                                    @error('textEmail')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror
                                </div>

                                {{-- Password --}}
                                <div class="form-group">
                                    <label>Password</label>

                                    <input type="password"
                                           name="textPassword"
                                           class="form-control @error('textPassword') is-invalid @enderror">

                                    @error('textPassword')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror
                                </div>

                                {{-- Jabatan --}}
                                <div class="form-group">
                                    <label>Jabatan</label>

                                    <select name="selectJabatan"
                                            class="form-control">

                                        <option value="">-- Pilih Jabatan --</option>

                                        <option value="Admin"
                                            {{ old('selectJabatan') == 'Admin' ? 'selected' : '' }}>
                                            Admin
                                        </option>

                                        <option value="Petugas"
                                            {{ old('selectJabatan') == 'Petugas' ? 'selected' : '' }}>
                                            Petugas
                                        </option>

                                    </select>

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