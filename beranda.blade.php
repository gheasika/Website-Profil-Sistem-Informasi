@extends('layouts.profil')

@section('title', 'Beranda')

@section('content')
<section class="hero">
    <span class="tag">Kenali Program Studi Kami</span>
    <h1>Program Studi Sistem Informasi</h1>
    <p>
        Menggabungkan teknologi informasi dan proses bisnis
        untuk menciptakan solusi digital yang bermanfaat.
    </p>

    <button type="button" id="tombolInfo" class="btn">
    Klik untuk Informasi
    </button>
</section>

<section class="section">
    <h2>Mengapa Sistem Informasi?</h2>
    <div class="card-grid">
        <x-info-card
            title="Teknologi"
            description="Mempelajari pengembangan aplikasi dan pengelolaan teknologi informasi."
        />

        <x-info-card
            title="Bisnis"
            description="Memahami kebutuhan bisnis dan proses kerja organisasi."
        />

        <x-info-card
            title="Inovasi"
            description="Mengembangkan solusi digital untuk berbagai permasalahan."
        />
    </div>
</section>
@endsection
