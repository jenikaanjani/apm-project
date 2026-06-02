@extends('layouts.layoutadmin')
@section('title', 'Detail Masyarakat')
@section('title-page', 'Detail Masyarakat')
@section('breadcrumb', 'Masyarakat | Detail')
@section('content')
<section class="content">

    <div class="card">

        <div class="card-header">

            <h3 class="card-title">Detail Data Masyarakat</h3>

            <a href="/masyarakat"
               class="btn btn-warning float-right">
                Kembali
            </a>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="30%">NIK</th>
                    <td>{{ $dataMasyarakat->nik }}</td>
                </tr>

                <tr>
                    <th>Nama</th>
                    <td>{{ $dataMasyarakat->name }}</td>
                </tr>

                <tr>
                    <th>Jenis Kelamin</th>
                    <td>{{ $dataMasyarakat->jeniskelamin }}</td>
                </tr>

                <tr>
                    <th>Alamat</th>
                    <td>{{ $dataMasyarakat->alamat }}</td>
                </tr>

                <tr>
                    <th>No Telepon</th>
                    <td>{{ $dataMasyarakat->notelepon }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $dataMasyarakat->email }}</td>
                </tr>

            </table>

        </div>

    </div>

</section>

@endsection