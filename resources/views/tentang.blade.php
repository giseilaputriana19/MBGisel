@extends('layouts.app')

@section('styles')
<style>
/* PAGE HEADER */
.page-header{
  background:var(--navy);
  padding:160px 12% 80px;
  position:relative;overflow:hidden;
}
.page-header::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 80% 60% at 70% 50%,rgba(18,83,164,0.4),transparent 60%)}
.page-header-content{position:relative;z-index:1}
.page-header-tag{
  display:inline-flex;align-items:center;gap:8px;
  background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.3);
  color:var(--gold-light);padding:8px 18px;border-radius:100px;
  font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;margin-bottom:20px;
}
.page-header h1{
  font-family:'Playfair Display',serif;
  font-size:clamp(36px,5vw,64px);
  color:var(--putih);font-weight:900;line-height:1.1;margin-bottom:16px;
}
.page-header h1 span{
  background:linear-gradient(135deg,var(--gold),var(--gold-light));
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
}
.page-header p{font-size:16px;color:rgba(255,255,255,0.6);max-width:560px;line-height:1.8}

/* PROFIL */
#profil{background:var(--putih);padding:100px 12%;position:relative;overflow:hidden}
#profil::before{
  content:'';position:absolute;
  right:-150px;top:50%;transform:translateY(-50%);
  width:400px;height:400px;border-radius:50%;
  border:60px solid rgba(10,46,92,0.04);
}
#profil::after{
  content:'';position:absolute;
  left:-100px;bottom:-100px;
  width:300px;height:300px;border-radius:50%;
  border:40px solid rgba(201,168,76,0.05);
}
.profil-grid{display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:center;margin-top:56px}
.profil-img{
  background:linear-gradient(135deg,var(--navy),var(--biru-mid));
  border-radius:24px;height:440px;
  display:flex;align-items:center;justify-content:center;
  font-size:100px;position:relative;overflow:hidden;
}
.profil-img::before{content:'';position:absolute;inset:0;background:radial-gradient(circle at 30% 70%,rgba(201,168,76,0.15),transparent 60%)}
.profil-seal{
  position:absolute;bottom:-20px;right:-20px;
  width:110px;height:110px;
  background:linear-gradient(135deg,var(--gold),var(--gold-light));
  border-radius:50%;display:flex;flex-direction:column;align-items:center;justify-content:center;
  color:var(--navy);font-weight:800;font-size:11px;text-align:center;line-height:1.4;
  border:4px solid var(--putih);box-shadow:0 8px 24px rgba(0,0,0,0.15);
}
.profil-seal .big{font-size:18px;font-weight:900}
/* BATIK PATTERN SEMUA SECTION */
#profil::before{content:'';position:absolute;right:-150px;top:50%;transform:translateY(-50%);width:400px;height:400px;border-radius:50%;border:60px solid rgba(10,46,92,0.04)}
#profil::after{content:'';position:absolute;left:-100px;bottom:-100px;width:300px;height:300px;border-radius:50%;border:40px solid rgba(201,168,76,0.05)}

#keunggulan::before{content:'';position:absolute;left:-150px;top:30%;width:350px;height:350px;border-radius:50%;border:50px solid rgba(10,46,92,0.04)}
#keunggulan::after{content:'';position:absolute;right:-100px;bottom:-80px;width:280px;height:280px;border-radius:50%;border:40px solid rgba(201,168,76,0.04)}

