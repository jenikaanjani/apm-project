@extends('layouts.layoutadmin')
@section('title', 'Kategori')
@section('title-page', 'Kategori')
@section('breadcrumb', 'Kategori | Create')
@section('content')
<section class="content">

    <div class="row">
        <div class="col-12">

            <div class="card">

                <div class="card-header">

                    <h3 class="card-title">Form Add Data Kategori</h3>

                    <a href="/kategori"
                       class="btn float-right btn-warning btn-md">

                        <li class="fa fa-undo"></li>
                        Kembali

                    </a>

                </div>

                <div class="card-body">

                    <form action="/kategori" method="POST">

                        @csrf

                        <div class="form-group">

                            <label>Nama Kategori</label>

                            <input type="text"
                                   name="textNamaKategori"
                                   value="{{ old('textNamaKategori') }}"
                                   class="form-control">

                            @error('textNamaKategori')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label>Deskripsi</label>

                            <textarea name="textDeskripsi"
                                      class="form-control">{{ old('textDeskripsi') }}</textarea>

                            @error('textDeskripsi')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        <button type="submit"
                                class="btn btn-success">

                            <li class="fa fa-save"></li>
                            Simpan

                        </button>

                    </form>

                </div>

            </div>

        </div>
    </div>

</section>

@endsection