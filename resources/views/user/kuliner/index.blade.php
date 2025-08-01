@extends('template.user')
@section('title', 'Data Kuliner')

@section('content')
<style>
    .header-title {
        text-align: center;
        font-weight: 600;
        margin-top: 30px;
    }

    .sub-title {
        text-align: center;
        font-size: 14px;
        color: #666;
        margin-bottom: 30px;
    }

    .table-custom th {
        background-color: #f7f739;
        color: #000;
        text-align: center;
        vertical-align: middle;
    }

    .table-custom td {
        vertical-align: middle;
    }

    .btn-detail {
        background-color: #003f88;
        color: #fff;
        font-size: 13px;
        padding: 6px 12px;
        border-radius: 4px;
        text-decoration: none;
    }

    .btn-detail:hover {
        background-color: #002e6f;
        color: #fff;
    }

    @media (max-width: 768px) {
        .table-responsive {
            font-size: 13px;
        }
    }
</style>

<div class="container mt-5 mb-5">
    <h2 class="header-title">Data Kuliner</h2>
    <p class="sub-title">Halaman ini memuat informasi Tempat Kuliner di Kabupaten Banyuwangi</p>

    <div class="table-responsive">
        <table class="table table-bordered table-custom">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Kuliner</th>
                    <th>Alamat</th>
                    <th>Daftar Menu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kuliner as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->nama ?? '-' }}</td>
                    <td>{{ $item->alamat ?? '-' }}</td>
                    <td>{!! nl2br(e($item->menu)) !!}</td>
                    <td class="text-center">
                        {{-- Debug slug --}}
                        @if(empty($item->slug))
                            <span class="text-danger">Slug tidak tersedia</span>
                        @else
                            <a href="{{ route('user.kuliner.show', ['slug' => $item->slug]) }}" class="btn-detail">
                                <i class="fas fa-map-marker-alt"></i> Detail dan Lokasi
                            </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada data kuliner yang tersedia.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
