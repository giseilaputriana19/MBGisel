@extends('layouts.app')

@section('styles')
<style>
/* HERO */
#galeri-hero{
  background:var(--navy);
  padding:160px 12% 80px;
  position:relative;overflow:hidden;
}
#galeri-hero::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 80% 60% at 70% 50%,rgba(18,83,164,0.4),transparent 60%)}
#galeri-hero::after{content:'';position:absolute;bottom:-100px;right:-100px;width:300px;height:300px;border-radius:50%;border:50px solid rgba(201,168,76,0.06)}
.galeri-hero-content{position:relative;z-index:1}
.galeri-hero-tag{display:inline-flex;align-items:center;gap:8px;background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.3);color:var(--gold-light);padding:8px 18px;border-radius:100px;font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;margin-bottom:20px}
.galeri-hero-content h1{font-family:'Playfair Display',serif;font-size:clamp(36px,5vw,64px);color:var(--putih);font-weight:900;line-height:1.1;margin-bottom:16px}
.galeri-hero-content h1 span{background:linear-gradient(135deg,var(--gold),var(--gold-light));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.galeri-hero-content p{font-size:16px;color:rgba(255,255,255,0.6);max-width:560px;line-height:1.8}

/* FILTER */
#galeri-main{background:var(--putih);padding:80px 12%;position:relative;overflow:hidden}
#galeri-main::before{content:'';position:absolute;right:-150px;top:20%;width:350px;height:350px;border-radius:50%;border:50px solid rgba(10,46,92,0.04)}
#galeri-main::after{content:'';position:absolute;left:-100px;bottom:-80px;width:280px;height:280px;border-radius:50%;border:40px solid rgba(201,168,76,0.05)}
.filter-tabs{display:flex;gap:8px;margin-bottom:40px;flex-wrap:wrap;position:relative;z-index:1}
.filter-tab{padding:10px 24px;border-radius:100px;border:1.5px solid rgba(10,46,92,0.15);color:var(--abu);font-size:13px;font-weight:600;cursor:pointer;transition:all .2s;background:transparent;font-family:'Inter',sans-serif}
.filter-tab.active,.filter-tab:hover{background:linear-gradient(135deg,var(--navy),var(--biru-mid));color:var(--putih);border-color:transparent}

/* GRID GALERI */
.galeri-masonry{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:20px;
  position:relative;z-index:1;
}
.galeri-item{
  border-radius:20px;overflow:hidden;
  position:relative;cursor:pointer;
  transition:transform .3s;
}
.galeri-item:hover{transform:scale(1.02)}
.galeri-item:nth-child(1){grid-column:1/3;height:360px}
.galeri-item:nth-child(2){height:360px}
.galeri-item:nth-child(3){height:260px}
.galeri-item:nth-child(4){height:260px}
.galeri-item:nth-child(5){grid-column:2/4;height:260px}
.galeri-item:nth-child(6){height:300px}
.galeri-item:nth-child(7){height:300px}
.galeri-item:nth-child(8){height:300px}
.galeri-img{
  width:100%;height:100%;
  display:flex;align-items:center;justify-content:center;
  font-size:80px;
  position:relative;
}
.galeri-item:nth-child(1) .galeri-img{background:linear-gradient(135deg,var(--navy),var(--biru-mid))}
.galeri-item:nth-child(2) .galeri-img{background:linear-gradient(135deg,var(--biru-mid),var(--biru-bright))}
.galeri-item:nth-child(3) .galeri-img{background:linear-gradient(135deg,#0A2E5C,#1E6FD9)}
.galeri-item:nth-child(4) .galeri-img{background:linear-gradient(135deg,#1253A4,#0A2E5C)}
.galeri-item:nth-child(5) .galeri-img{background:linear-gradient(135deg,var(--biru-bright),var(--biru-mid))}
.galeri-item:nth-child(6) .galeri-img{background:linear-gradient(135deg,var(--navy),#1253A4)}
.galeri-item:nth-child(7) .galeri-img{background:linear-gradient(135deg,#0A2E5C,var(--biru-mid))}
.galeri-item:nth-child(8) .galeri-img{background:linear-gradient(135deg,var(--biru-mid),var(--navy))}
.galeri-overlay{
  position:absolute;inset:0;
  background:linear-gradient(to top,rgba(5,20,43,0.9),transparent 50%);
  display:flex;flex-direction:column;justify-content:flex-end;
  padding:24px;opacity:0;transition:opacity .3s;
}
.galeri-item:hover .galeri-overlay{opacity:1}
.galeri-overlay-title{font-family:'Playfair Display',serif;font-size:18px;font-weight:900;color:var(--putih);margin-bottom:4px}
.galeri-overlay-desc{font-size:12px;color:rgba(255,255,255,0.7)}
.galeri-category{position:absolute;top:14px;left:14px;background:linear-gradient(135deg,var(--gold),var(--gold-light));color:var(--navy);padding:4px 12px;border-radius:100px;font-size:10px;font-weight:800;letter-spacing:1px;text-transform:uppercase}

/* VIDEO SECTION */
#video-section{background:var(--navy);padding:100px 12%;position:relative;overflow:hidden}
#video-section::before{content:'';position:absolute;top:-150px;right:-150px;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(18,83,164,0.3),transparent 70%)}
#video-section::after{content:'';position:absolute;bottom:-100px;left:-100px;width:300px;height:300px;border-radius:50%;border:50px solid rgba(201,168,76,0.05)}
.video-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-top:48px;position:relative;z-index:1}
.video-card{border-radius:20px;overflow:hidden;position:relative;cursor:pointer;transition:all .3s;height:200px}
.video-card:hover{transform:translateY(-4px);box-shadow:0 16px 48px rgba(0,0,0,0.3)}
.video-thumb{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:60px;position:relative}
.video-card:nth-child(1) .video-thumb{background:linear-gradient(135deg,var(--biru-mid),var(--navy))}
.video-card:nth-child(2) .video-thumb{background:linear-gradient(135deg,var(--navy),var(--biru-bright))}
.video-card:nth-child(3) .video-thumb{background:linear-gradient(135deg,var(--biru-bright),var(--biru-mid))}
.play-btn{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:56px;height:56px;border-radius:50%;background:rgba(255,255,255,0.15);border:2px solid rgba(255,255,255,0.4);display:flex;align-items:center;justify-content:center;color:var(--putih);font-size:18px;transition:all .3s}
.video-card:hover .play-btn{background:rgba(201,168,76,0.8);border-color:var(--gold)}
.video-title{position:absolute;bottom:0;left:0;right:0;padding:16px;background:linear-gradient(to top,rgba(5,20,43,0.9),transparent);color:var(--putih);font-size:13px;font-weight:600}
.video-card{text-decoration:none;display:block}

/* DOKUMENTASI */
#dokumentasi{background:var(--putih-soft);padding:100px 12%;position:relative;overflow:hidden}
#dokumentasi::before{content:'';position:absolute;left:-100px;top:30%;width:300px;height:300px;border-radius:50%;border:50px solid rgba(10,46,92,0.04)}
#dokumentasi::after{content:'';position:absolute;right:-80px;bottom:-80px;width:250px;height:250px;border-radius:50%;border:40px solid rgba(201,168,76,0.05)}
.dok-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-top:48px;position:relative;z-index:1}
.dok-card{background:var(--putih);border:1.5px solid #E8EDF5;border-radius:16px;padding:24px;text-align:center;transition:all .3s}
.dok-card:hover{transform:translateY(-4px);box-shadow:0 12px 32px rgba(10,46,92,0.08);border-color:rgba(201,168,76,0.3)}
.dok-icon{font-size:40px;margin-bottom:12px;display:block}
.dok-num{font-family:'Playfair Display',serif;font-size:28px;font-weight:900;color:var(--navy);margin-bottom:4px}
.dok-lbl{font-size:12px;color:var(--abu);font-weight:500}

@media(max-width:900px){
  .galeri-masonry{grid-template-columns:1fr 1fr}
  .galeri-item:nth-child(1),.galeri-item:nth-child(5){grid-column:auto}
  .video-grid,.dok-grid{grid-template-columns:1fr 1fr}
  #galeri-hero,#galeri-main,#video-section,#dokumentasi{padding-left:6%;padding-right:6%}
}
</style>
@endsection

@section('content')

<div class="divider-gold"></div>

<!-- GALERI FOTO -->
<section id="galeri-main">
  <div class="sec-tag">Foto Kegiatan</div>
  <h2 class="sec-h2">Galeri Foto</h2>
  <p class="sec-desc">Dokumentasi kegiatan harian CV. Seguci Catering dalam melayani program Makan Bergizi Gratis.</p>

  <div class="filter-tabs">
    <button class="filter-tab active">Semua</button>
    <button class="filter-tab">Produksi</button>
    <button class="filter-tab">Distribusi</button>
    <button class="filter-tab">Sekolah</button>
    <button class="filter-tab">Tim</button>
  </div>

  <div class="galeri-masonry fade-up">
    <div class="galeri-item">
      <div class="galeri-img" style="background:none;"><img src="/masak.jpg" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;"/><span class="galeri-category">Produksi</span></div>
      <div class="galeri-overlay"><div class="galeri-overlay-title">Proses Memasak di Dapur</div><div class="galeri-overlay-desc">Tim chef mempersiapkan menu harian sejak pukul 05.00 WIB</div></div>
    </div>
    <div class="galeri-item">
      <div class="galeri-img" style="background:none;"><img src="/cheef.png" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;"/><span class="galeri-category">Tim</span></div>
      <div class="galeri-overlay"><div class="galeri-overlay-title">Tim Chef Profesional</div><div class="galeri-overlay-desc">Tim dapur berpengalaman yang berdedikasi setiap hari</div></div>
    </div>
    <div class="galeri-item">
      <div class="galeri-img" style="background:none;"><img src="/baku.WEBP" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;"/><span class="galeri-category">Produksi</span></div>
      <div class="galeri-overlay"><div class="galeri-overlay-title">Seleksi Bahan Baku</div><div class="galeri-overlay-desc">Pemilihan bahan segar berkualitas tinggi dari petani lokal OKU</div></div>
    </div>
    <div class="galeri-item">
      <div class="galeri-img" style="background:none;"><img src="/pengemasan.jpg" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;"/><span class="galeri-category">Produksi</span></div>
      <div class="galeri-overlay"><div class="galeri-overlay-title">Pengemasan Higienis</div><div class="galeri-overlay-desc">Proses pengemasan menggunakan kemasan food grade biodegradable</div></div>
    </div>
    <div class="galeri-item">
      <div class="galeri-img" style="background:none;"><img src="/pengiriman.jpg" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;"/><span class="galeri-category">Distribusi</span></div>
      <div class="galeri-overlay"><div class="galeri-overlay-title">Armada Pengiriman</div><div class="galeri-overlay-desc">Distribusi tepat waktu ke 6 sekolah mitra setiap hari kerja</div></div>
    </div>
    <div class="galeri-item">
     <div class="galeri-img" style="background:none;"><img src="/makan.webp" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;"/><span class="galeri-category">Distribusi</span></div>
      <div class="galeri-overlay"><div class="galeri-overlay-title">Momen Makan Siang</div><div class="galeri-overlay-desc">Siswa menikmati makanan bergizi gratis di sekolah</div></div>
    </div>
    <div class="galeri-item">
      <div class="galeri-img" style="background:none;"><img src="/penyerahan.jpg" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;"/><span class="galeri-category">Sekolah</span></div>
      <div class="galeri-overlay"><div class="galeri-overlay-title">Penyerahan di Sekolah</div><div class="galeri-overlay-desc">Proses penyerahan makanan kepada pihak sekolah</div></div>
    </div>
    <div class="galeri-item">
      <div class="galeri-img" style="background:none;"><img src="/kerjasama.webp" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;"/><span class="galeri-category">Tim</span></div>
      <div class="galeri-overlay"><div class="galeri-overlay-title">Kerjasama Tim</div><div class="galeri-overlay-desc">Sinergi tim dalam memastikan kualitas setiap porsi</div></div>
    </div>
  </div>
</section>

<div class="divider-gold"></div>

<!-- VIDEO -->
<section id="video-section">
  <div class="sec-tag" style="color:var(--gold)">Dokumentasi Video</div>
  <h2 class="sec-h2" style="color:var(--putih)">Video Kegiatan<br>Kami</h2>
  <p class="sec-desc" style="color:rgba(255,255,255,0.5)">Saksikan secara langsung bagaimana proses produksi dan distribusi makanan bergizi kami berlangsung setiap harinya.</p>
  <div class="video-grid fade-up">
  <a href="https://youtu.be/1iP_r4mbbsA?si=FQmuEjijR_g7J5Kn" target="_blank" class="video-card">
    <div class="video-thumb">🎬<div class="play-btn"><i class="fas fa-play"></i></div></div>
    <div class="video-title">Proses Produksi Dapur MBG</div>
  </a>
  <a href="https://youtu.be/7VWp0JwWOCs?si=Ib6eQ6gb-wSNoXHI" target="_blank" class="video-card">
    <div class="video-thumb">📹<div class="play-btn"><i class="fas fa-play"></i></div></div>
    <div class="video-title">Distribusi ke Sekolah Mitra</div>
  </a>
  <a href="https://youtu.be/9rPpA5uRFzU?si=5e_26ZInJ-RMQTjc" target="_blank" class="video-card">
    <div class="video-thumb">🎥<div class="play-btn"><i class="fas fa-play"></i></div></div>
    <div class="video-title">Testimoni Siswa & Guru</div>
  </a>
</div>
</section>

<div class="divider-gold"></div>

<!-- STATISTIK DOKUMENTASI -->
<section id="dokumentasi">
  <div class="sec-tag">Pencapaian Kami</div>
  <h2 class="sec-h2">Statistik Kegiatan</h2>
  <p class="sec-desc">Angka-angka yang mencerminkan komitmen kami dalam melayani program MBG setiap harinya.</p>
  <div class="dok-grid fade-up">
    <div class="dok-card"><span class="dok-icon">📸</span><div class="dok-num">500+</div><div class="dok-lbl">Foto Dokumentasi</div></div>
    <div class="dok-card"><span class="dok-icon">🎬</span><div class="dok-num">24+</div><div class="dok-lbl">Video Kegiatan</div></div>
    <div class="dok-card"><span class="dok-icon">📅</span><div class="dok-num">2 th</div><div class="dok-lbl">Tahun Beroperasi</div></div>
    <div class="dok-card"><span class="dok-icon">😊</span><div class="dok-num">3.000+</div><div class="dok-lbl">Senyum Per Hari</div></div>
  </div>
</section>

@endsection

@section('scripts')
<script>
document.querySelectorAll('.filter-tab').forEach(tab=>{
  tab.addEventListener('click',()=>{
    document.querySelectorAll('.filter-tab').forEach(t=>t.classList.remove('active'));
    tab.classList.add('active');
  });
});
</script>
@endsection