@extends('layouts.app')

@section('judul', 'Beranda')

@section('konten')
<section id="hero">
  <div class="hero-teks">
    <h1>Ulurkan Tangan untuk Kemanusiaan di Palestina</h1>
    <p>Bantu saudara-saudara kita melalui program bantuan medis, pangan, air bersih, dan kebutuhan darurat secara amanah dan transparan.</p>
    <a href="#program-prioritas" class="btn btn-terang">Lihat Program Bantuan &rarr;</a>
  </div>
  <img class="hero-gambar" src="{{ asset('images/hero.svg') }}" alt="Ilustrasi bantuan kemanusiaan" width="480" height="360">
</section>

<section id="info-lembaga">
  <h2>Bersama Hadirkan Bantuan</h2>
  <dl class="info-grid">
    <div class="info-item">
      <dt>Program Aktif</dt>
      <dd>{{ $totalProgram }} program</dd>
    </div>
    <div class="info-item">
      <dt>Total Dana Terkumpul</dt>
      <dd>Rp {{ number_format($totalTerkumpul, 0, ',', '.') }}</dd>
    </div>
    <div class="info-item">
      <dt>Total Target Bantuan</dt>
      <dd>Rp {{ number_format($totalTarget, 0, ',', '.') }}</dd>
    </div>
  </dl>
</section>

<section id="program-prioritas">
  <h2>Program Prioritas Bantuan</h2>
  @forelse ($programs as $program)
    <article>
      <img src="{{ $program->cover_url }}" alt="{{ $program->nama }}" width="480" height="270" loading="lazy">
      <h3>{{ $program->nama }}</h3>
      <p>{{ \Illuminate\Support\Str::limit($program->deskripsi, 150) }}</p>
      <div class="home-progress">
        <div class="api-meta">
          <span>{{ $program->kategori }}</span>
          <span>{{ $program->persen }}%</span>
        </div>
        <div class="api-bar" role="progressbar" aria-label="Capaian {{ $program->nama }}" aria-valuenow="{{ $program->persen }}" aria-valuemin="0" aria-valuemax="100">
          <span style="width: {{ $program->persen }}%"></span>
        </div>
        <small>Rp {{ number_format($program->terkumpul, 0, ',', '.') }} terkumpul dari Rp {{ number_format($program->target, 0, ',', '.') }}</small>
      </div>
    </article>
  @empty
    <p>Belum ada program bantuan yang tersedia.</p>
  @endforelse
</section>

<section class="home-manage">
  <h2>Kelola Program Bantuan</h2>
  <p>Halaman pengelolaan untuk menambah program, memperbarui informasi, dan mengunggah gambar program.</p>
  <a class="btn" href="{{ route('programs.index') }}">Buka Kelola Program</a>
</section>

<style>
.home-progress{padding:0 1.25rem 1.25rem}.home-progress small{display:block;margin-top:.55rem;color:var(--teks-lembut)}
.home-manage{text-align:center;background:var(--hijau-muda)}.home-manage p{margin-bottom:1.25rem}
#program-prioritas article h3{min-height:2.5rem}
</style>
@endsection
