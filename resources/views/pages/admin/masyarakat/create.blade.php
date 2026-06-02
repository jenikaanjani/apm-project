@extends('layouts.layoutadmin')

@section('title', 'Masyarakat')
@section('title-page', 'Masyarakat')
@section('breadcrumb', 'Masyarakat | Create')

@section('content')
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Form Add Data Masyarakat</h3>
                    <a href="/masyarakat" class="btn float-right btn-outline-warning btn-md">
                        <li class="fa fa-undo"></li> Kembali
                    </a>
                </div>

                <div class="card-body">

                    <form action="/masyarakat" method="POST">
                        @csrf

                        <div class="row">

                            {{-- LEFT SIDE --}}
                            <div class="col-md-6 col-sm-12">

                                <div class="form-group">
                                    <label for="textNik">NIK</label>
                                    <input type="text"
                                           name="textNik"
                                           id="textNik"
                                           class="form-control"
                                           value="{{ old('textNik') }}">

                                    @error('textNik')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="textNama">Nama</label>
                                    <input type="text"
                                           name="textNama"
                                           id="textNama"
                                           class="form-control"
                                           value="{{ old('textNama') }}">

                                    @error('textNama')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="selectJenisKelamin">Jenis Kelamin</label>
                                    <select name="selectJenisKelamin"
                                            id="selectJenisKelamin"
                                            class="form-control">

                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="Laki-laki" {{ old('selectJenisKelamin') == 'Laki-laki' ? 'selected' : '' }}>
                                            Laki-laki
                                        </option>
                                        <option value="Perempuan" {{ old('selectJenisKelamin') == 'Perempuan' ? 'selected' : '' }}>
                                            Perempuan
                                        </option>
                                    </select>

                                    @error('selectJenisKelamin')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="textNoTelepon">No Telepon</label>
                                    <input type="text"
                                           name="textNoTelepon"
                                           id="textNoTelepon"
                                           class="form-control"
                                           value="{{ old('textNoTelepon') }}">

                                    @error('textNoTelepon')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>

                            {{-- RIGHT SIDE --}}
                            <div class="col-md-6 col-sm-12">

                                <div class="form-group">
                                    <label for="textAlamat">Alamat</label>
                                    <textarea name="textAlamat"
                                              id="textAlamat"
                                              class="form-control"
                                              rows="1">{{ old('textAlamat') }}</textarea>

                                    @error('textAlamat')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="textEmail">Email</label>
                                    <input type="email"
                                           name="textEmail"
                                           id="textEmail"
                                           class="form-control"
                                           value="{{ old('textEmail') }}">

                                    @error('textEmail')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="textPassword">Password</label>
                                    <input type="password"
                                           name="textPassword"
                                           id="textPassword"
                                           class="form-control">

                                    @error('textPassword')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>

                            {{-- BUTTON --}}
                            <div class="col-md-12 col-sm-12">
                                <button type="submit" class="btn btn-success btn-md float-right">
                                    <li class="fa fa-save"></li> Simpan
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