@extends('template.user')
@section('title', $wisata->nama . ' - Wisata Banyuwangi')

@push('meta')
    <meta name="description" content="{{ Str::limit(strip_tags($wisata->deskripsi), 150) }}">
    <meta name="keywords" content="Wisata Banyuwangi, {{ $wisata->nama }}, {{ $wisata->kategori }}, {{ $wisata->alamat }}">
@endpush

@section('content')
<style>
    .rating {
        direction: rtl;
        font-size: 24px;
        unicode-bidi: bidi-override;
        display: inline-flex;
    }

    .rating input {
        display: none;
    }

    .rating label {
        color: #ccc;
        cursor: pointer;
    }

    .rating input:checked ~ label,
    .rating label:hover,
    .rating label:hover ~ label {
        color: #ffc107;
    }

    .rating-display {
        font-size: 20px;
        color: #f1c40f;
    }

    .review-box {
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 15px;
        margin-top: 15px;
    }

    .review-box .name {
        font-weight: 600;
        font-size: 15px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .review-box .stars {
        color: #f1c40f;
        font-size: 14px;
        margin-left: 10px;
    }

    .review-box .comment {
        font-size: 14px;
        margin-top: 5px;
    }
</style>

<div class="container mt-5 mb-5">
    <div class="row">
        {{-- Kolom kiri --}}
        <div class="col-md-6">
            <h3>Informasi Wisata</h3>
            <img src="{{ asset('storage/public/wisata/' . $wisata->foto) }}" width="100%" class="mb-3 rounded">
            <table class="table table-bordered">
                <tr><th>Kategori wisata</th><td>{{ $wisata->kategori }}</td></tr>
                <tr><th>Nama Wisata</th><td>{{ $wisata->nama }}</td></tr>
                <tr><th>Alamat</th><td>{{ $wisata->alamat }}</td></tr>
                <tr><th>Deskripsi</th><td>{{ $wisata->deskripsi }}</td></tr>
                <tr><th>Harga Tiket Hari Biasa</th><td>Rp. {{ number_format($wisata->harga_weekday, 0, ',', '.') }}</td></tr>
                <tr><th>Harga Tiket Akhir Pekan</th><td>Rp. {{ number_format($wisata->harga_weekend, 0, ',', '.') }}</td></tr>
                <tr>
                    <th>Harga Tanggal Merah</th>
                    <td>Rp. {{ number_format($wisata->harga_weekend, 0, ',', '.') }}<br>
                        <small class="text-muted">(Mengikuti harga akhir pekan)</small>
                    </td>
                </tr>
                <tr><th>Jam Buka</th><td>{{ $wisata->jam_buka }}</td></tr>
                <tr><th>Jam Tutup</th><td>{{ $wisata->jam_tutup }}</td></tr>
            </table>

            {{-- Display rating rata-rata --}}
            <h5 class="mt-4">Rating Pengunjung</h5>
            @php $avg = round($wisata->rating, 1); @endphp
            <div class="rating-display mb-2">
                @for ($i = 1; $i <= 5; $i++)
                    {!! $i <= $avg ? '&#9733;' : '&#9734;' !!}
                @endfor
                <span>({{ $avg }} dari 5)</span>
            </div>

            {{-- Form kirim rating --}}
            <form action="{{ route('user.wisata.rating', $wisata->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nama Anda (opsional)</label>
                    <input type="text" name="nama" class="form-control" placeholder="Contoh: Budi">
                </div>

                <div class="form-group">
                    <label>Rating</label>
                    <div class="rating mb-2">
                        @for ($i = 5; $i >= 1; $i--)
                            <input type="radio" name="rating" value="{{ $i }}" id="rate-{{ $i }}">
                            <label for="rate-{{ $i }}">&#9733;</label>
                        @endfor
                    </div>
                </div>

                <div class="form-group">
                    <label>Komentar (opsional)</label>
                    <textarea name="komentar" rows="3" class="form-control" placeholder="Tulis ulasan Anda..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-sm">Kirim Ulasan</button>
            </form>
        </div>

        {{-- Kolom kanan --}}
        <div class="col-md-6">
            <h3>Lokasi</h3>
            <iframe
                width="100%" height="400" frameborder="0" style="border:0"
                src="https://www.google.com/maps?q={{ $wisata->latitude }},{{ $wisata->longitude }}&hl=es;z=14&output=embed"
                allowfullscreen>
            </iframe>

            {{-- Tampilkan ulasan --}}
            <div class="mt-4 p-3 rounded shadow-sm bg-white border">
                <h5 class="mb-3">Ulasan Pengunjung</h5>

                @if($wisata->reviews && $wisata->reviews->isNotEmpty())
                    @foreach($wisata->reviews->sortByDesc('created_at') as $review)
                        <div class="review-box">
                            <div class="name">
                                <div>{{ $review->nama ?? 'Anonim' }}</div>
                                <div class="stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        {!! $i <= $review->rating ? '&#9733;' : '&#9734;' !!}
                                    @endfor
                                </div>
                            </div>
                            @if($review->komentar)
                                <div class="comment">{{ $review->komentar }}</div>
                            @endif
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">Belum ada ulasan dari pengunjung.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
