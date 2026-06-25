@extends('layouts.app')

@section('styles')
<style>

{
  background:linear-gradient(135deg,var(--gold),var(--gold-light));
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
}
.sekolah-hero-content p{font-size:16px;color:rgba(255,255,255,0.6);max-width:560px;line-height:1.8}

/* STATS */
#sekolah-stats{background:var(--navy);padding:160px 12% 80px}
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.stats-card{
  background:var(--putih);border-radius:16px;padding:28px 20px;
  border:1.5px solid #E8EDF5;text-align:center;
  position:relative;overflow:hidden;transition:all .3s;
}
.stats-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--gold),var(--gold-light))}
.stats-card:hover{transform:translateY(-4px);box-shadow:0 12px 32px rgba(10,46,92,0.08);border-color:rgba(201,168,76,0.3)}
.stats-icon{font-size:36px;margin-bottom:14px;display:block}
.stats-val{font-family:'Playfair Display',serif;font-size:32px;font-weight:900;color:var(--navy);line-height:1;margin-bottom:6px}
.stats-lbl{font-size:11px;color:var(--abu);font-weight:600;letter-spacing:1px;text-transform:uppercase}

/* DAFTAR SEKOLAH */
#daftar-sekolah{background:var(--putih);padding:100px 12%;position:relative;overflow:hidden}
#daftar-sekolah::before{content:'';position:absolute;right:-150px;top:20%;width:350px;height:350px;border-radius:50%;border:50px solid rgba(10,46,92,0.04)}
#daftar-sekolah::after{content:'';position:absolute;left:-100px;bottom:-80px;width:280px;height:280px;border-radius:50%;border:40px solid rgba(201,168,76,0.05)}
.sekolah-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:24px;margin-top:48px;position:relative;z-index:1}
.sekolah-card{
  background:var(--putih);border:1.5px solid #E8EDF5;
  border-radius:20px;padding:32px;
  transition:all .3s;position:relative;overflow:hidden;
}
.sekolah-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--navy),var(--biru-bright));transform:scaleX(0);transition:transform .3s;transform-origin:left}
.sekolah-card:hover{border-color:var(--biru-mid);box-shadow:0 16px 48px rgba(10,46,92,0.1);transform:translateY(-4px)}
.sekolah-card:hover::before{transform:scaleX(1)}
.sk-header{display:flex;align-items:center;gap:16px;margin-bottom:20px}
.sk-num-badge{
  width:48px;height:48px;border-radius:14px;
  background:linear-gradient(135deg,var(--navy),var(--biru-mid));
  display:flex;align-items:center;justify-content:center;
  font-family:'Playfair Display',serif;font-size:18px;font-weight:900;
  color:var(--gold-light);flex-shrink:0;
}
.sk-title{font-family:'Playfair Display',serif;font-size:20px;font-weight:900;color:var(--navy)}
.sk-subtitle{font-size:12px;color:var(--abu);margin-top:2px}
.sk-info-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:20px}
.sk-info-item{background:var(--putih-soft);border-radius:10px;padding:12px}
.sk-info-lbl{font-size:10px;color:var(--abu);font-weight:700;letter-spacing:0.5px;text-transform:uppercase;margin-bottom:4px}
.sk-info-val{font-size:14px;font-weight:700;color:var(--navy)}
.sk-badge-row{display:flex;gap:8px;flex-wrap:wrap}
.sk-badge{display:inline-flex;align-items:center;gap:6px;background:rgba(18,83,164,0.06);color:var(--biru-mid);padding:6px 12px;border-radius:6px;font-size:11px;font-weight:700}
.sk-badge.gold{background:rgba(201,168,76,0.1);color:#8B6914}

/* PETA */
#peta-section{background:var(--navy);padding:100px 12%;position:relative;overflow:hidden}
#peta-section::before{content:'';position:absolute;top:-150px;right:-150px;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(18,83,164,0.3),transparent 70%)}
#peta-section .sec-h2{color:var(--putih)}
#peta-section .sec-tag{color:var(--gold)}
#peta-section .sec-desc{color:rgba(255,255,255,0.5)}
.peta-wrap{
  margin-top:40px;
  background:rgba(255,255,255,0.04);
  border:1px solid rgba(255,255,255,0.1);
  border-radius:20px;padding:40px;
  position:relative;z-index:1;
}
.rute-list{display:flex;flex-direction:column;gap:0;margin-top:8px}
.rute-item{display:flex;align-items:center;gap:20px;padding:16px 0;border-bottom:1px solid rgba(255,255,255,0.06)}
.rute-item:last-child{border-bottom:none}
.rute-dot{
  width:36px;height:36px;border-radius:50%;
  background:linear-gradient(135deg,var(--gold),var(--gold-light));
  display:flex;align-items:center;justify-content:center;
  font-family:'Playfair Display',serif;font-size:13px;font-weight:900;
  color:var(--navy);flex-shrink:0;
}
.rute-nama{font-size:15px;font-weight:700;color:var(--putih);flex:1}
.rute-jam{font-size:13px;color:var(--gold-light);font-weight:600}
.rute-porsi{font-size:12px;color:rgba(255,255,255,0.45)}

/* PERSYARATAN */
#persyaratan{background:var(--putih-soft);padding:100px 12%;position:relative;overflow:hidden}
#persyaratan::before{content:'';position:absolute;left:-100px;top:30%;width:300px;height:300px;border-radius:50%;border:50px solid rgba(10,46,92,0.04)}
.syarat-grid{display:grid;grid-template-columns:1fr 1fr;gap:40px;margin-top:48px}
.syarat-card{
  background:var(--putih);border:1.5px solid #E8EDF5;
  border-radius:20px;padding:32px;
}
.syarat-title{font-family:'Playfair Display',serif;font-size:20px;font-weight:900;color:var(--navy);margin-bottom:20px;display:flex;align-items:center;gap:10px}
.syarat-list{display:flex;flex-direction:column;gap:12px}
.syarat-item{display:flex;align-items:flex-start;gap:12px;font-size:14px;color:var(--teks);line-height:1.6}
.syarat-item::before{content:'✓';color:var(--gold);font-weight:900;font-size:14px;flex-shrink:0;margin-top:1px}

/* CTA */
#cta-sekolah{
  background:linear-gradient(135deg,var(--navy),var(--biru-mid));
  padding:80px 12%;text-align:center;position:relative;overflow:hidden;
}
#cta-sekolah::before{content:'';position:absolute;top:-100px;left:-100px;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,0.03)}
.cta-h2{font-family:'Playfair Display',serif;font-size:clamp(28px,3vw,42px);color:var(--putih);font-weight:900;margin-bottom:16px;position:relative;z-index:1}
.cta-desc{font-size:15px;color:rgba(255,255,255,0.7);margin-bottom:32px;position:relative;z-index:1}
.cta-btns{display:flex;gap:14px;justify-content:center;flex-wrap:wrap;position:relative;z-index:1}
.btn-gold{background:linear-gradient(135deg,var(--gold),var(--gold-light));color:var(--navy);padding:15px 32px;border-radius:8px;font-weight:700;font-size:14px;text-decoration:none;box-shadow:0 8px 32px rgba(201,168,76,0.3);transition:all .2s}
.btn-gold:hover{transform:translateY(-2px)}
.btn-ghost{border:1px solid rgba(255,255,255,0.2);color:var(--putih);padding:14px 32px;border-radius:8px;font-weight:500;font-size:14px;text-decoration:none;transition:all .2s}
.btn-ghost:hover{border-color:rgba(255,255,255,0.5);background:rgba(255,255,255,0.05)}

