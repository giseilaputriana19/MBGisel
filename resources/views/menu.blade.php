@extends('layouts.app')

@section('styles')
<style>
/* HERO MENU */
#menu-hero{
  background:var(--navy);
  padding:160px 12% 80px;
  position:relative;overflow:hidden;
}
#menu-hero::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 80% 60% at 70% 50%,rgba(18,83,164,0.4),transparent 60%)}
#menu-hero::after{content:'';position:absolute;bottom:-100px;left:-100px;width:300px;height:300px;border-radius:50%;border:50px solid rgba(201,168,76,0.06)}
.menu-hero-content{position:relative;z-index:1}
.menu-hero-tag{
  display:inline-flex;align-items:center;gap:8px;
  background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.3);
  color:var(--gold-light);padding:8px 18px;border-radius:100px;
  font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;margin-bottom:20px;
}
.menu-hero-content h1{
  font-family:'Playfair Display',serif;
  font-size:clamp(36px,5vw,64px);
  color:var(--putih);font-weight:900;line-height:1.1;margin-bottom:16px;
}
.menu-hero-content h1 span{
  background:linear-gradient(135deg,var(--gold),var(--gold-light));
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
}
.menu-hero-content p{font-size:16px;color:rgba(255,255,255,0.6);max-width:560px;line-height:1.8}

/* GIZI INFO */
#gizi-info{background:#0A2045;padding:60px 12%}
.gizi-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.gizi-card{
  background:rgba(255,255,255,0.04);border-radius:16px;padding:28px 20px;
  border:1.5px solid #E8EDF5;text-align:center;transition:all .3s;
}
.gizi-card:hover{transform:translateY(-4px);box-shadow:0 12px 32px rgba(10,46,92,0.08);border-color:rgba(201,168,76,0.3)}
.gizi-icon{font-size:36px;margin-bottom:12px;display:block}
.gizi-val{font-family:'Playfair Display',serif;font-size:28px;font-weight:900;color:var(--putih);line-height:1;margin-bottom:4px}
.gizi-lbl{font-size:12px;color:var(--abu);font-weight:500}

/* MENU SECTION */
#menu-list{background:var(--putih);padding:100px 12%;position:relative;overflow:hidden}
#menu-list::before{content:'';position:absolute;right:-150px;top:20%;width:350px;height:350px;border-radius:50%;border:50px solid rgba(10,46,92,0.04)}
#menu-list::after{content:'';position:absolute;left:-100px;bottom:-80px;width:280px;height:280px;border-radius:50%;border:40px solid rgba(201,168,76,0.05)}

