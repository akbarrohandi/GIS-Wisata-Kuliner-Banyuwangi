@extends('template.user')
@section('title', 'Peta Wisata & Kuliner Banyuwangi')

@push('meta')
    <meta name="description" content="Lihat peta interaktif lokasi wisata dan kuliner Banyuwangi secara lengkap.">
    <meta name="keywords" content="Peta Banyuwangi, wisata Banyuwangi, kuliner Banyuwangi, destinasi Banyuwangi">
@endpush

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<style>
    #map {
        height: 100vh;
        width: 100%;
        border-radius: 10px;
        border: 1px solid #ccc;
    }

    .filter-box {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
        font-size: 14px;
    }

    .filter-box label {
        font-weight: 600;
        color: #003f88;
    }

    .leaflet-popup-content {
        font-size: 14px;
    }

    .title-icon {
        font-size: 1.5rem;
        margin-right: 10px;
    }

    .fa-star {
        margin-right: 2px;
    }
</style>

<div class="container-fluid mt-4 mb-5">
    <h4 class="text-center font-weight-bold mb-4">
        <span class="title-icon">🗺️</span>Peta Lokasi Wisata & Kuliner Banyuwangi
    </h4>

    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="filter-box">
                <input type="text" id="search" class="form-control mb-3" placeholder="🔍 Cari nama tempat..." onkeyup="filterMarkers()">

                <label>🧭 Filter Wisata</label>
                @foreach($kategoriWisata as $kat)
                    <div>
                        <input type="checkbox" class="filter-wisata" value="{{ $kat }}">
                        {{ $kat }} ({{ $wisata->where('kategori', $kat)->count() }})
                    </div>
                @endforeach

                <hr>

                <label>🍽️ Filter Kuliner</label>
                @foreach($kategoriKuliner as $kat)
                    <div>
                        <input type="checkbox" class="filter-kuliner" value="{{ $kat }}">
                        {{ $kat }} ({{ $kuliner->where('kategori', $kat)->count() }})
                    </div>
                @endforeach

                <button onclick="filterMarkers()" class="btn btn-primary btn-sm w-100 mt-3">
                    🔵 Terapkan Filter
                </button>
            </div>
        </div>

        <div class="col-md-9">
            <div id="map"></div>
        </div>
    </div>
</div>

{{-- Simpan data wisata & kuliner ke JSON --}}
<script id="data-wisata" type="application/json">
    {!! json_encode($wisata) !!}
</script>
<script id="data-kuliner" type="application/json">
    {!! json_encode($kuliner) !!}
