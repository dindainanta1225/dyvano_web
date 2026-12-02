@extends('layouts.public')

@section('title', 'Tentang Kami - DYNOVA')

@section('content')
    <section class="about-head">
        <div>
            <span class="eyebrow">TENTANG DYNOVA</span>
            <h1>Satu pusat.<br>Banyak dunia baru.</h1>
            <p class="lead">DYNOVA adalah Game Release Center untuk memperkenalkan dan merilis game 3D orisinal karya tim kami.</p>
            <p>Temukan game, ikuti perkembangannya, dan mulai pengalaman bermain berikutnya dalam satu tempat.</p>
        </div>
        <div class="brand-showcase">
            <img class="mark" src="{{ asset('images/dynova-logo.png') }}" alt="">
            <img class="name" src="{{ asset('images/dynova-name.png') }}" alt="DYNOVA">
            <span>GAME RELEASE CENTER</span>
        </div>
    </section>

    <section class="vm-grid">
        <article class="card vm-card">
            <span class="eyebrow">01 / VISI</span>
            <h2>Dunia baru dari ide orisinal</h2>
            <p>Menjadi ruang bagi kreativitas tim untuk berkembang menjadi pengalaman game 3D yang menarik dan mudah dijangkau.</p>
        </article>
        <article class="card vm-card">
            <span class="eyebrow">02 / MISI</span>
            <h2>Dari karya, untuk pemain</h2>
            <p>Menghadirkan game inovatif, membagikan informasi rilis yang jelas, dan mempertemukan karya tim dengan para pemain.</p>
        </article>
    </section>

    <section class="journey">
        <h2>Pengalaman bermain dimulai di sini.</h2>
        <div class="journey-grid">
            <div><h3>Jelajahi</h3><p>Telusuri koleksi game 3D.</p></div>
            <div><h3>Temukan</h3><p>Kenali cerita dan detail game.</p></div>
            <div><h3>Mainkan</h3><p>Akses game yang sudah dirilis.</p></div>
        </div>
    </section>
@endsection
