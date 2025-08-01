@extends('template.user')
@section('title', $kuliner->nama . ' - Kuliner Banyuwangi')

@push('meta')
    <meta name="description" content="{{ Str::limit($kuliner->deskripsi, 150) }}">
    <meta name="keywords" content="Kuliner Banyuwangi, {{ $kuliner->nama }}, {{ $kuliner->kategori }}, makanan khas, {{ $kuliner->alamat }}">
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
            <h3>Informasi Kuliner</h3>
            <img src="{{ asset('storage/public/kuliner/' . $kuliner->foto) }}" width="100%" class="mb-3 rounded">
            <table class="table table-bordered">
                <tr><th>Kategori Kuliner</th><td>{{ $kuliner->kategori }}</td></tr>
                <tr><th>Nama Kuliner</th><td>{{ $kuliner->nama }}</td></tr>
                <tr><th>Alamat</th><td>{{ $kuliner->alamat }}</td></tr>
                <tr><th>Menu</th><td>{{ $kuliner->menu }}</td></tr>
                <tr><th>Deskripsi</th><td>{{ $kuliner->deskripsi }}</td></tr>
                <tr><th>Harga Min</th><td>Rp. {{ number_format($kuliner->harga_min, 0, ',', '.') }}</td></tr>
                <tr><th>Harga Max</th><td>Rp. {{ number_format($kuliner->harga_max, 0, ',', '.') }}</td></tr>
                <tr><th>Jam Buka</th><td>{{ $kuliner->jam_buka }}</td></tr>
                <tr><th>Jam Tutup</th><td>{{ $kuliner->jam_tutup }}</td></tr>
            </table>

            {{-- Display rating rata-rata --}}
            <h5 class="mt-4">Rating Pengunjung</h5>
            @php $avg = round($kuliner->rating, 1); @endphp
            <div class="rating-display mb-2">
                @for ($i = 1; $i <= 5; $i++)
                    {!! $i <= $avg ? '&#9733;' : '&#9734;' !!}
                @endfor
                <span>({{ $avg }} dari 5)</span>
            </div>

            {{-- Form kirim rating --}}
            <form action="{{ route('user.kuliner.rating', $kuliner->id) }}" method="POST">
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
                src="https://www.google.com/maps?q={{ $kuliner->latitude }},{{ $kuliner->longitude }}&hl=es;z=14&output=embed"
                allowfullscreen>
            </iframe>

            {{-- Tampilkan ulasan --}}
            <div class="mt-4 p-3 rounded shadow-sm bg-white border">
                <h5 class="mb-3">Ulasan Pengunjung</h5>

                @if($kuliner->reviews && $kuliner->reviews->isNotEmpty())
                    @foreach($kuliner->reviews->sortByDesc('created_at') as $review)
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
