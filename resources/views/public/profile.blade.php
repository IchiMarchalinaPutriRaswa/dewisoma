@extends('layouts.public')
@section('title', 'Profil Desa')
@section('content')
<section class="page-hero">
    <div class="container">
        <div class="eyebrow">PROFIL DESA</div>
        <h1>Mengenal Desa Somongari.</h1>
        <p>Desa wisata di Kecamatan Kaligesing, Kabupaten Purworejo, dengan potensi alam, budaya, sejarah, dan hasil bumi masyarakat.</p>
    </div>
</section>
<section class="content-section">
    <div class="container split-grid">
        <div class="split-image"><img src="{{ asset('images/jolenan.jpg') }}" alt="Festival Jolenan Somongari — kirab jolen dan hasil bumi" style="width:100%;height:100%;object-fit:cover"></div>
        <div class="split-copy">
            <div class="eyebrow">IDENTITAS DESA</div>
            <h2>Tradisi yang hidup bersama masyarakat.</h2>
            <p>Desa Somongari memiliki kekayaan potensi yang dapat dikenalkan kepada pengunjung melalui pengalaman wisata berbasis alam, budaya, sejarah, dan pemberdayaan masyarakat.</p>
            <p>Festival Jolenan merupakan tradisi masyarakat sebagai ungkapan rasa syukur atas hasil bumi. Selain itu, Somongari juga memiliki jejak sejarah W.R. Soepratman dan potensi wisata alam Curug Silangit.</p>
            <p>Website ini menjadi media informasi dan layanan pengelolaan wisata agar informasi desa dan potensi lokal lebih mudah diakses.</p>
        </div>
    </div>
</section>
@endsection
