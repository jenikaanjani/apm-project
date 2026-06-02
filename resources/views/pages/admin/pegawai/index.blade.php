@extends('layouts.layoutadmin')
@section('title', 'Pegawai')
@section('title-page', 'Pegawai')
@section('breadcrumb', 'Pegawai | Index')
@section('content')
<section class="content">
    <div class="row">
        <div class="col-12">

            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Data Pegawai</h3>

                    <a href="/pegawai/create"
                       class="btn float-right btn-outline-secondary btn-md">
                        <li class="fa fa-plus"></li>
                        Add Data Pegawai
                    </a>
                </div>

                <div class="card-body">

                    <table id="example1"
                           class="table table-bordered table-striped">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($dataPegawai as $pegawai)

                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $pegawai->nik }}</td>
                                <td>{{ $pegawai->name }}</td>
                                <td>{{ $pegawai->role }}</td>

                                <td>

                                    <a href="/pegawai/{{ $pegawai->id }}/edit"
                                       class="btn btn-warning btn-xs"
                                       title="Edit Pegawai">
                                        <li class="fa fa-edit"></li>
                                    </a>

                                    <form action="/pegawai/{{ $pegawai->id }}"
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