#sertifikasi::before{content:'';position:absolute;right:-120px;top:20%;width:300px;height:300px;border-radius:50%;border:50px solid rgba(10,46,92,0.04)}
#sertifikasi::after{content:'';position:absolute;left:-80px;bottom:-80px;width:250px;height:250px;border-radius:50%;border:35px solid rgba(201,168,76,0.05)}
.profil-label{font-size:12px;font-weight:700;color:var(--gold);letter-spacing:1.5px;text-transform:uppercase;margin-bottom:8px}
.profil-h3{font-family:'Playfair Display',serif;font-size:clamp(22px,2.5vw,32px);color:var(--navy);font-weight:900;margin-bottom:20px;line-height:1.3}
.profil-body{font-size:15px;color:var(--navy);line-height:1.9;margin-bottom:16px}
.profil-stats{display:flex;gap:0;margin-top:28px;border:1.5px solid #E8EDF5;border-radius:14px;overflow:hidden}
.ps-item{padding:20px 24px;text-align:center;flex:1;position:relative}
.ps-item:not(:last-child)::after{content:'';position:absolute;right:0;top:20%;bottom:20%;width:1px;background:#E8EDF5}
.ps-num{font-family:'Playfair Display',serif;font-size:28px;font-weight:900;color:var(--navy);line-height:1;margin-bottom:4px}
.ps-lbl{font-size:11px;color:var(--abu);font-weight:500}

/* VISI MISI */
#visimisi{background:var(--navy);padding:100px 12%;position:relative;overflow:hidden}
#visimisi::before{content:'';position:absolute;top:-200px;right:-200px;width:500px;height:500px;border-radius:50%;background:radial-gradient(circle,rgba(18,83,164,0.3),transparent 70%)}
.visimisi-grid{display:grid;grid-template-columns:1fr 1fr;gap:40px;margin-top:56px}
.vm-card{
  background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.1);
  border-radius:24px;padding:40px;position:relative;overflow:hidden;
}
.vm-card::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,var(--gold),var(--gold-light))}
.vm-num{font-family:'Playfair Display',serif;font-size:80px;font-weight:900;color:rgba(201,168,76,0.06);position:absolute;top:16px;right:24px;line-height:1}
.vm-icon{width:56px;height:56px;border-radius:16px;background:rgba(201,168,76,0.1);display:flex;align-items:center;justify-content:center;font-size:24px;margin-bottom:20px}
.vm-title{font-family:'Playfair Display',serif;font-size:22px;font-weight:900;color:var(--putih);margin-bottom:16px}
.vm-body{font-size:14px;color:rgba(255,255,255,0.6);line-height:1.8}
.vm-list{list-style:none;margin-top:12px;display:flex;flex-direction:column;gap:10px}
.vm-list li{display:flex;align-items:flex-start;gap:10px;font-size:14px;color:rgba(255,255,255,0.6)}
.vm-list li::before{content:'✦';color:var(--gold);font-size:10px;margin-top:3px;flex-shrink:0}

/* KEUNGGULAN */
#keunggulan{background:var(--putih-soft);padding:100px 12%;position:relative;overflow:hidden}
.keunggulan-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:48px}
.k-card{
  background:var(--putih);border:1.5px solid #E8EDF5;
  border-radius:20px;padding:32px;transition:all .3s;position:relative;overflow:hidden;
}
.k-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--navy),var(--biru-mid));transform:scaleX(0);transition:transform .3s;transform-origin:left}
.k-card:hover{transform:translateY(-6px);box-shadow:0 16px 48px rgba(10,46,92,0.1);border-color:var(--biru-mid)}
.k-card:hover::before{transform:scaleX(1)}
.k-icon{width:56px;height:56px;border-radius:16px;background:linear-gradient(135deg,var(--navy),var(--biru-mid));display:flex;align-items:center;justify-content:center;color:var(--gold-light);font-size:22px;margin-bottom:20px}
.k-title{font-size:16px;font-weight:800;color:var(--navy);margin-bottom:8px;font-family:'Inter',sans-serif}
.k-body{font-size:13px;color:var(--abu);line-height:1.7}

/* SERTIFIKASI */
#sertifikasi{background:var(--putih);padding:100px 12%;position:relative;overflow:hidden}
.sertif-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:24px;margin-top:48px}
.sertif-card{
  background:var(--putih-soft);border:1.5px solid #E8EDF5;
  border-radius:20px;padding:28px;text-align:center;transition:all .3s;
}
.sertif-card:hover{transform:translateY(-4px);box-shadow:0 12px 32px rgba(10,46,92,0.08);border-color:rgba(201,168,76,0.3)}
.sertif-icon{font-size:40px;margin-bottom:12px;display:block}
.sertif-name{font-size:14px;font-weight:800;color:var(--navy);margin-bottom:4px;font-family:'Inter',sans-serif}
.sertif-desc{font-size:12px;color:var(--abu)}

/* TIM */
#tim{background:var(--navy);padding:100px 12%;position:relative;overflow:hidden}
#tim::after{content:'';position:absolute;bottom:-150px;right:-150px;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(201,168,76,0.05),transparent 70%)}
#tim .sec-h2{color:var(--putih)}
#tim .sec-tag{color:var(--gold)}
#tim .sec-desc{color:rgba(255,255,255,0.5)}
.tim-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:48px;position:relative;z-index:1}
.tim-card{background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:28px;text-align:center;transition:all .3s}
.tim-card:hover{border-color:rgba(201,168,76,0.3);transform:translateY(-4px);background:rgba(255,255,255,0.07)}
.tim-avatar{width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-light));display:flex;align-items:center;justify-content:center;font-size:32px;margin:0 auto 16px}
.tim-name{font-family:'Playfair Display',serif;font-size:18px;font-weight:900;color:var(--putih);margin-bottom:4px}
.tim-jabatan{font-size:12px;color:var(--gold);font-weight:600;letter-spacing:0.5px;margin-bottom:12px}
.tim-desc{font-size:13px;color:rgba(255,255,255,0.5);line-height:1.6}

