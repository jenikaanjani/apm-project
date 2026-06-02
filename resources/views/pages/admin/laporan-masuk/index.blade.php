@extends('layouts.layoutadmin')
@section('title', 'LaporanMasuk')
@section('title-page', 'LaporanMasuk')
@section('breadcrumb', 'LaporanMasuk | Index')

@section('content')
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Data Laporan Masuk</h3>
                </div>

                <div class="card-body">

                    {{-- FILTER --}}
                    <div class="row mb-3">

                        <div class="col-md-3">
                            <label>Status</label>
                            <select id="filterStatus" class="form-control">
                                <option value="">-- Semua Status --</option>
                                <option value="New">New</option>
                                <option value="Process">Process</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label>Kategori</label>
                            <select id="filterKategori" class="form-control">
                                <option value="">-- Semua Kategori --</option>
                                <option value="Pencemaran">Pencemaran</option>
                                <option value="Kekerasan">Kekerasan</option>
                            </select>
                        </div>

                    </div>

                    <hr>

                    {{-- TABLE --}}
                    <table id="example5" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tanggal</th>
                                <th>Judul</th>
                                <th>Nama Pengadu</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>

                </div>

            </div>
        </div>
    </div>
</section>
@endsection
@section('js')
<script type="text/javascript">
$(document).ready(function () {

    const table = $('#example5').DataTable({
        pageLength: 10,
        lengthMenu: [
            [10, 25, 50, 100],
            [10, 25, 50, 100]
        ],
        processing: true,
        serverSide: true,

        ajax: {
            url: "{{ url('getDetailLaporan') }}",
            type: "POST",
            headers: {
                 'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
        },

        columnDefs: [

            {
                targets: "_all",
                visible: true
            },

            {
                targets: 0,
                class: "text-nowrap",
                render: function (data, type, row, meta) {
                    return row.id;
                }
            },

            {
                targets: 1,
                class: "text-nowrap",
                render: function (data, type, row, meta) {
                    return row.tanggalpengaduan;
                }
            },

            {
                targets: 2,
                class: "text-nowrap",
                render: function (data, type, row, meta) {
                    return row.judul;
                }
            },

            {
                targets: 3,
                class: "text-nowrap",
                render: function (data, type, row, meta) {
                    return row.name;
                }
            },

            {
                targets: 4,
                class: "text-nowrap",
                render: function (data, type, row, meta) {
                    return row.namakategori;
                }
            },

            {
                targets: 5,
                class: "text-nowrap",
                render: function (data, type, row, meta) {
                    return row.status;
                }
            },

            {
                targets: 6,
                class: "text-nowrap",
                render: function (data, type, row, meta) {
                    return `<a href="/laporan-masuk/detail/${row.id}" class="btn btn-primary btn-xs"><li class="fa fa-list"></li></a>
                    `;
                }
            }
        ]
    });

});
</script>
@endsection