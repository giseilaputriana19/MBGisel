<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>MBG SPPG – CV. Seguci Catering</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --navy:#05142B;--biru:#0A2E5C;--biru-mid:#1253A4;--biru-bright:#1E6FD9;
  --gold:#C9A84C;--gold-light:#E8C97A;--putih:#FFFFFF;--putih-soft:#F0F4FC;
  --teks:#0D1B2A;--abu:#6B7A99;
}
html{scroll-behavior:smooth}
body{font-family:'Inter',sans-serif;color:var(--teks);background:var(--putih);overflow-x:hidden}
::-webkit-scrollbar{width:6px}
::-webkit-scrollbar-track{background:var(--navy)}
::-webkit-scrollbar-thumb{background:var(--gold);border-radius:3px}

/* NAV */
nav{
  position:fixed;top:0;left:0;right:0;z-index:1000;
  padding:0 6%;height:72px;
  display:flex;align-items:center;justify-content:space-between;
  background:rgba(5,20,43,0.97);
  backdrop-filter:blur(20px);
  border-bottom:1px solid rgba(201,168,76,0.2);
  transition:all .3s;
}
.nav-brand{display:flex;align-items:center;gap:12px;text-decoration:none}
.nav-logo-img{width:44px;height:44px;border-radius:50%;object-fit:cover;border:2px solid rgba(201,168,76,0.4)}
.nav-logo-fallback{
  width:44px;height:44px;border-radius:50%;
  background:linear-gradient(135deg,var(--gold),var(--gold-light));
  display:flex;align-items:center;justify-content:center;
  font-family:'Playfair Display',serif;font-weight:900;
  color:var(--navy);font-size:13px;flex-shrink:0;
}
.nav-text{color:var(--putih);line-height:1.2}
.nav-text .top{font-size:13px;font-weight:700;letter-spacing:0.5px}
.nav-text .bot{font-size:10px;color:var(--gold);letter-spacing:1px;font-weight:600;text-transform:uppercase}
.nav-links{display:flex;gap:16px;list-style:none}
.nav-links a{color:rgba(255,255,255,0.7);text-decoration:none;font-size:12px;font-weight:500;transition:color .2s;position:relative}
.nav-links a::after{content:'';position:absolute;bottom:-4px;left:0;right:0;height:1px;background:var(--gold);transform:scaleX(0);transition:transform .2s}
.nav-links a:hover{color:var(--gold-light)}
.nav-links a:hover::after{transform:scaleX(1)}
.nav-links a.active{color:var(--gold-light)}
.nav-links a.active::after{transform:scaleX(1)}
.nav-cta{background:linear-gradient(135deg,var(--gold),var(--gold-light));color:var(--navy)!important;padding:8px 20px;border-radius:6px;font-weight:700!important;font-size:13px!important}
.nav-cta::after{display:none!important}

/* DIVIDER */
.divider-gold{height:1px;background:linear-gradient(90deg,transparent,var(--gold),transparent)}

/* SECTION BASE */
.sec{padding:100px 6%}
.sec-tag{font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--gold);margin-bottom:12px;display:flex;align-items:center;gap:8px}
.sec-tag::before{content:'';width:24px;height:1px;background:var(--gold)}
.sec-h2{font-family:'Inter',sans-serif;font-size:clamp(28px,3.5vw,46px);color:var(--navy);font-weight:900;margin-bottom:16px;line-height:1.2}
.sec-desc{font-size:15px;color:var(--abu);line-height:1.8;max-width:560px}

/* FOOTER */
footer{background:#020D1A;padding:60px 6% 32px}
.footer-top{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:48px;padding-bottom:40px;border-bottom:1px solid rgba(255,255,255,0.06)}
.fb-logo{font-family:'Playfair Display',serif;font-size:22px;color:var(--putih);margin-bottom:12px}
.fb-logo span{color:var(--gold)}
.footer-brand-sec p{font-size:13px;color:rgba(255,255,255,0.4);line-height:1.7;max-width:240px}
.footer-col h4{font-size:11px;font-weight:700;color:var(--gold);letter-spacing:1.5px;text-transform:uppercase;margin-bottom:16px}
.footer-col ul{list-style:none;display:flex;flex-direction:column;gap:10px}
.footer-col ul a{font-size:13px;color:rgba(255,255,255,0.45);text-decoration:none;transition:color .2s}
.footer-col ul a:hover{color:var(--putih)}
.footer-bottom{display:flex;justify-content:space-between;align-items:center;padding-top:28px;flex-wrap:wrap;gap:12px}
.footer-bottom p{font-size:12px;color:rgba(255,255,255,0.3)}
.footer-socials{display:flex;gap:12px}
.fs-icon{width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,0.06);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.4);font-size:14px;transition:all .2s;text-decoration:none}
.fs-icon:hover{background:var(--gold);color:var(--navy)}

