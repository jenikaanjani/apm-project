@extends('layouts.layoutadmin')
@section('title', 'Masyarakat')
@section('title-page', 'Masyarakat')
@section('breadcrumb', 'Masyarakat | Edit')

@section('content')

<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">

            <div class="card-header">
                <h3 class="card-title">Form Edit Data Masyarakat</h3>

                <a href="/masyarakat" class="btn float-right btn-outline-warning btn-md">
                    <li class="fa fa-undo"></li> Kembali
                </a>
            </div>

            <div class="card-body">
                <form action="/masyarakat/{{ $dataMasyarakat->id }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">

                        <div class="col-md-6 col-sm-12">

                            <div class="form-group">
                                <label for="textNik">NIK</label>
                                <input type="text"
                                       name="textNik"
                                       id="textNik"
                                       class="form-control"
                                       placeholder="Contoh : 320717XXXXXXX"
                                       value="{{ $dataMasyarakat->nik }}">
                            </div>

                            <div class="form-group">
                                <label for="textNama">Nama</label>
                                <input type="text"
                                       name="textNama"
                                       id="textNama"
                                       class="form-control"
                                       placeholder="Nama Lengkap"
                                       value="{{ $dataMasyarakat->name }}">
                            </div>

                        <div class="form-group">
                            <label for="selectJenisKelamin">Jenis Kelamin</label>
                            <select name="selectJenisKelamin" id="selectJenisKelamin" class="form-control">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-Laki" {{ $dataMasyarakat->jeniskelamin == 'Laki-Laki' ? 'selected' : '' }}> Laki-Laki </option>
                            <option value="Perempuan" {{ $dataMasyarakat->jeniskelamin == 'Perempuan' ? 'selected' : '' }}> Perempuan </option>
                            </select>
                        </div>

                            <div class="form-group">
                                <label for="textNoTelepon">No Telepon</label>
                                <input type="text" class="form-control" id="textNoTelepon" name="textNoTelepon" value="{{ $dataMasyarakat->notelepon }}">
                            </div>

                        </div>

                        <div class="col-md-6 col-sm-12">

                            <div class="form-group">
                                <label for="textAlamat">Alamat</label>
                                <textarea name="textAlamat"
                                          id="textAlamat"
                                          rows="3"
                                          class="form-control">{{ $dataMasyarakat->alamat }}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="textEmail">Email</label>
                                <input type="email"
                                       name="textEmail"
                                       class="form-control"
                                       id="textEmail"
                                       value="{{ $dataMasyarakat->email }}">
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

                                <small class="text-muted">
                                    Isi password hanya jika ingin mengganti password.
                                </small>
                            </div>

                        </div>

                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success btn-md float-right">
                            <li class="fa fa-save"></li> Simpan </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</section>

<script>
function lihatPassword() {
    var passwordInput = document.getElementById("textPassword");

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
    } else {
        passwordInput.type = "password";
    }    
}
</script>

@endsection