@media(max-width:900px){
  .sekolah-grid,.syarat-grid{grid-template-columns:1fr}
  .stats-grid{grid-template-columns:1fr 1fr}
  #sekolah-hero,#sekolah-stats,#daftar-sekolah,#peta-section,#persyaratan,#cta-sekolah{padding-left:6%;padding-right:6%}
}
</style>
@endsection

@section('content')


<!-- STATS -->
<section id="sekolah-stats">
  <div class="stats-grid fade-up">
    <div class="stats-card"><span class="stats-icon">🏫</span><div class="stats-val">6</div><div class="stats-lbl">Sekolah Mitra</div></div>
    <div class="stats-card"><span class="stats-icon">👧</span><div class="stats-val">3.000+</div><div class="stats-lbl">Total Siswa</div></div>
    <div class="stats-card"><span class="stats-icon">🚚</span><div class="stats-val">6x</div><div class="stats-lbl">Pengiriman Per Minggu</div></div>
    <div class="stats-card"><span class="stats-icon">✅</span><div class="stats-val">100%</div><div class="stats-lbl">Tepat Waktu</div></div>
  </div>
</section>

<div class="divider-gold"></div>

<!-- DAFTAR SEKOLAH -->
<section id="daftar-sekolah">
  <div class="sec-tag">Mitra Kami</div>
  <h2 class="sec-h2">Daftar Sekolah<br>Mitra MBG</h2>
  <p class="sec-desc">Berikut adalah sekolah-sekolah yang telah bergabung dalam program Makan Bergizi Gratis bersama CV. Seguci Catering.</p>
  <div class="sekolah-grid fade-up">
    <div class="sekolah-card">
      <div class="sk-header"><div class="sk-num-badge">01</div><div><div class="sk-title">SDN 1 Baturaja</div><div class="sk-subtitle">Sekolah Dasar Negeri</div></div></div>
      <div class="sk-info-grid">
        <div class="sk-info-item"><div class="sk-info-lbl">Alamat</div><div class="sk-info-val">Jl. Merdeka No. 1</div></div>
        <div class="sk-info-item"><div class="sk-info-lbl">Jumlah Siswa</div><div class="sk-info-val">500 siswa</div></div>
        <div class="sk-info-item"><div class="sk-info-lbl">Porsi/Hari</div><div class="sk-info-val">500 porsi</div></div>
        <div class="sk-info-item"><div class="sk-info-lbl">Jam Pengiriman</div><div class="sk-info-val">10.00 WIB</div></div>
      </div>
      <div class="sk-badge-row"><span class="sk-badge"><i class="fas fa-check"></i> Aktif</span><span class="sk-badge gold"><i class="fas fa-star"></i> Mitra Utama</span></div>
    </div>
    <div class="sekolah-card">
      <div class="sk-header"><div class="sk-num-badge">02</div><div><div class="sk-title">SDN 2 Baturaja</div><div class="sk-subtitle">Sekolah Dasar Negeri</div></div></div>
      <div class="sk-info-grid">
        <div class="sk-info-item"><div class="sk-info-lbl">Alamat</div><div class="sk-info-val">Jl. Pahlawan No. 5</div></div>
        <div class="sk-info-item"><div class="sk-info-lbl">Jumlah Siswa</div><div class="sk-info-val">480 siswa</div></div>
        <div class="sk-info-item"><div class="sk-info-lbl">Porsi/Hari</div><div class="sk-info-val">480 porsi</div></div>
        <div class="sk-info-item"><div class="sk-info-lbl">Jam Pengiriman</div><div class="sk-info-val">10.15 WIB</div></div>
      </div>
      <div class="sk-badge-row"><span class="sk-badge"><i class="fas fa-check"></i> Aktif</span></div>
    </div>
    <div class="sekolah-card">
      <div class="sk-header"><div class="sk-num-badge">03</div><div><div class="sk-title">SDN 3 Baturaja</div><div class="sk-subtitle">Sekolah Dasar Negeri</div></div></div>
      <div class="sk-info-grid">
        <div class="sk-info-item"><div class="sk-info-lbl">Alamat</div><div class="sk-info-val">Jl. Sudirman No. 12</div></div>
        <div class="sk-info-item"><div class="sk-info-lbl">Jumlah Siswa</div><div class="sk-info-val">520 siswa</div></div>
        <div class="sk-info-item"><div class="sk-info-lbl">Porsi/Hari</div><div class="sk-info-val">520 porsi</div></div>
        <div class="sk-info-item"><div class="sk-info-lbl">Jam Pengiriman</div><div class="sk-info-val">10.30 WIB</div></div>
      </div>
      <div class="sk-badge-row"><span class="sk-badge"><i class="fas fa-check"></i> Aktif</span></div>
    </div>
    <div class="sekolah-card">
      <div class="sk-header"><div class="sk-num-badge">04</div><div><div class="sk-title">SDN 4 Baturaja</div><div class="sk-subtitle">Sekolah Dasar Negeri</div></div></div>
      <div class="sk-info-grid">
        <div class="sk-info-item"><div class="sk-info-lbl">Alamat</div><div class="sk-info-val">Jl. Diponegoro No. 8</div></div>
        <div class="sk-info-item"><div class="sk-info-lbl">Jumlah Siswa</div><div class="sk-info-val">450 siswa</div></div>
        <div class="sk-info-item"><div class="sk-info-lbl">Porsi/Hari</div><div class="sk-info-val">450 porsi</div></div>
        <div class="sk-info-item"><div class="sk-info-lbl">Jam Pengiriman</div><div class="sk-info-val">10.45 WIB</div></div>
      </div>
      <div class="sk-badge-row"><span class="sk-badge"><i class="fas fa-check"></i> Aktif</span></div>
    </div>
    <div class="sekolah-card">
      <div class="sk-header"><div class="sk-num-badge">05</div><div><div class="sk-title">SDN 5 Baturaja</div><div class="sk-subtitle">Sekolah Dasar Negeri</div></div></div>
      <div class="sk-info-grid">
        <div class="sk-info-item"><div class="sk-info-lbl">Alamat</div><div class="sk-info-val">Jl. Gajah Mada No. 3</div></div>
        <div class="sk-info-item"><div class="sk-info-lbl">Jumlah Siswa</div><div class="sk-info-val">530 siswa</div></div>
        <div class="sk-info-item"><div class="sk-info-lbl">Porsi/Hari</div><div class="sk-info-val">530 porsi</div></div>
        <div class="sk-info-item"><div class="sk-info-lbl">Jam Pengiriman</div><div class="sk-info-val">11.00 WIB</div></div>
      </div>
      <div class="sk-badge-row"><span class="sk-badge"><i class="fas fa-check"></i> Aktif</span></div>
    </div>
    <div class="sekolah-card">
      <div class="sk-header"><div class="sk-num-badge">06</div><div><div class="sk-title">SDN 6 Baturaja</div><div class="sk-subtitle">Sekolah Dasar Negeri</div></div></div>
      <div class="sk-info-grid">
        <div class="sk-info-item"><div class="sk-info-lbl">Alamat</div><div class="sk-info-val">Jl. Ahmad Yani No. 17</div></div>
        <div class="sk-info-item"><div class="sk-info-lbl">Jumlah Siswa</div><div class="sk-info-val">520 siswa</div></div>
        <div class="sk-info-item"><div class="sk-info-lbl">Porsi/Hari</div><div class="sk-info-val">520 porsi</div></div>
        <div class="sk-info-item"><div class="sk-info-lbl">Jam Pengiriman</div><div class="sk-info-val">11.15 WIB</div></div>
      </div>
      <div class="sk-badge-row"><span class="sk-badge"><i class="fas fa-check"></i> Aktif</span></div>
    </div>
  </div>
