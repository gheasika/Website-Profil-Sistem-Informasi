@extends('layouts.profil')

@section('title', 'Tentang')

@section('content')
<section class="page-heading">
    <span class="tag">Tentang Kami</span>
    <h1>Mengenal Sistem Informasi</h1>
    <p>
        Program studi yang mempelajari pemanfaatan teknologi
        untuk mendukung kebutuhan informasi dan bisnis.
    </p>
</section>

<section class="section">
    <h2>Informasi Program Studi</h2>

    <div class="card-grid">
        <x-info-card
            title="Bidang Pembelajaran"
            description="Analisis sistem, basis data, pemrograman, dan pengelolaan informasi."
        />

        <x-info-card
            title="Tujuan"
            description="Mempersiapkan mahasiswa agar mampu merancang solusi sistem informasi."
        />
    </div>
</section>
@endsection
