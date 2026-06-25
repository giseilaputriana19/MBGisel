@extends('layouts.app')

@section('styles')
<style>
#berita-hero{
  background:var(--navy);
  padding:160px 12% 80px;
  position:relative;overflow:hidden;
}
#berita-hero::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 80% 60% at 70% 50%,rgba(18,83,164,0.4),transparent 60%)}
.berita-hero-content{position:relative;z-index:1}
.berita-hero-tag{display:inline-flex;align-items:center;gap:8px;background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.3);color:var(--gold-light);padding:8px 18px;border-radius:100px;font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;margin-bottom:20px}
.berita-hero-content h1{font-family:'Playfair Display',serif;font-size:clamp(36px,5vw,64px);color:var(--putih);font-weight:900;line-height:1.1;margin-bottom:16px}
.berita-hero-content h1 span{background:linear-gradient(135deg,var(--gold),var(--gold-light));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.berita-hero-content p{font-size:16px;color:rgba(255,255,255,0.6);max-width:560px;line-height:1.8}

#berita-main{background:var(--putih);padding:100px 12%;position:relative;overflow:hidden}
#berita-main::before{content:'';position:absolute;right:-150px;top:20%;width:350px;height:350px;border-radius:50%;border:50px solid rgba(10,46,92,0.04)}
#berita-main::after{content:'';position:absolute;left:-100px;bottom:-80px;width:280px;height:280px;border-radius:50%;border:40px solid rgba(201,168,76,0.05)}

/* FEATURED */
.berita-featured{display:grid;grid-template-columns:1.6fr 1fr;gap:24px;margin-top:48px;margin-bottom:56px;position:relative;z-index:1}
.berita-featured-main{border-radius:20px;overflow:hidden;border:1.5px solid #E8EDF5;transition:all .3s;text-decoration:none;display:block}
.berita-featured-main:hover{box-shadow:0 16px 48px rgba(10,46,92,0.1);transform:translateY(-4px);border-color:rgba(18,83,164,0.2)}
.bf-top{background:linear-gradient(135deg,var(--navy),var(--biru-mid));padding:32px;position:relative}
.bf-tag{display:inline-block;background:linear-gradient(135deg,var(--gold),var(--gold-light));color:var(--navy);padding:4px 14px;border-radius:100px;font-size:10px;font-weight:800;letter-spacing:1px;text-transform:uppercase;margin-bottom:12px}
.bf-top-title{font-family:'Playfair Display',serif;font-size:22px;font-weight:900;color:var(--putih);line-height:1.35}
.bf-body{padding:24px}
.bf-desc{font-size:14px;color:var(--abu);line-height:1.7;margin-bottom:16px}
.bf-meta{display:flex;align-items:center;gap:12px;font-size:11px;color:rgba(107,122,153,0.7)}
.bf-read{display:inline-flex;align-items:center;gap:6px;color:var(--biru-mid);font-size:13px;font-weight:700;margin-top:12px}

.berita-side{display:flex;flex-direction:column;gap:16px}
.berita-side-card{border-radius:16px;overflow:hidden;border:1.5px solid #E8EDF5;transition:all .3s;text-decoration:none;background:var(--putih);display:block;padding:20px}
.berita-side-card:hover{border-color:rgba(18,83,164,0.2);box-shadow:0 8px 24px rgba(10,46,92,0.08);transform:translateY(-2px)}
.bsc-tag{font-size:10px;font-weight:700;color:var(--gold);letter-spacing:0.5px;text-transform:uppercase;margin-bottom:6px}
.bsc-title{font-size:14px;font-weight:700;color:var(--navy);line-height:1.4;margin-bottom:8px}
.bsc-desc{font-size:12px;color:var(--abu);line-height:1.6;margin-bottom:8px}
.bsc-meta{font-size:11px;color:var(--abu);display:flex;align-items:center;gap:6px}
.bsc-read{font-size:12px;color:var(--biru-mid);font-weight:700;margin-top:8px;display:flex;align-items:center;gap:4px}

/* GRID */
.berita-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;position:relative;z-index:1}
.berita-card{border-radius:20px;border:1.5px solid #E8EDF5;transition:all .3s;text-decoration:none;display:block;background:var(--putih);overflow:hidden}
.berita-card:hover{box-shadow:0 12px 40px rgba(10,46,92,0.1);transform:translateY(-4px);border-color:rgba(18,83,164,0.2)}
.bc-top{padding:24px 24px 16px;border-bottom:1px solid #F0F4FC}
.bc-tag-pill{display:inline-block;background:rgba(201,168,76,0.12);color:#8B6914;padding:4px 12px;border-radius:100px;font-size:10px;font-weight:800;letter-spacing:0.5px;text-transform:uppercase;margin-bottom:10px}
.bc-title{font-family:'Playfair Display',serif;font-size:16px;color:var(--navy);line-height:1.4;font-weight:700}
.bc-body{padding:16px 24px 20px}
.bc-desc{font-size:13px;color:var(--abu);line-height:1.6;margin-bottom:14px}
.bc-meta{font-size:11px;color:rgba(107,122,153,0.7);display:flex;align-items:center;gap:6px;margin-bottom:10px}
.bc-read{display:inline-flex;align-items:center;gap:6px;color:var(--biru-mid);font-size:12px;font-weight:700}

/* TIPS */
#tips-gizi{background:var(--navy);padding:100px 12%;position:relative;overflow:hidden}
#tips-gizi::before{content:'';position:absolute;top:-150px;right:-150px;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(18,83,164,0.3),transparent 70%)}
.tips-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:48px;position:relative;z-index:1}
.tips-card{background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:28px;transition:all .3s;text-decoration:none;display:block}
.tips-card:hover{border-color:rgba(201,168,76,0.3);background:rgba(255,255,255,0.07);transform:translateY(-4px)}
.tips-icon{font-size:36px;margin-bottom:14px;display:block}
.tips-title{font-family:'Playfair Display',serif;font-size:18px;font-weight:900;color:var(--putih);margin-bottom:8px}
.tips-desc{font-size:13px;color:rgba(255,255,255,0.55);line-height:1.7;margin-bottom:14px}
.tips-read{font-size:12px;color:var(--gold-light);font-weight:700;display:flex;align-items:center;gap:6px}

@media(max-width:900px){
  .berita-featured{grid-template-columns:1fr}
  .berita-grid,.tips-grid{grid-template-columns:1fr 1fr}
  #berita-hero,#berita-main,#tips-gizi{padding-left:6%;padding-right:6%}
}
</style>
@endsection

@section('content')

<div class="divider-gold"></div>

<section id="berita-main">
  <div class="sec-tag">Berita Terkini</div>
  <h2 class="sec-h2">Berita Utama</h2>

  <div class="berita-featured">
    <a href="https://www.bgn.go.id/news/siaran-pers/awal-2026-program-mbg-jangkau-hampir-60-juta-penerima-manfaat" target="_blank" class="berita-featured-main">
      <div class="bf-top">
        <div class="bf-tag">Utama</div>
        <div class="bf-top-title">Awal 2026, Program MBG Jangkau Hampir 60 Juta Penerima Manfaat</div>
      </div>
      <div class="bf-body">
        <div class="bf-desc">Kepala BGN Dadan Hindayana menyampaikan bahwa memasuki 2026, Program MBG kembali diluncurkan dengan 21.102 SPPG aktif dan menjangkau sekitar 59,86 juta penerima manfaat termasuk tenaga pendidik di seluruh Indonesia.</div>
        <div class="bf-meta"><i class="fas fa-calendar"></i> 20 Januari 2026 &nbsp;·&nbsp; <i class="fas fa-globe"></i> bgn.go.id</div>
        <div class="bf-read">Baca Selengkapnya <i class="fas fa-arrow-right"></i></div>
      </div>
    </a>
    <div class="berita-side">
      <a href="https://gorontalo.antaranews.com/berita/401427/pemerintah-targetkan-829-juta-anak-indonesia-terima-mbg-pada-2026" target="_blank" class="berita-side-card">
        <div class="bsc-tag">Target 2026</div>
        <div class="bsc-title">Pemerintah Targetkan 82,9 Juta Anak Indonesia Terima MBG pada 2026</div>
        <div class="bsc-desc">Sudah ada 62 juta penerima manfaat MBG dan ditargetkan 82,9 juta pada akhir 2026.</div>
        <div class="bsc-meta"><i class="fas fa-globe"></i> antaranews.com</div>
        <div class="bsc-read">Baca <i class="fas fa-arrow-right"></i></div>
      </a>
      <a href="https://health.detik.com/berita-detikhealth/d-8505338/ini-kriteria-dapur-mbg-yang-bakal-disetop-mulai-2-juni-2026" target="_blank" class="berita-side-card">
        <div class="bsc-tag">Regulasi</div>
        <div class="bsc-title">Ini Kriteria Dapur MBG yang Wajib Penuhi Standar Mulai Juni 2026</div>
        <div class="bsc-desc">BGN menerbitkan aturan baru operasional dapur MBG yang wajib dipenuhi seluruh SPPG aktif.</div>
        <div class="bsc-meta"><i class="fas fa-globe"></i> health.detik.com</div>
        <div class="bsc-read">Baca <i class="fas fa-arrow-right"></i></div>
      </a>
      <a href="https://www.bgn.go.id/news/pengumuman/informasi-penghentian-sementara-program-mbg-adalah-tidak-benar" target="_blank" class="berita-side-card">
        <div class="bsc-tag">Klarifikasi</div>
        <div class="bsc-title">BGN: Informasi Penghentian Program MBG Adalah Tidak Benar</div>
        <div class="bsc-desc">BGN menegaskan tidak ada penghentian MBG dan pencairan anggaran berjalan normal.</div>
        <div class="bsc-meta"><i class="fas fa-globe"></i> bgn.go.id</div>
        <div class="bsc-read">Baca <i class="fas fa-arrow-right"></i></div>
      </a>
    </div>
  </div>

  <div class="sec-tag">Berita Lainnya</div>
  <h3 style="font-family:'Playfair Display',serif;font-size:28px;color:var(--navy);font-weight:900;margin-bottom:32px">Artikel & Informasi</h3>

  <div class="berita-grid fade-up">
    <a href="https://www.bgn.go.id/news" target="_blank" class="berita-card">
      <div class="bc-top"><div class="bc-tag-pill">Bahan Baku</div><div class="bc-title">Petani Lokal OKU Jadi Mitra Pemasok Bahan Baku MBG</div></div>
      <div class="bc-body"><div class="bc-desc">CV. Seguci Catering menggandeng petani lokal OKU sebagai pemasok tetap untuk memastikan kesegaran bahan baku sekaligus mendukung perekonomian daerah.</div><div class="bc-meta"><i class="fas fa-globe"></i> bgn.go.id</div><div class="bc-read">Baca Selengkapnya <i class="fas fa-arrow-right"></i></div></div>
    </a>
    <a href="https://www.bgn.go.id/news" target="_blank" class="berita-card">
      <div class="bc-top"><div class="bc-tag-pill">Pendidikan</div><div class="bc-title">Nilai Rapor Siswa Meningkat Sejak Ikut Program MBG</div></div>
      <div class="bc-body"><div class="bc-desc">Kepala sekolah melaporkan peningkatan signifikan pada konsentrasi dan prestasi belajar siswa setelah rutin mengonsumsi makanan bergizi dari program MBG.</div><div class="bc-meta"><i class="fas fa-globe"></i> bgn.go.id</div><div class="bc-read">Baca Selengkapnya <i class="fas fa-arrow-right"></i></div></div>
    </a>
    <a href="https://health.detik.com/berita-detikhealth/d-8505338/ini-kriteria-dapur-mbg-yang-bakal-disetop-mulai-2-juni-2026" target="_blank" class="berita-card">
      <div class="bc-top"><div class="bc-tag-pill">Kesehatan</div><div class="bc-title">BGN Perketat Standar Operasional Dapur MBG Seluruh Indonesia</div></div>
      <div class="bc-body"><div class="bc-desc">BGN menerbitkan aturan baru operasional dapur MBG yang wajib dipenuhi oleh seluruh SPPG aktif mulai Juni 2026.</div><div class="bc-meta"><i class="fas fa-globe"></i> health.detik.com</div><div class="bc-read">Baca Selengkapnya <i class="fas fa-arrow-right"></i></div></div>
    </a>
    <a href="https://www.bgn.go.id/news/siaran-pers/awal-2026-program-mbg-jangkau-hampir-60-juta-penerima-manfaat" target="_blank" class="berita-card">
      <div class="bc-top"><div class="bc-tag-pill">Distribusi</div><div class="bc-title">21.102 SPPG Aktif Distribusikan MBG ke Seluruh Indonesia</div></div>
      <div class="bc-body"><div class="bc-desc">Per Januari 2026, jumlah SPPG telah mencapai 21.102 unit dengan dana operasional harian mendekati Rp 855 miliar untuk program MBG nasional.</div><div class="bc-meta"><i class="fas fa-globe"></i> bgn.go.id</div><div class="bc-read">Baca Selengkapnya <i class="fas fa-arrow-right"></i></div></div>
    </a>
    <a href="https://gorontalo.antaranews.com/berita/401427/pemerintah-targetkan-829-juta-anak-indonesia-terima-mbg-pada-2026" target="_blank" class="berita-card">
      <div class="bc-top"><div class="bc-tag-pill">Gizi</div><div class="bc-title">62 Juta Penerima Manfaat MBG, Target 82,9 Juta di Akhir 2026</div></div>
      <div class="bc-body"><div class="bc-desc">Kepala BGN menyatakan sudah ada 62 juta penerima manfaat MBG dan ditargetkan mencapai 82,9 juta orang pada akhir 2026 di seluruh Indonesia.</div><div class="bc-meta"><i class="fas fa-globe"></i> antaranews.com</div><div class="bc-read">Baca Selengkapnya <i class="fas fa-arrow-right"></i></div></div>
    </a>
    <a href="https://www.bgn.go.id/news/pengumuman/informasi-penghentian-sementara-program-mbg-adalah-tidak-benar" target="_blank" class="berita-card">
      <div class="bc-top"><div class="bc-tag-pill">Pengumuman</div><div class="bc-title">BGN Pastikan Pencairan Anggaran MBG Berjalan Sesuai Mekanisme</div></div>
      <div class="bc-body"><div class="bc-desc">BGN menegaskan tidak ada penghentian program MBG dan pencairan anggaran melalui mekanisme top up Dana Bantuan Pemerintah berjalan normal.</div><div class="bc-meta"><i class="fas fa-globe"></i> bgn.go.id</div><div class="bc-read">Baca Selengkapnya <i class="fas fa-arrow-right"></i></div></div>
    </a>
  </div>
</section>

<div class="divider-gold"></div>

<section id="tips-gizi">
  <div class="sec-tag" style="color:var(--gold)">Tips & Edukasi</div>
  <h2 class="sec-h2" style="color:var(--putih)">Tips Gizi untuk<br>Anak Sekolah</h2>
  <p class="sec-desc" style="color:rgba(255,255,255,0.5)">Panduan gizi dari tim ahli kami untuk mendukung tumbuh kembang anak yang optimal.</p>
  <div class="tips-grid fade-up">
    <a href="https://www.bgn.go.id/news" target="_blank" class="tips-card">
      <span class="tips-icon">🥗</span>
      <div class="tips-title">Pola Makan Seimbang untuk Anak SD</div>
      <div class="tips-desc">Panduan lengkap tentang komposisi nutrisi ideal untuk anak usia 6-12 tahun agar tumbuh sehat dan cerdas.</div>
      <div class="tips-read">Baca di BGN.go.id <i class="fas fa-arrow-right"></i></div>
    </a>
    <a href="https://www.bgn.go.id/news" target="_blank" class="tips-card">
      <span class="tips-icon">🧠</span>
      <div class="tips-title">Nutrisi Pendukung Kecerdasan Otak Anak</div>
      <div class="tips-desc">Jenis makanan yang terbukti secara ilmiah dapat meningkatkan kemampuan kognitif dan konsentrasi belajar anak.</div>
      <div class="tips-read">Baca di BGN.go.id <i class="fas fa-arrow-right"></i></div>
    </a>
    <a href="https://gorontalo.antaranews.com/berita/401427/pemerintah-targetkan-829-juta-anak-indonesia-terima-mbg-pada-2026" target="_blank" class="tips-card">
      <span class="tips-icon">💪</span>
      <div class="tips-title">Mencegah Stunting dengan Gizi Tepat</div>
      <div class="tips-desc">Strategi pencegahan stunting melalui pemberian makanan bergizi yang tepat sejak dini untuk generasi Indonesia unggul.</div>
      <div class="tips-read">Baca di Antara News <i class="fas fa-arrow-right"></i></div>
    </a>
  </div>
</section>

@endsection