@media(max-width:900px){
  .profil-grid,.visimisi-grid{grid-template-columns:1fr;gap:40px}
  .keunggulan-grid,.tim-grid{grid-template-columns:1fr 1fr}
  .sertif-grid{grid-template-columns:1fr 1fr}
  .page-header,.profil,.visimisi,.keunggulan,.sertif,.tim{padding-left:6%;padding-right:6%}
}
</style>
@endsection

@section('content')

<!-- PROFIL -->
<section id="profil">
  <div class="sec-tag">Profil Perusahaan</div>
  <h2 class="sec-h2">Kenapa Harus<br>CV. Seguci Catering?</h2>
  <div class="profil-grid fade-up">
    <div style="position:relative">
      <div class="profil-img" style="background:none;padding:0;">
<img src="/MBG.WEBP" style="width:100%;height:100%;object-fit:cover;border-radius:24px;position:absolute;inset:0;"/>
        <div class="profil-seal"><div class="big">✓</div>Halal &<br>Hygiene</div>
      </div>
    </div>
    <div>
      <div class="profil-label">Siapa Kami</div>
      <h3 class="profil-h3">Dapur yang Berkomitmen,<br>Bukan Sekadar Penyedia Makanan</h3>
      <p class="profil-body">CV. Seguci Catering berdiri sebagai mitra resmi SPPG (Satuan Pelayanan Pemenuhan Gizi) Baturaja Timur dalam mendukung program nasional Makan Bergizi Gratis. Kami tidak hanya menyajikan makanan — kami menyajikan kepedulian, standar, dan komitmen nyata terhadap masa depan generasi OKU.</p>
      <p class="profil-body">Dengan dapur berstandar higienitas tinggi, tim ahli gizi bersertifikat, dan sistem distribusi yang terukur, setiap porsi yang kami hasilkan adalah bukti kesungguhan kami dalam membangun anak-anak Indonesia yang sehat, cerdas, dan berdaya saing tinggi.</p>
      <div class="profil-stats">
        <div class="ps-item"><div class="ps-num">3.000+</div><div class="ps-lbl">Porsi/hari</div></div>
        <div class="ps-item"><div class="ps-num">6</div><div class="ps-lbl">Sekolah mitra</div></div>
        <div class="ps-item"><div class="ps-num">2 th</div><div class="ps-lbl">Pengalaman</div></div>
        <div class="ps-item"><div class="ps-num">★★★★★</div><div class="ps-lbl">Higienitas</div></div>
      </div>
    </div>
  </div>
</section>

<div class="divider-gold"></div>

<!-- VISI MISI -->
<section id="visimisi">
  <div class="sec-tag" style="color:var(--gold)">Arah & Tujuan</div>
  <h2 class="sec-h2" style="color:var(--putih)">Visi & Misi<br>CV. Seguci Catering</h2>
  <div class="visimisi-grid fade-up">
    <div class="vm-card">
      <div class="vm-num">V</div>
      <div class="vm-icon">🎯</div>
      <div class="vm-title">Visi Kami</div>
      <div class="vm-body">Menjadi mitra katering gizi terpercaya dan terdepan di Sumatera Selatan dalam mendukung program nasional pemenuhan gizi masyarakat Indonesia yang sehat, cerdas, dan berdaya saing tinggi.</div>
    </div>
    <div class="vm-card">
      <div class="vm-num">M</div>
      <div class="vm-icon">🚀</div>
      <div class="vm-title">Misi Kami</div>
      <ul class="vm-list">
        <li>Menyediakan makanan bergizi, higienis, dan lezat sesuai standar Kemenkes RI</li>
        <li>Menggunakan bahan baku lokal berkualitas tinggi dari petani setempat</li>
        <li>Memastikan distribusi tepat waktu ke seluruh sekolah mitra</li>
        <li>Menjaga standar keamanan pangan dengan sertifikasi HACCP</li>
        <li>Berkontribusi aktif dalam pengentasan stunting di wilayah OKU</li>
      </ul>
    </div>
  </div>
</section>

<div class="divider-gold"></div>