</script>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
    const wisata = JSON.parse(document.getElementById('data-wisata').textContent);
    const kuliner = JSON.parse(document.getElementById('data-kuliner').textContent);

    let map = L.map('map').setView([-8.2186, 114.3675], 10);
    let allMarkers = [];

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors'
    }).addTo(map);

    function renderStars(rating) {
        let stars = '';
        for (let i = 1; i <= 5; i++) {
            stars += `<i class="fas fa-star ${i <= rating ? 'text-warning' : 'text-secondary'}"></i>`;
        }
        return stars;
    }

    function renderMarker(item, type) {
        let iconColor = type === 'wisata' ? 'blue' : 'red';

        let marker = L.marker([item.latitude, item.longitude], {
            icon: L.icon({
                iconUrl: `https://maps.google.com/mapfiles/ms/icons/${iconColor}-dot.png`,
                iconSize: [32, 32],
                iconAnchor: [16, 32],
                popupAnchor: [0, -32]
            })
        });

        let foto = item.foto ? `/storage/public/${type}/${item.foto}` : '';
        let harga = type === 'wisata'
            ? `<div style="margin-top: 5px;">
                    <strong style="color:green;">Harga Weekday:</strong> Rp. ${parseInt(item.harga_weekday).toLocaleString('id-ID')}<br>
                    <strong style="color:red;">Weekend:</strong> Rp. ${parseInt(item.harga_weekend).toLocaleString('id-ID')}<br>
                    <strong style="color:#ff5722;">Tanggal Merah:</strong> Rp. ${parseInt(item.harga_weekend).toLocaleString('id-ID')}
                    <br><small class="text-muted">(Mengikuti harga weekend)</small>
               </div>`
            : `<div style="margin-top: 5px;">
                    <strong style="color:green;">Harga Min:</strong> Rp. ${parseInt(item.harga_min).toLocaleString('id-ID')}<br>
                    <strong style="color:red;">Harga Max:</strong> Rp. ${parseInt(item.harga_max).toLocaleString('id-ID')}
               </div>`;

        let deskripsi = item.deskripsi.length > 100 ? item.deskripsi.substring(0, 100) + '...' : item.deskripsi;
        let detailUrl = type === 'wisata' ? `/wisata/${item.id}` : `/kuliner/${item.id}`;
        let avgRating = item.rating ?? 0;
        let roundedRating = Math.round(avgRating);

        let popupContent = `
            <div style="max-width: 270px; font-family: 'Segoe UI', sans-serif;">
                ${foto ? `<img src="${foto}" alt="${item.nama}" style="width:100%; height:auto; border-radius:8px; margin-bottom:10px; box-shadow:0 2px 8px rgba(0,0,0,0.15);">` : ''}
                <h6 style="margin:0 0 5px;font-weight:bold;font-size:16px;color:#2c3e50;">
                    ${item.nama}
                    <div style="font-size:14px;">${renderStars(roundedRating)} <small>(${avgRating.toFixed(1)})</small></div>
                </h6>
                <p style="margin:0 0 5px;font-style:italic;color:#7f8c8d;">${item.kategori}</p>
                <p style="margin:0 0 5px;"><strong>📍 Alamat:</strong> ${item.alamat}</p>
                ${harga}
                <p style="margin:0;"><strong>📝 Deskripsi:</strong><br>${deskripsi}</p>
                <a href="${detailUrl}" class="btn btn-sm btn-primary mt-2" target="_blank">🔍 Lihat Detail</a>
            </div>
        `;

        marker.bindPopup(popupContent);
        marker.addTo(map);

        marker.nama = item.nama.toLowerCase();
        marker.kategori = item.kategori;
        marker.jenis = type;

        allMarkers.push(marker);
    }

    wisata.forEach(w => renderMarker(w, 'wisata'));
    kuliner.forEach(k => renderMarker(k, 'kuliner'));

    function filterMarkers() {
        const cari = document.getElementById('search').value.toLowerCase();

        const filterWisata = Array.from(document.querySelectorAll('.filter-wisata:checked')).map(e => e.value.trim().toLowerCase());
        const filterKuliner = Array.from(document.querySelectorAll('.filter-kuliner:checked')).map(e => e.value.trim().toLowerCase());

        const adaFilterWisata = filterWisata.length > 0;
        const adaFilterKuliner = filterKuliner.length > 0;
        const tidakAdaFilter = !adaFilterWisata && !adaFilterKuliner;

        allMarkers.forEach(marker => {
            const cocokNama = marker.nama.includes(cari);
            const kategoriMarker = marker.kategori.trim().toLowerCase();

            let cocokKategori = false;
            if (marker.jenis === 'wisata') {
                cocokKategori = adaFilterWisata && filterWisata.includes(kategoriMarker);
            } else if (marker.jenis === 'kuliner') {
                cocokKategori = adaFilterKuliner && filterKuliner.includes(kategoriMarker);
            }

            const tampilkan = tidakAdaFilter
                ? cocokNama
                : (cocokNama && cocokKategori);

            if (tampilkan) {
                if (!map.hasLayer(marker)) map.addLayer(marker);
            } else {
                if (map.hasLayer(marker)) map.removeLayer(marker);
            }
        });
    }

    setTimeout(() => {
        map.invalidateSize();
    }, 300);
</script>
@endsection