.fade-up{opacity:0;transform:translateY(30px);transition:opacity .6s ease,transform .6s ease}
.fade-up.visible{opacity:1;transform:translateY(0)}

@media(max-width:900px){
  nav .nav-links{display:none}
  .footer-top{grid-template-columns:1fr 1fr;gap:32px}
}

@yield('styles')
</style>
</head>
<body>

<!-- NAV -->
<nav id="navbar">
  <a href="/" class="nav-brand">
    <img src="/SPPG.jpg" alt="Logo" class="nav-logo-img"
  <div class="nav-logo-fallback">
    <div class="nav-text">
      <div class="top">CV. SEGUCI CATERING</div>
      <div class="bot">SPPG BATURAJA TIMUR</div>
    </div>
  </a>
  <ul class="nav-links">
    <li><a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
    <li><a href="/tentang" class="{{ request()->is('tentang') ? 'active' : '' }}">Tentang</a></li>
    <li><a href="/menu" class="{{ request()->is('menu') ? 'active' : '' }}">Menu</a></li>
    <li><a href="/sekolah" class="{{ request()->is('sekolah') ? 'active' : '' }}">Sekolah Mitra</a></li>
    <li><a href="/galeri" class="{{ request()->is('galeri') ? 'active' : '' }}">Galeri</a></li>
    <li><a href="/berita" class="{{ request()->is('berita') ? 'active' : '' }}">Berita</a></li>
    <li><a href="/kontak" class="nav-cta">Hubungi Kami</a></li>
  </ul>
</nav>

<!-- CONTENT -->
@yield('content')

<!-- FOOTER -->
<footer>
  <div class="footer-top">
    <div class="footer-brand-sec">
      <div class="fb-logo">CV. Seguci <span>Catering</span></div>
      <p>Mitra resmi SPPG Baturaja Timur untuk program Makan Bergizi Gratis, berkomitmen mewujudkan generasi sehat dan cerdas melalui gizi terbaik.</p>
      <div style="margin-top:20px;display:flex;align-items:center;gap:8px;flex-wrap:wrap">
        <span style="background:rgba(201,168,76,0.15);color:var(--gold);padding:3px 10px;border-radius:4px;font-size:11px;font-weight:700">KEMENKES RI</span>
        <span style="background:rgba(201,168,76,0.15);color:var(--gold);padding:3px 10px;border-radius:4px;font-size:11px;font-weight:700">HALAL MUI</span>
        <span style="background:rgba(201,168,76,0.15);color:var(--gold);padding:3px 10px;border-radius:4px;font-size:11px;font-weight:700">BPOM</span>
      </div>
    </div>
    <div class="footer-col"><h4>Navigasi</h4><ul>
      <li><a href="/">Home</a></li>
      <li><a href="/tentang">Tentang Kami</a></li>
      <li><a href="/menu">Menu Harian</a></li>
      <li><a href="/sekolah">Sekolah Mitra</a></li>
      <li><a href="/galeri">Galeri</a></li>
      <li><a href="/berita">Berita</a></li>
    </ul></div>
    <div class="footer-col"><h4>Program</h4><ul>
      <li><a href="#">MBG 2026</a></li>
      <li><a href="#">Jadwal Distribusi</a></li>
      <li><a href="#">Info Gizi</a></li>
      <li><a href="#">Kerjasama</a></li>
    </ul></div>
    <div class="footer-col"><h4>Kontak</h4><ul>
      <li><a href="#">Baturaja Timur, OKU</a></li>
      <li><a href="#">Sumatera Selatan</a></li>
      <li><a href="#">(0735) 321-XXX</a></li>
      <li><a href="/kontak">info@seguci.id</a></li>
    </ul></div>
  </div>
  <div class="footer-bottom">
    <p>© 2026 CV. Seguci Catering · SPPG Baturaja Timur, OKU, Sumatera Selatan</p>
    <div class="footer-socials">
      <a href="#" class="fs-icon"><i class="fab fa-instagram"></i></a>
      <a href="#" class="fs-icon"><i class="fab fa-facebook"></i></a>
      <a href="#" class="fs-icon"><i class="fab fa-whatsapp"></i></a>
      <a href="#" class="fs-icon"><i class="fab fa-youtube"></i></a>
    </div>
  </div>
</footer>

<script>
const observer=new IntersectionObserver(entries=>{entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('visible');observer.unobserve(e.target)}})},{threshold:0.1});
document.querySelectorAll('.fade-up').forEach(el=>observer.observe(el));
window.addEventListener('scroll',()=>{document.getElementById('navbar').style.height=window.scrollY>50?'60px':'72px'});
</script>

@yield('scripts')
</body>
</html>