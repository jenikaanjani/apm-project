@extends('layouts.layoutadmin')
@section('title', 'Kategori')
@section('title-page', 'Kategori')
@section('breadcrumb', 'Kategori | Index')
@section('content')
<section class="content">

    <div class="row">
        <div class="col-12">

            <div class="card">

                <div class="card-header">

                    <h3 class="card-title">Data Kategori</h3>

                    <a href="/kategori/create"
                       class="btn float-right btn-outline-primary">

                        <li class="fa fa-plus"></li>
                        Add Data Kategori

                    </a>

                </div>

                <div class="card-body">

                    <table id="example1"
                           class="table table-bordered table-striped">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($dataKategori as $kategori)

                            <tr>

                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $kategori->namakategori }}</td>
                                <td>{{ $kategori->deskripsi }}</td>

                                <td>

                                    <a href="/kategori/{{ $kategori->id }}/edit"
                                       class="btn btn-warning btn-xs">

                                        <li class="fa fa-edit"></li>

                                    </a>

                                    <form action="/kategori/{{ $kategori->id }}"
                                          method="POST"
                                          style="display:inline-block">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-xs"
                                                onclick="return confirm('Yakin hapus data?')">

                                            <li class="fa fa-trash"></li>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </div>

</section>

@endsection