@extends('template.main')
@section('title', 'Data Kuliner')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" />
<style>
    .dataTables_paginate .paginate_button {
        padding: 4px 8px !important;
        font-size: 13px;
        border-radius: 4px;
        margin: 0 2px;
    }

    .dataTables_paginate .paginate_button.current {
        background-color: #003f88 !important;
        color: #fff !important;
    }

    .dataTables_paginate .paginate_button:hover {
        background-color: #002f6c !important;
        color: #fff !important;
    }
</style>
@endpush

@section('content')

<style>
    .content-wrapper {
        background-color: #f4ebf2;
        padding: 40px;
        min-height: 100vh;
    }

    .card-custom {
        background-color: #ffffff;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .card-custom h5 {
        font-weight: 700;
        font-size: 22px;
        color: #003f88;
        margin-bottom: 20px;
    }

    .btn-tambah {
        background-color: #28a745;
        color: #fff;
        padding: 8px 16px;
        font-size: 14px;
        font-weight: 600;
        border-radius: 6px;
        text-decoration: none;
        display: inline-block;
        transition: 0.3s;
    }

    .btn-tambah:hover {
        background-color: #218838;
        text-decoration: none;
        color: white;
    }

    .controls-bar {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        align-items: center;
        margin-bottom: 20px;
    }

    .search-box input {
        padding: 6px 12px;
        border-radius: 6px;
        border: 1px solid #ccc;
        width: 220px;
        font-size: 14px;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .table-custom {
        min-width: 1200px;
        border-collapse: collapse;
        width: 100%;
        font-size: 14px;
        border: 1px solid #dee2e6;
        background-color: #fff;
    }

    .table-custom thead th {
        background-color: #fff176;
        border: 1px solid #dee2e6;
        text-align: center;
        font-weight: 600;
        padding: 10px;
    }

    .table-custom tbody td {
        border: 1px solid #dee2e6;
        padding: 10px;
        text-align: center;
        vertical-align: middle;
    }

    .table-custom img {
        width: 75px;
        height: 60px;
        border-radius: 6px;
        object-fit: cover;
    }

    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 6px;
    }

    .btn-edit {
        background-color: #ffc107;
        color: white;
        border-radius: 6px;
        padding: 6px 10px;
    }

    .btn-edit:hover {
        background-color: #e0a800;
    }

    .btn-delete {
        background-color: #dc3545;
        color: white;
        border-radius: 6px;
        padding: 6px 10px;
    }

    .btn-delete:hover {
        background-color: #c82333;
    }

    @media (max-width: 768px) {
        .controls-bar {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
    }
</style>

<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-body">
                    <h5>Data Kuliner Kabupaten Banyuwangi</h5>

                    <!-- CONTROL BAR -->
                    <div class="controls-bar">
                        <a href="{{ route('kuliner.create') }}" class="btn-tambah">
                            <i class="fas fa-plus"></i> Tambah Data
                        </a>

                        <div class="search-box">
                            <label for="customSearch" class="me-2 fw-semibold">Search:</label>
                            <input type="text" id="customSearch" placeholder="Cari kuliner...">
                        </div>
                    </div>

                    <!-- TABLE -->
                    <div class="table-wrapper">
                        <table class="table table-custom display nowrap" id="kulinerTable" style="width:100%">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Foto</th>
                                    <th>Kategori</th>
                                    <th>Nama Kuliner</th>
                                    <th>Alamat</th>
                                    <th>Deskripsi</th>
                                    <th>Menu</th>
                                    <th>Jam Buka</th>
                                    <th>Jam Tutup</th>
                                    <th>Harga Minimal</th>
                                    <th>Harga Maksimal</th>
                                    <th>Latitude</th>
                                    <th>Longitude</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kuliner as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        @if($item->foto)
                                            <img src="{{ asset('storage/public/kuliner/' . $item->foto) }}" alt="foto">
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->kategori }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td class="text-left" title="{{ $item->alamat }}">
                                        {{ \Illuminate\Support\Str::limit($item->alamat, 30) }}
                                    </td>
                                    <td class="text-left" title="{{ $item->deskripsi }}">
                                        {{ \Illuminate\Support\Str::limit($item->deskripsi, 30) }}
                                    </td>
                                    <td title="{{ $item->menu }}">
                                        {{ \Illuminate\Support\Str::limit($item->menu, 30) }}
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($item->jam_buka)->format('H:i') }}</td>     
                                    <td>{{ \Carbon\Carbon::parse($item->jam_tutup)->format('H:i') }}</td>
                                    <td>Rp. {{ number_format($item->harga_min, 0, ',', '.') }}</td>
                                    <td>Rp. {{ number_format($item->harga_max, 0, ',', '.') }}</td>
                                    <td>{{ $item->latitude }}</td>
                                    <td>{{ $item->longitude }}</td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('kuliner.edit', $item->id) }}" class="btn-edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('kuliner.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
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
</div>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function () {
        var table = $('#kulinerTable').DataTable({
            scrollX: true,
            pageLength: 3,
            dom: 't<"d-flex justify-content-between align-items-center mt-3"lp>',
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                zeroRecords: "Data tidak ditemukan",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Data kosong",
                infoFiltered: "(filter dari _MAX_ total data)",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "Next",
                    previous: "Previous"
                },
            }
        });

        // Custom search box
        $('#customSearch').on('keyup', function () {
            table.search(this.value).draw();
        });
    });
</script>
@endpush

@endsection