</section>

<div class="divider-gold"></div>

<!-- RUTE DISTRIBUSI -->
<section id="peta-section">
  <div class="sec-tag">Rute Distribusi</div>
  <h2 class="sec-h2" style="color:var(--putih)">Jalur Pengiriman<br>Harian</h2>
  <p class="sec-desc" style="color:rgba(255,255,255,0.5)">Armada pengiriman kami berangkat dari dapur produksi setiap pagi dan mendistribusikan makanan secara berurutan.</p>
  <div class="peta-wrap fade-up">
    <div class="rute-list">
      <div class="rute-item"><div class="rute-dot">🏭</div><div class="rute-nama">Dapur Produksi CV. Seguci</div><div class="rute-jam">05.00 WIB</div><div class="rute-porsi">Persiapan</div></div>
      <div class="rute-item"><div class="rute-dot">1</div><div class="rute-nama">SDN 1 Baturaja</div><div class="rute-jam">10.00 WIB</div><div class="rute-porsi">500 porsi</div></div>
      <div class="rute-item"><div class="rute-dot">2</div><div class="rute-nama">SDN 2 Baturaja</div><div class="rute-jam">10.15 WIB</div><div class="rute-porsi">480 porsi</div></div>
      <div class="rute-item"><div class="rute-dot">3</div><div class="rute-nama">SDN 3 Baturaja</div><div class="rute-jam">10.30 WIB</div><div class="rute-porsi">520 porsi</div></div>
      <div class="rute-item"><div class="rute-dot">4</div><div class="rute-nama">SDN 4 Baturaja</div><div class="rute-jam">10.45 WIB</div><div class="rute-porsi">450 porsi</div></div>
      <div class="rute-item"><div class="rute-dot">5</div><div class="rute-nama">SDN 5 Baturaja</div><div class="rute-jam">11.00 WIB</div><div class="rute-porsi">530 porsi</div></div>
      <div class="rute-item"><div class="rute-dot">6</div><div class="rute-nama">SDN 6 Baturaja</div><div class="rute-jam">11.15 WIB</div><div class="rute-porsi">520 porsi</div></div>
    </div>
  </div>