<!-- KEUNGGULAN -->
<section id="keunggulan">
  <div class="sec-tag">Mengapa Kami</div>
  <h2 class="sec-h2">Keunggulan CV. Seguci Catering</h2>
  <p class="sec-desc">Standar tinggi yang kami terapkan bukan sekadar formalitas — ini adalah komitmen nyata kami untuk generasi Indonesia.</p>
  <div class="keunggulan-grid fade-up">
    <div class="k-card"><div class="k-icon"><i class="fas fa-leaf"></i></div><div class="k-title">Bahan Lokal Berkualitas</div><div class="k-body">Menggunakan produk lokal segar langsung dari petani setempat di wilayah OKU, mendukung ekonomi lokal sekaligus menjamin kesegaran bahan.</div></div>
    <div class="k-card"><div class="k-icon"><i class="fas fa-heart-pulse"></i></div><div class="k-title">Ahli Gizi Bersertifikat</div><div class="k-body">Menu dirancang oleh tim ahli gizi bersertifikat sesuai standar Kemenkes RI, memastikan keseimbangan nutrisi optimal untuk setiap kelompok usia.</div></div>
    <div class="k-card"><div class="k-icon"><i class="fas fa-truck-fast"></i></div><div class="k-title">Distribusi Tepat Waktu</div><div class="k-body">Sistem logistik terstruktur dan terjadwal ketat memastikan makanan tiba dalam kondisi segar dan hangat sebelum jam makan siang siswa.</div></div>
    <div class="k-card"><div class="k-icon"><i class="fas fa-shield-halved"></i></div><div class="k-title">Standar HACCP</div><div class="k-body">Dapur bersertifikat dengan penerapan sistem HACCP penuh, pemantauan suhu real-time, dan audit kebersihan rutin setiap minggu.</div></div>
    <div class="k-card"><div class="k-icon"><i class="fas fa-recycle"></i></div><div class="k-title">Kemasan Ramah Lingkungan</div><div class="k-body">Menggunakan kemasan biodegradable yang aman untuk makanan dan ramah lingkungan, sebagai bentuk tanggung jawab kami terhadap bumi.</div></div>
    <div class="k-card"><div class="k-icon"><i class="fas fa-chart-line"></i></div><div class="k-title">Monitoring & Evaluasi</div><div class="k-body">Sistem pemantauan dan evaluasi berkala memastikan kualitas makanan konsisten dan terus meningkat sesuai kebutuhan dan masukan dari sekolah mitra.</div></div>
  </div>
</section>

<div class="divider-gold"></div>

<!-- SERTIFIKASI -->
<section id="sertifikasi">
  <div class="sec-tag">Legalitas & Sertifikasi</div>
  <h2 class="sec-h2">Bersertifikat &<br>Terpercaya</h2>
  <p class="sec-desc">Semua sertifikasi kami merupakan bukti nyata komitmen terhadap kualitas dan keamanan pangan.</p>
  <div class="sertif-grid fade-up">
    <div class="sertif-card"><span class="sertif-icon">🏅</span><div class="sertif-name">Sertifikat Halal MUI</div><div class="sertif-desc">Seluruh bahan dan proses produksi telah mendapat sertifikasi halal dari MUI</div></div>
    <div class="sertif-card"><span class="sertif-icon">🏥</span><div class="sertif-name">Standar Kemenkes RI</div><div class="sertif-desc">Menu dan proses produksi sesuai standar gizi dan keamanan pangan Kemenkes</div></div>
    <div class="sertif-card"><span class="sertif-icon">🔬</span><div class="sertif-name">Sertifikasi HACCP</div><div class="sertif-desc">Sistem manajemen keamanan pangan internasional diterapkan penuh di dapur kami</div></div>
    <div class="sertif-card"><span class="sertif-icon">📋</span><div class="sertif-name">Izin BPOM</div><div class="sertif-desc">Terdaftar dan mendapat izin operasional resmi dari Badan Pengawas Obat dan Makanan</div></div>
  </div>
</section>

<div class="divider-gold"></div>

<!-- TIM -->
<section id="tim">
  <div class="sec-tag">Sumber Daya Manusia</div>
  <h2 class="sec-h2" style="color:var(--putih)">Tim Profesional<br>di Balik Setiap Porsi</h2>
  <p class="sec-desc" style="color:rgba(255,255,255,0.5)">Didukung oleh tenaga ahli berpengalaman yang berdedikasi penuh dalam menghadirkan gizi terbaik.</p>
  <div class="tim-grid fade-up">
    <div class="tim-card"><div class="tim-avatar"><img src="/herwandi.jpg" style="width:100%;height:100%;object-fit:cover;border-radius:50%;"/></div><div class="tim-name">H. Seguci</div><div class="tim-jabatan">Direktur Utama</div><div class="tim-desc">Memimpin operasional dan pengembangan bisnis CV. Seguci Catering sejak awal berdiri.</div></div>
    <div class="tim-card"><div class="tim-avatar"><img src="/nur.jpg" style="width:100%;height:100%;object-fit:cover;border-radius:50%;"/></div><div class="tim-name">dr. Nutrisia, M.Gz</div><div class="tim-jabatan">Kepala Ahli Gizi</div><div class="tim-desc">Bertanggung jawab atas perancangan menu bergizi yang sesuai standar Kemenkes RI.</div></div>
    <div class="tim-card"><div class="tim-avatar"><img src="/chef.jpg" style="width:100%;height:100%;object-fit:cover;border-radius:50%;"/></div><div class="tim-name">Chef Bambang</div><div class="tim-jabatan">Head Chef</div><div class="tim-desc">Memimpin tim dapur dengan pengalaman lebih dari 15 tahun di industri katering.</div></div>
  </div>
</section>

@endsection