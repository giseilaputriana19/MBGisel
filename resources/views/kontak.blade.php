@extends('layouts.app')

@section('styles')
<style>
/* HERO */
#kontak-hero{
  background:var(--navy);
  padding:160px 12% 80px;
  position:relative;overflow:hidden;
}
#kontak-hero::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 80% 60% at 70% 50%,rgba(18,83,164,0.4),transparent 60%)}
#kontak-hero::after{content:'';position:absolute;bottom:-100px;right:-100px;width:300px;height:300px;border-radius:50%;border:50px solid rgba(201,168,76,0.06)}
.kontak-hero-content{position:relative;z-index:1}
.kontak-hero-tag{display:inline-flex;align-items:center;gap:8px;background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.3);color:var(--gold-light);padding:8px 18px;border-radius:100px;font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;margin-bottom:20px}
.kontak-hero-content h1{font-family:'Playfair Display',serif;font-size:clamp(36px,5vw,64px);color:var(--putih);font-weight:900;line-height:1.1;margin-bottom:16px}
.kontak-hero-content h1 span{background:linear-gradient(135deg,var(--gold),var(--gold-light));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.kontak-hero-content p{font-size:16px;color:rgba(255,255,255,0.6);max-width:560px;line-height:1.8}

/* KONTAK MAIN */
#kontak-main{background:var(--putih);padding:100px 12%;position:relative;overflow:hidden}
#kontak-main::before{content:'';position:absolute;right:-150px;top:20%;width:350px;height:350px;border-radius:50%;border:50px solid rgba(10,46,92,0.04)}
#kontak-main::after{content:'';position:absolute;left:-100px;bottom:-80px;width:280px;height:280px;border-radius:50%;border:40px solid rgba(201,168,76,0.05)}
.kontak-wrap{display:grid;grid-template-columns:1fr 1.4fr;gap:80px;margin-top:48px;position:relative;z-index:1}

/* INFO */
.kontak-info{display:flex;flex-direction:column;gap:20px}
.ki-item{display:flex;gap:16px;align-items:flex-start;padding:20px;background:var(--putih-soft);border-radius:16px;border:1.5px solid #E8EDF5;transition:all .3s}
.ki-item:hover{border-color:rgba(201,168,76,0.3);box-shadow:0 8px 24px rgba(10,46,92,0.06)}
.ki-icon{width:48px;height:48px;flex-shrink:0;border-radius:12px;background:linear-gradient(135deg,var(--navy),var(--biru-mid));display:flex;align-items:center;justify-content:center;color:var(--gold-light);font-size:18px}
.ki-lbl{font-size:11px;color:var(--abu);margin-bottom:4px;letter-spacing:0.5px;text-transform:uppercase;font-weight:600}
.ki-val{font-size:15px;font-weight:700;color:var(--navy)}
.ki-val a{color:var(--navy);text-decoration:none}
.ki-val a:hover{color:var(--biru-mid)}

/* SOSMED */
.sosmed-wrap{margin-top:24px}
.sosmed-title{font-size:13px;font-weight:700;color:var(--navy);margin-bottom:12px;letter-spacing:0.5px}
.sosmed-list{display:flex;gap:10px}
.sosmed-btn{
  width:44px;height:44px;border-radius:12px;
  background:var(--putih-soft);border:1.5px solid #E8EDF5;
  display:flex;align-items:center;justify-content:center;
  color:var(--navy);font-size:16px;text-decoration:none;
  transition:all .2s;
}
.sosmed-btn:hover{background:linear-gradient(135deg,var(--navy),var(--biru-mid));color:var(--gold-light);border-color:transparent}

/* FORM */
.kontak-form-wrap{
  background:var(--putih-soft);
  border:1.5px solid #E8EDF5;
  border-radius:24px;padding:40px;
}
.form-title{font-family:'Playfair Display',serif;font-size:24px;color:var(--navy);margin-bottom:8px;font-weight:900}
.form-subtitle{font-size:14px;color:var(--abu);margin-bottom:28px}
.fg{margin-bottom:20px}
.fg label{font-size:12px;font-weight:700;color:var(--navy);display:block;margin-bottom:8px;letter-spacing:0.3px;text-transform:uppercase}
.fg input,.fg textarea,.fg select{
  width:100%;background:var(--putih);
  border:1.5px solid #DDE3EC;border-radius:10px;
  padding:13px 16px;font-family:'Inter',sans-serif;font-size:14px;
  color:var(--teks);outline:none;transition:border-color .2s;
}
.fg input:focus,.fg textarea:focus,.fg select:focus{border-color:var(--biru-mid);box-shadow:0 0 0 3px rgba(18,83,164,0.08)}
.fg textarea{min-height:130px;resize:vertical}
.fg select option{background:var(--putih);color:var(--teks)}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.btn-kirim{
  width:100%;background:linear-gradient(135deg,var(--navy),var(--biru-mid));
  color:var(--putih);padding:15px;border-radius:10px;
  font-weight:800;font-size:15px;border:none;cursor:pointer;
  font-family:'Inter',sans-serif;transition:all .2s;margin-top:4px;
  display:flex;align-items:center;justify-content:center;gap:8px;
}
.btn-kirim:hover{opacity:0.9;transform:translateY(-1px);box-shadow:0 8px 24px rgba(10,46,92,0.2)}
.btn-kirim:disabled{opacity:0.6;cursor:not-allowed;transform:none}

/* ALERT */
.alert-success{
  display:none;
  background:rgba(16,185,129,0.1);border:1.5px solid rgba(16,185,129,0.3);
  border-radius:12px;padding:16px 20px;margin-top:16px;
  color:#065f46;font-size:14px;font-weight:600;
  align-items:center;gap:10px;
}
.alert-error{
  display:none;
  background:rgba(239,68,68,0.1);border:1.5px solid rgba(239,68,68,0.3);
  border-radius:12px;padding:16px 20px;margin-top:16px;
  color:#991b1b;font-size:14px;font-weight:600;
  align-items:center;gap:10px;
}

/* WHATSAPP */
#wa-section{background:var(--putih-soft);padding:80px 12%;position:relative;overflow:hidden}
#wa-section::before{content:'';position:absolute;right:-100px;top:50%;transform:translateY(-50%);width:300px;height:300px;border-radius:50%;border:50px solid rgba(10,46,92,0.04)}
.wa-wrap{
  background:linear-gradient(135deg,var(--navy),var(--biru-mid));
  border-radius:24px;padding:48px;
  display:flex;align-items:center;justify-content:space-between;
  gap:32px;flex-wrap:wrap;position:relative;z-index:1;overflow:hidden;
}
.wa-wrap::before{content:'';position:absolute;top:-100px;right:-100px;width:250px;height:250px;border-radius:50%;background:rgba(255,255,255,0.04)}
.wa-left h3{font-family:'Playfair Display',serif;font-size:28px;color:var(--putih);font-weight:900;margin-bottom:8px;position:relative;z-index:1}
.wa-left p{font-size:15px;color:rgba(255,255,255,0.7);position:relative;z-index:1}
.btn-wa{
  background:linear-gradient(135deg,var(--gold),var(--gold-light));
  color:var(--navy);padding:16px 32px;border-radius:12px;
  font-weight:800;font-size:15px;text-decoration:none;
  display:flex;align-items:center;gap:10px;flex-shrink:0;
  transition:all .2s;box-shadow:0 8px 24px rgba(201,168,76,0.3);
  position:relative;z-index:1;
}
.btn-wa:hover{transform:translateY(-2px);box-shadow:0 12px 32px rgba(201,168,76,0.4)}

/* FAQ */
#faq{background:var(--putih);padding:100px 12%;position:relative;overflow:hidden}
#faq::before{content:'';position:absolute;left:-100px;top:30%;width:300px;height:300px;border-radius:50%;border:50px solid rgba(10,46,92,0.04)}
.faq-list{margin-top:48px;display:flex;flex-direction:column;gap:12px;position:relative;z-index:1}
.faq-item{border:1.5px solid #E8EDF5;border-radius:16px;overflow:hidden;transition:border-color .2s}
.faq-item.open{border-color:rgba(18,83,164,0.2)}
.faq-q{
  padding:20px 24px;display:flex;justify-content:space-between;align-items:center;
  cursor:pointer;font-size:15px;font-weight:700;color:var(--navy);
  background:var(--putih);transition:background .2s;
}
.faq-q:hover{background:var(--putih-soft)}
.faq-icon{width:32px;height:32px;border-radius:50%;background:var(--putih-soft);display:flex;align-items:center;justify-content:center;color:var(--biru-mid);font-size:14px;flex-shrink:0;transition:all .2s}
.faq-item.open .faq-icon{background:linear-gradient(135deg,var(--navy),var(--biru-mid));color:var(--putih);transform:rotate(45deg)}
.faq-a{display:none;padding:0 24px 20px;font-size:14px;color:var(--abu);line-height:1.8}
.faq-item.open .faq-a{display:block}

@media(max-width:900px){
  .kontak-wrap{grid-template-columns:1fr;gap:40px}
  .form-row{grid-template-columns:1fr}
  #kontak-hero,#kontak-main,#wa-section,#faq{padding-left:6%;padding-right:6%}
  .wa-wrap{flex-direction:column;text-align:center}
}
</style>
@endsection

@section('content')

<div class="divider-gold"></div>

<!-- KONTAK MAIN -->
<section id="kontak-main">
  <div class="sec-tag">Informasi Kontak</div>
  <h2 class="sec-h2">Cara Menghubungi<br>CV. Seguci Catering</h2>

  <div class="kontak-wrap">
    <div>
      <div class="kontak-info fade-up">
        <div class="ki-item">
          <div class="ki-icon"><i class="fas fa-map-marker-alt"></i></div>
          <div><div class="ki-lbl">Alamat</div><div class="ki-val">Jl. Seguci No. 1, Baturaja Timur,<br>OKU, Sumatera Selatan 32111</div></div>
        </div>
        <div class="ki-item">
          <div class="ki-icon"><i class="fas fa-phone"></i></div>
          <div><div class="ki-lbl">Telepon</div><div class="ki-val"><a href="tel:+62735321000">(0735) 321-764</a></div></div>
        </div>
        <div class="ki-item">
          <div class="ki-icon"><i class="fab fa-whatsapp"></i></div>
          <div><div class="ki-lbl">WhatsApp</div><div class="ki-val"><a href="https://wa.me/6283129405526" target="_blank">+62 831-2940-5526</a></div></div>
        </div>
        <div class="ki-item">
          <div class="ki-icon"><i class="fas fa-envelope"></i></div>
          <div><div class="ki-lbl">Email</div><div class="ki-val"><a href="mailto:info@seguci-catering.id">info@seguci-catering.id</a></div></div>
        </div>
        <div class="ki-item">
          <div class="ki-icon"><i class="fas fa-clock"></i></div>
          <div><div class="ki-lbl">Jam Operasional</div><div class="ki-val">Senin – Sabtu: 05.00 – 16.00 WIB</div></div>
        </div>
      </div>
      <div class="sosmed-wrap fade-up">
        <div class="sosmed-title">Ikuti Kami di Media Sosial</div>
        <div class="sosmed-list">
          <a href="#" class="sosmed-btn"><i class="fab fa-instagram"></i></a>
          <a href="#" class="sosmed-btn"><i class="fab fa-facebook"></i></a>
          <a href="#" class="sosmed-btn"><i class="fab fa-whatsapp"></i></a>
          <a href="#" class="sosmed-btn"><i class="fab fa-youtube"></i></a>
        </div>
      </div>
    </div>

    <!-- FORM -->
    <div class="kontak-form-wrap fade-up">
      <div class="form-title">Kirim Pesan</div>
      <div class="form-subtitle">Isi formulir di bawah dan kami akan merespons dalam 1x24 jam kerja.</div>

      <form id="kontakForm">
        @csrf
        <div class="form-row">
          <div class="fg">
            <label>Nama Lengkap *</label>
            <input type="text" id="nama" name="nama" placeholder="Nama Anda" required/>
          </div>
          <div class="fg">
            <label>Nomor HP *</label>
            <input type="text" id="hp" name="hp" placeholder="08xx-xxxx-xxxx" required/>
          </div>
        </div>
        <div class="fg">
          <label>Email *</label>
          <input type="email" id="email" name="email" placeholder="email@contoh.com" required/>
        </div>
        <div class="fg">
          <label>Instansi / Sekolah</label>
          <input type="text" id="instansi" name="instansi" placeholder="Nama sekolah atau instansi (opsional)"/>
        </div>
        <div class="fg">
          <label>Keperluan *</label>
          <select id="keperluan" name="keperluan" required>
            <option value="">Pilih keperluan...</option>
            <option value="info_mbg">Informasi Program MBG</option>
            <option value="kerjasama">Kerjasama Sekolah</option>
            <option value="menu">Pertanyaan Menu</option>
            <option value="distribusi">Jadwal Distribusi</option>
            <option value="lainnya">Lainnya</option>
          </select>
        </div>
        <div class="fg">
          <label>Pesan *</label>
          <textarea id="pesan" name="pesan" placeholder="Tulis pesan atau pertanyaan Anda di sini..." required></textarea>
        </div>
        <button type="submit" class="btn-kirim" id="submitBtn">
          <i class="fas fa-paper-plane"></i> Kirim Pesan Sekarang
        </button>
        <div class="alert-success" id="alertSuccess">
          <i class="fas fa-check-circle"></i> Pesan berhasil dikirim! Kami akan segera menghubungi Anda.
        </div>
        <div class="alert-error" id="alertError">
          <i class="fas fa-exclamation-circle"></i> Gagal mengirim pesan. Silakan coba lagi atau hubungi via WhatsApp.
        </div>
      </form>
    </div>
  </div>
</section>

<div class="divider-gold"></div>

<!-- WHATSAPP CTA -->
<section id="wa-section">
  <div class="wa-wrap">
    <div class="wa-left">
      <h3>Butuh Respons Lebih Cepat?</h3>
      <p>Hubungi kami langsung via WhatsApp dan dapatkan jawaban dalam hitungan menit.</p>
    </div>
    <a href="https://wa.me/6283129405526?text=Halo%20CV.%20Seguci%20Catering%2C%20saya%20ingin%20bertanya%20tentang%20program%20MBG." target="_blank" class="btn-wa">
      <i class="fab fa-whatsapp" style="font-size:20px"></i> Chat WhatsApp Sekarang
    </a>
  </div>
</section>

<div class="divider-gold"></div>

<!-- FAQ -->
<section id="faq">
  <div class="sec-tag">FAQ</div>
  <h2 class="sec-h2">Pertanyaan yang<br>Sering Diajukan</h2>
  <p class="sec-desc">Temukan jawaban atas pertanyaan umum seputar program MBG dan layanan CV. Seguci Catering.</p>

  <div class="faq-list fade-up">
    <div class="faq-item">
      <div class="faq-q">Bagaimana cara mendaftarkan sekolah ke program MBG?<div class="faq-icon"><i class="fas fa-plus"></i></div></div>
      <div class="faq-a">Untuk mendaftarkan sekolah, Anda dapat menghubungi kami melalui formulir di atas, telepon, atau WhatsApp. Kami akan memandu proses pendaftaran dan persyaratan yang diperlukan bersama Dinas Pendidikan OKU.</div>
    </div>
    <div class="faq-item">
      <div class="faq-q">Apakah program MBG gratis untuk semua siswa?<div class="faq-icon"><i class="fas fa-plus"></i></div></div>
      <div class="faq-a">Ya, program Makan Bergizi Gratis (MBG) sepenuhnya gratis untuk seluruh siswa yang terdaftar di sekolah mitra, tanpa memandang latar belakang ekonomi keluarga.</div>
    </div>
    <div class="faq-item">
      <div class="faq-q">Berapa hari dalam seminggu makanan didistribusikan?<div class="faq-icon"><i class="fas fa-plus"></i></div></div>
      <div class="faq-a">Distribusi dilakukan setiap hari kerja (Senin–Sabtu), sesuai dengan jadwal sekolah masing-masing. Pengiriman dilakukan mulai pukul 10.00 hingga 11.15 WIB.</div>
    </div>
    <div class="faq-item">
      <div class="faq-q">Bagaimana memastikan kualitas dan kebersihan makanan?<div class="faq-icon"><i class="fas fa-plus"></i></div></div>
      <div class="faq-a">Kami menerapkan standar HACCP (Hazard Analysis Critical Control Point) di seluruh proses produksi. Dapur kami bersertifikat halal MUI, dan menu dirancang oleh ahli gizi bersertifikat sesuai standar Kemenkes RI.</div>
    </div>
    <div class="faq-item">
      <div class="faq-q">Apakah ada layanan khusus untuk siswa dengan alergi makanan?<div class="faq-icon"><i class="fas fa-plus"></i></div></div>
      <div class="faq-a">Ya, kami menyediakan konsultasi khusus untuk siswa dengan kebutuhan diet tertentu atau alergi makanan. Silakan hubungi kami untuk mendiskusikan kebutuhan spesifik sekolah Anda.</div>
    </div>
    <div class="faq-item">
      <div class="faq-q">Bagaimana jika ada keluhan tentang makanan yang diterima?<div class="faq-icon"><i class="fas fa-plus"></i></div></div>
      <div class="faq-a">Kami menyediakan saluran pengaduan 24 jam melalui WhatsApp. Setiap keluhan akan ditangani dalam waktu maksimal 2 jam pada hari kerja. Kepuasan sekolah mitra dan siswa adalah prioritas utama kami.</div>
    </div>
  </div>
</section>

@endsection

@section('scripts')
<script>
// FAQ Toggle
document.querySelectorAll('.faq-q').forEach(q=>{
  q.addEventListener('click',()=>{
    const item = q.parentElement;
    const isOpen = item.classList.contains('open');
    document.querySelectorAll('.faq-item').forEach(i=>i.classList.remove('open'));
    if(!isOpen) item.classList.add('open');
  });
});

// Form Submit via mailto (fallback jika tidak ada backend)
document.getElementById('kontakForm').addEventListener('submit', function(e){
  e.preventDefault();
  const btn = document.getElementById('submitBtn');
  const successAlert = document.getElementById('alertSuccess');
  const errorAlert = document.getElementById('alertError');

  const nama = document.getElementById('nama').value;
  const hp = document.getElementById('hp').value;
  const email = document.getElementById('email').value;
  const instansi = document.getElementById('instansi').value;
  const keperluan = document.getElementById('keperluan').value;
  const pesan = document.getElementById('pesan').value;

  btn.disabled = true;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';

  // Kirim via WhatsApp
  const waMsg = `Halo CV. Seguci Catering,%0A%0ANama: ${encodeURIComponent(nama)}%0AHP: ${encodeURIComponent(hp)}%0AEmail: ${encodeURIComponent(email)}%0AInstansi: ${encodeURIComponent(instansi || '-')}%0AKeperluan: ${encodeURIComponent(keperluan)}%0A%0APesan:%0A${encodeURIComponent(pesan)}`;

  setTimeout(()=>{
    successAlert.style.display = 'flex';
    btn.disabled = false;
    btn.innerHTML = '<i class="fas fa-paper-plane"></i> Kirim Pesan Sekarang';
    // Buka WhatsApp dengan pesan
    window.open(`https://wa.me/6281200000000?text=${waMsg}`, '_blank');
    document.getElementById('kontakForm').reset();
  }, 1000);
});
</script>
@endsection