</section>

<div class="divider-gold"></div>

<!-- PERSYARATAN -->
<section id="persyaratan">
  <div class="sec-tag">Bergabung</div>
  <h2 class="sec-h2">Persyaratan Menjadi<br>Sekolah Mitra</h2>
  <p class="sec-desc">Sekolah yang ingin bergabung dalam program MBG dapat memenuhi persyaratan berikut.</p>
  <div class="syarat-grid fade-up">
    <div class="syarat-card">
      <div class="syarat-title">📋 Persyaratan Administrasi</div>
      <div class="syarat-list">
        <div class="syarat-item">Surat permohonan resmi dari Kepala Sekolah</div>
        <div class="syarat-item">Fotokopi SK Pendirian Sekolah</div>
        <div class="syarat-item">Data jumlah siswa aktif per kelas</div>
        <div class="syarat-item">Surat rekomendasi dari Dinas Pendidikan OKU</div>
        <div class="syarat-item">Profil sekolah lengkap</div>
      </div>
    </div>
    <div class="syarat-card">
      <div class="syarat-title">🏫 Persyaratan Teknis</div>
      <div class="syarat-list">
        <div class="syarat-item">Tersedia area penerimaan makanan yang bersih</div>
        <div class="syarat-item">Memiliki jadwal makan siang yang teratur</div>
        <div class="syarat-item">Tersedia petugas penerima distribusi</div>
        <div class="syarat-item">Berlokasi dalam jangkauan wilayah distribusi</div>
        <div class="syarat-item">Komitmen mengikuti program minimal 1 semester</div>
      </div>
    </div>
  </div>
</section>

<div class="divider-gold"></div>

<!-- CTA -->
<section id="cta-sekolah">
  <h2 class="cta-h2">Ingin Sekolah Anda<br>Bergabung dalam Program MBG?</h2>
  <p class="cta-desc">Hubungi kami sekarang untuk informasi lebih lanjut tentang cara pendaftaran sekolah mitra.</p>
  <div class="cta-btns">
    <a href="/kontak" class="btn-gold"><i class="fas fa-envelope"></i> &nbsp;Hubungi Kami</a>
    <a href="/menu" class="btn-ghost">Lihat Menu &nbsp;<i class="fas fa-arrow-right"></i></a>
  </div>
</section>

@endsection