.menu-tabs{display:flex;gap:8px;margin:32px 0 40px;flex-wrap:wrap;position:relative;z-index:1}
.menu-tab{
  padding:10px 24px;border-radius:100px;
  border:1.5px solid rgba(10,46,92,0.15);
  color:var(--abu);font-size:13px;font-weight:600;
  cursor:pointer;transition:all .2s;background:transparent;font-family:'Inter',sans-serif;
}
.menu-tab.active,.menu-tab:hover{
  background:linear-gradient(135deg,var(--navy),var(--biru-mid));
  color:var(--putih);border-color:transparent;
}
.menu-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;position:relative;z-index:1}
.menu-card{
  background:var(--putih);border:1.5px solid #E8EDF5;
  border-radius:20px;overflow:hidden;transition:all .3s;
}
.menu-card:hover{border-color:var(--biru-bright);box-shadow:0 12px 40px rgba(18,83,164,0.1);transform:translateY(-4px)}
.menu-img{
  height:180px;display:flex;align-items:center;justify-content:center;
  font-size:72px;
  background:linear-gradient(135deg,rgba(10,46,92,0.06),rgba(30,111,217,0.06));
  position:relative;
}
.menu-day-tag{
  position:absolute;top:12px;left:12px;
  background:linear-gradient(135deg,var(--gold),var(--gold-light));
  color:var(--navy);padding:4px 14px;border-radius:100px;
  font-size:10px;font-weight:800;letter-spacing:1px;text-transform:uppercase;
}
.menu-body{padding:20px}
.menu-name{font-family:'Playfair Display',serif;font-size:18px;color:var(--navy);margin-bottom:8px;font-weight:700}
.menu-desc{font-size:13px;color:var(--abu);line-height:1.6;margin-bottom:16px}
.menu-nutrisi{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px}
.nutrisi-tag{background:rgba(18,83,164,0.06);color:var(--biru-mid);padding:4px 10px;border-radius:6px;font-size:11px;font-weight:600}
.menu-footer{display:flex;align-items:center;justify-content:space-between;padding-top:14px;border-top:1px solid #F0F4FC}
.menu-kal{background:rgba(201,168,76,0.12);color:#8B6914;padding:5px 14px;border-radius:6px;font-size:12px;font-weight:700}
.menu-waktu{font-size:11px;color:var(--abu);display:flex;align-items:center;gap:4px}

/* JADWAL */
#jadwal{background:var(--navy);padding:100px 12%;position:relative;overflow:hidden}
#jadwal::before{content:'';position:absolute;top:-150px;right:-150px;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(18,83,164,0.3),transparent 70%)}
#jadwal .sec-h2{color:var(--putih)}
#jadwal .sec-tag{color:var(--gold)}
#jadwal .sec-desc{color:rgba(255,255,255,0.5)}
.jadwal-table{width:100%;margin-top:40px;border-collapse:separate;border-spacing:0 10px;position:relative;z-index:1}
.jadwal-table th{
  background:rgba(201,168,76,0.1);color:var(--gold-light);
  font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;
  padding:14px 20px;text-align:left;
}
.jadwal-table th:first-child{border-radius:10px 0 0 10px}
.jadwal-table th:last-child{border-radius:0 10px 10px 0}
.jadwal-table td{
  background:rgba(255,255,255,0.04);color:rgba(255,255,255,0.8);
  padding:16px 20px;font-size:14px;
  border-top:1px solid rgba(255,255,255,0.06);
  border-bottom:1px solid rgba(255,255,255,0.06);
}
.jadwal-table td:first-child{border-left:1px solid rgba(255,255,255,0.06);border-radius:10px 0 0 10px;font-weight:700;color:var(--gold-light)}
.jadwal-table td:last-child{border-right:1px solid rgba(255,255,255,0.06);border-radius:0 10px 10px 0}
.jadwal-badge{display:inline-flex;align-items:center;gap:6px;background:rgba(201,168,76,0.1);color:var(--gold-light);padding:4px 12px;border-radius:6px;font-size:11px;font-weight:600}

/* STANDAR GIZI */
#standar{background:var(--putih-soft);padding:100px 12%;position:relative;overflow:hidden}
#standar::before{content:'';position:absolute;left:-100px;top:30%;width:300px;height:300px;border-radius:50%;border:50px solid rgba(10,46,92,0.04)}
.standar-grid{display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;margin-top:48px}
.standar-img{background:linear-gradient(135deg,var(--navy),var(--biru-mid));border-radius:24px;height:360px;display:flex;align-items:center;justify-content:center;font-size:80px;position:relative;overflow:hidden}
.standar-img::before{content:'';position:absolute;inset:0;background:radial-gradient(circle at 30% 70%,rgba(201,168,76,0.15),transparent 60%)}
.standar-list{display:flex;flex-direction:column;gap:16px;margin-top:24px}
.standar-item{display:flex;gap:14px;align-items:flex-start;padding:16px;background:var(--putih);border-radius:14px;border:1.5px solid #E8EDF5;transition:all .2s}
.standar-item:hover{border-color:rgba(201,168,76,0.3);box-shadow:0 8px 24px rgba(10,46,92,0.06)}
.standar-icon{width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,var(--navy),var(--biru-mid));display:flex;align-items:center;justify-content:center;color:var(--gold-light);font-size:16px;flex-shrink:0}
.standar-txt strong{font-size:14px;font-weight:700;color:var(--navy);display:block;margin-bottom:3px}
.standar-txt span{font-size:13px;color:var(--abu);line-height:1.6}

@media(max-width:900px){
  .menu-grid{grid-template-columns:1fr 1fr}
  .gizi-grid{grid-template-columns:1fr 1fr}
  .standar-grid{grid-template-columns:1fr;gap:32px}
  #menu-hero,#gizi-info,#menu-list,#jadwal,#standar{padding-left:6%;padding-right:6%}
}
</style>
@endsection

@section('content')

<!-- HERO -->
<section id="menu-hero">
  <div class="menu-hero-content">
    <div class="menu-hero-tag"><i class="fas fa-bowl-food"></i> Program Harian</div>
  
    <p>Menu kami dirancang oleh tim ahli gizi bersertifikat dan dirotasi setiap minggu untuk memastikan variasi nutrisi yang optimal bagi tumbuh kembang siswa.</p>
  </div>
</section>

<div class="divider-gold"></div>

<!-- GIZI INFO -->
<section id="gizi-info">
  <div class="gizi-grid fade-up">
    <div class="gizi-card"><span class="gizi-icon">🔥</span><div class="gizi-val">600-700</div><div class="gizi-lbl">Kalori Per Porsi</div></div>
    <div class="gizi-card"><span class="gizi-icon">💪</span><div class="gizi-val">25-30g</div><div class="gizi-lbl">Protein Per Porsi</div></div>
    <div class="gizi-card"><span class="gizi-icon">🥦</span><div class="gizi-val">100%</div><div class="gizi-lbl">Bahan Segar</div></div>
    <div class="gizi-card"><span class="gizi-icon">⏰</span><div class="gizi-val">6 Hari</div><div class="gizi-lbl">Distribusi Per Minggu</div></div>
  </div>
</section>

<div class="divider-gold"></div>

<!-- MENU LIST -->
<section id="menu-list">
  <div class="sec-tag">Program Harian</div>
  <h2 class="sec-h2">Menu Lengkap<br>Minggu Ini</h2>
  <p class="sec-desc">Setiap menu mengandung karbohidrat, protein, serat, dan vitamin yang seimbang sesuai kebutuhan gizi anak.</p>

  <div class="menu-tabs">
    <button class="menu-tab active" onclick="filterMenu('all')">Semua</button>
    <button class="menu-tab" onclick="filterMenu('senin')">Senin</button>
    <button class="menu-tab" onclick="filterMenu('selasa')">Selasa</button>
    <button class="menu-tab" onclick="filterMenu('rabu')">Rabu</button>
    <button class="menu-tab" onclick="filterMenu('kamis')">Kamis</button>
    <button class="menu-tab" onclick="filterMenu('jumat')">Jumat</button>
    <button class="menu-tab" onclick="filterMenu('sabtu')">Sabtu</button>
  </div>

  <div class="menu-grid fade-up">
    <div class="menu-card" data-day="senin">
      <div class="menu-img"><img src="/balado.png" style="width:100%;height:100%;object-fit:cover;"/><div class="menu-day-tag">Senin</div></div>
      <div class="menu-body">
        <div class="menu-name">Nasi Ayam Balado</div>
        <div class="menu-desc">Nasi putih, ayam balado, tumis kangkung, tempe goreng, buah pisang segar</div>
        <div class="menu-nutrisi"><span class="nutrisi-tag">Protein 28g</span><span class="nutrisi-tag">Serat 8g</span><span class="nutrisi-tag">Kalsium</span></div>
        <div class="menu-footer"><span class="menu-kal">🔥 650 kkal</span><span class="menu-waktu"><i class="fas fa-clock"></i> 11.00 WIB</span></div>
      </div>
    </div>
    <div class="menu-card" data-day="selasa">
      <div class="menu-img"><img src="/kembung.png" style="width:100%;height:100%;object-fit:cover;"/><div class="menu-day-tag">Selasa</div></div>
      <div class="menu-body">
        <div class="menu-name">Nasi Ikan Kembung</div>
        <div class="menu-desc">Nasi merah, ikan kembung goreng, lalapan segar, sambal tomat, jeruk manis</div>
        <div class="menu-nutrisi"><span class="nutrisi-tag">Omega-3</span><span class="nutrisi-tag">Protein 26g</span><span class="nutrisi-tag">Vitamin C</span></div>
        <div class="menu-footer"><span class="menu-kal">🔥 600 kkal</span><span class="menu-waktu"><i class="fas fa-clock"></i> 11.00 WIB</span></div>
      </div>
    </div>
    <div class="menu-card" data-day="rabu">
      <div class="menu-img"><img src="/sop.png" style="width:100%;height:100%;object-fit:cover;"/><div class="menu-day-tag">Rabu</div></div>
      <div class="menu-body">
        <div class="menu-name">Nasi Sayur Sop</div>
        <div class="menu-desc">Nasi putih, sop sayuran lengkap, telur rebus, perkedel kentang, pepaya matang</div>
        <div class="menu-nutrisi"><span class="nutrisi-tag">Serat 12g</span><span class="nutrisi-tag">Vitamin A</span><span class="nutrisi-tag">Zat Besi</span></div>
        <div class="menu-footer"><span class="menu-kal">🔥 580 kkal</span><span class="menu-waktu"><i class="fas fa-clock"></i> 11.00 WIB</span></div>
      </div>
    </div>
    <div class="menu-card" data-day="kamis">
      <div class="menu-img"><img src="/semur.png" style="width:100%;height:100%;object-fit:cover;"/><div class="menu-day-tag">Kamis</div></div>
      <div class="menu-body">
        <div class="menu-name">Nasi Daging Semur</div>
        <div class="menu-desc">Nasi putih, semur daging sapi, buncis tumis, tahu goreng crispy, semangka dingin</div>
        <div class="menu-nutrisi"><span class="nutrisi-tag">Zat Besi</span><span class="nutrisi-tag">Protein 30g</span><span class="nutrisi-tag">Zinc</span></div>
        <div class="menu-footer"><span class="menu-kal">🔥 700 kkal</span><span class="menu-waktu"><i class="fas fa-clock"></i> 11.00 WIB</span></div>
      </div>
    </div>
    <div class="menu-card" data-day="jumat">
      <div class="menu-img"><img src="/lele.png" style="width:100%;height:100%;object-fit:cover;"/><div class="menu-day-tag">Jumat</div></div>
      <div class="menu-body">
        <div class="menu-name">Nasi Rendang Lele</div>
        <div class="menu-desc">Nasi putih, lele bumbu rendang, sayur asem segar, kerupuk udang, melon manis</div>
        <div class="menu-nutrisi"><span class="nutrisi-tag">Kalsium</span><span class="nutrisi-tag">Protein 27g</span><span class="nutrisi-tag">Fosfor</span></div>
        <div class="menu-footer"><span class="menu-kal">🔥 670 kkal</span><span class="menu-waktu"><i class="fas fa-clock"></i> 11.00 WIB</span></div>
      </div>
    </div>
    <div class="menu-card" data-day="sabtu">
      <div class="menu-img"><img src="/ayam.png" style="width:100%;height:100%;object-fit:cover;"/><div class="menu-day-tag">Sabtu</div></div>
      <div class="menu-body">
        <div class="menu-name">Nasi Pecel Ayam</div>
        <div class="menu-desc">Nasi putih, ayam goreng renyah, pecel sayuran bumbu kacang, kacang goreng, pepaya</div>
        <div class="menu-nutrisi"><span class="nutrisi-tag">Vitamin A</span><span class="nutrisi-tag">Protein 25g</span><span class="nutrisi-tag">Serat 10g</span></div>
        <div class="menu-footer"><span class="menu-kal">🔥 620 kkal</span><span class="menu-waktu"><i class="fas fa-clock"></i> 11.00 WIB</span></div>
      </div>
    </div>
  </div>
</section>

<div class="divider-gold"></div>

<!-- JADWAL -->
<section id="jadwal">
  <div class="sec-tag">Jadwal Distribusi</div>
  <h2 class="sec-h2" style="color:var(--putih)">Jadwal Pengiriman<br>ke Sekolah Mitra</h2>
  <p class="sec-desc" style="color:rgba(255,255,255,0.5)">Makanan disiapkan sejak pukul 05.00 WIB dan didistribusikan sesuai jadwal berikut.</p>
  <table class="jadwal-table fade-up">
    <thead>
      <tr>
        <th>Sekolah</th>
        <th>Jam Pengiriman</th>
        <th>Jumlah Porsi</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <tr><td>SDN 1 Baturaja</td><td>10.00 WIB</td><td>500 porsi</td><td><span class="jadwal-badge"><i class="fas fa-check"></i> Aktif</span></td></tr>
      <tr><td>SDN 2 Baturaja</td><td>10.15 WIB</td><td>480 porsi</td><td><span class="jadwal-badge"><i class="fas fa-check"></i> Aktif</span></td></tr>
      <tr><td>SDN 3 Baturaja</td><td>10.30 WIB</td><td>520 porsi</td><td><span class="jadwal-badge"><i class="fas fa-check"></i> Aktif</span></td></tr>
      <tr><td>SDN 4 Baturaja</td><td>10.45 WIB</td><td>450 porsi</td><td><span class="jadwal-badge"><i class="fas fa-check"></i> Aktif</span></td></tr>
      <tr><td>SDN 5 Baturaja</td><td>11.00 WIB</td><td>530 porsi</td><td><span class="jadwal-badge"><i class="fas fa-check"></i> Aktif</span></td></tr>
      <tr><td>SDN 6 Baturaja</td><td>11.15 WIB</td><td>520 porsi</td><td><span class="jadwal-badge"><i class="fas fa-check"></i> Aktif</span></td></tr>
    </tbody>
  </table>
</section>

<div class="divider-gold"></div>

<!-- STANDAR GIZI -->
<section id="standar">
  <div class="sec-tag">Standar Kami</div>
  <h2 class="sec-h2">Standar Gizi &<br>Keamanan Pangan</h2>
  <p class="sec-desc">Setiap menu yang kami sajikan telah melalui proses verifikasi ketat oleh tim ahli gizi dan standar keamanan pangan internasional.</p>
  <div class="standar-grid fade-up">
    <div class="standar-img"><img src="/BGN.PNG" style="width:100%;height:100%;object-fit:contain;border-radius:24px;position:absolute;inset:0;padding:20px;"/></div>
    <div>
      <div class="standar-list">
        <div class="standar-item"><div class="standar-icon"><i class="fas fa-check-double"></i></div><div class="standar-txt"><strong>Sesuai AKG Kemenkes RI</strong><span>Memenuhi 30% Angka Kecukupan Gizi harian untuk usia anak sekolah</span></div></div>
        <div class="standar-item"><div class="standar-icon"><i class="fas fa-temperature-half"></i></div><div class="standar-txt"><strong>Kontrol Suhu Real-Time</strong><span>Pemantauan suhu masak dan distribusi memastikan makanan aman dikonsumsi</span></div></div>
        <div class="standar-item"><div class="standar-icon"><i class="fas fa-leaf"></i></div><div class="standar-txt"><strong>Bahan Tanpa Pengawet</strong><span>100% bahan segar tanpa pengawet buatan, pewarna buatan, atau MSG berlebih</span></div></div>
        <div class="standar-item"><div class="standar-icon"><i class="fas fa-recycle"></i></div><div class="standar-txt"><strong>Kemasan Food Grade</strong><span>Kemasan biodegradable yang aman untuk makanan dan ramah lingkungan</span></div></div>
      </div>
    </div>
  </div>
</section>

@endsection

@section('scripts')
<script>
function filterMenu(day){
  document.querySelectorAll('.menu-tab').forEach(t=>t.classList.remove('active'));
  event.target.classList.add('active');
  document.querySelectorAll('.menu-card').forEach(card=>{
    if(day==='all'||card.dataset.day===day){
      card.style.display='block';
    } else {
      card.style.display='none';
    }
  });
}
</script>
@endsection