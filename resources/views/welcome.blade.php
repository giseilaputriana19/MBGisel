<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>MBG SPPG – CV. Seguci Catering</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --navy:#05142B;
  --biru:#0A2E5C;
  --biru-mid:#1253A4;
  --biru-bright:#1E6FD9;
  --gold:#C9A84C;
  --gold-light:#E8C97A;
  --putih:#FFFFFF;
  --putih-soft:#F0F4FC;
  --teks:#0D1B2A;
  --abu:#6B7A99;
}
html{scroll-behavior:smooth}
body{font-family:'Inter',sans-serif;color:var(--teks);background:var(--putih);overflow-x:hidden}

/* SCROLLBAR */
::-webkit-scrollbar{width:6px}
::-webkit-scrollbar-track{background:var(--navy)}
::-webkit-scrollbar-thumb{background:var(--gold);border-radius:3px}

/* NAV */
nav{
  position:fixed;top:0;left:0;right:0;z-index:1000;
  padding:0 6%;height:72px;
  display:flex;align-items:center;justify-content:space-between;
  background:rgba(5,20,43,0.95);
  backdrop-filter:blur(20px);
  border-bottom:1px solid rgba(201,168,76,0.2);
  transition:all .3s;
}
.nav-brand{display:flex;align-items:center;gap:12px;text-decoration:none}
.nav-emblem{
  width:42px;height:42px;border-radius:50%;
  background:linear-gradient(135deg,var(--gold),var(--gold-light));
  display:flex;align-items:center;justify-content:center;
  font-family:'Playfair Display',serif;font-weight:900;
  color:var(--navy);font-size:13px;letter-spacing:-0.5px;
}
.nav-text{color:var(--putih);line-height:1.2}
.nav-text .top{font-size:13px;font-weight:700;letter-spacing:1px}
.nav-text .bot{font-size:10px;color:var(--gold);letter-spacing:0.5px;font-weight:500}
.nav-links{display:flex;gap:32px;list-style:none}
.nav-links a{color:rgba(255,255,255,0.7);text-decoration:none;font-size:13px;font-weight:500;letter-spacing:0.3px;transition:color .2s;position:relative}
.nav-links a::after{content:'';position:absolute;bottom:-4px;left:0;right:0;height:1px;background:var(--gold);transform:scaleX(0);transition:transform .2s}
.nav-links a:hover{color:var(--gold-light)}
.nav-links a:hover::after{transform:scaleX(1)}
.nav-cta{background:linear-gradient(135deg,var(--gold),var(--gold-light));color:var(--navy)!important;padding:8px 20px;border-radius:6px;font-weight:700!important;font-size:13px!important}
.nav-cta::after{display:none!important}

/* HERO */
#hero{
  min-height:100vh;
  background:var(--navy);
  display:flex;align-items:center;
  padding:120px 6% 80px;
  position:relative;overflow:hidden;
}
.hero-bg{
  position:absolute;inset:0;
  background:
    radial-gradient(ellipse 80% 60% at 70% 50%,rgba(18,83,164,0.4) 0%,transparent 60%),
    radial-gradient(ellipse 40% 40% at 20% 80%,rgba(201,168,76,0.08) 0%,transparent 50%),
    linear-gradient(180deg,var(--navy) 0%,#061830 100%);
}
.hero-lines{position:absolute;inset:0;overflow:hidden}
.hero-lines::before{
  content:'';position:absolute;
  top:-50%;right:-10%;
  width:600px;height:600px;
  border-radius:50%;
  border:1px solid rgba(201,168,76,0.08);
}
.hero-lines::after{
  content:'';position:absolute;
  top:-30%;right:-5%;
  width:400px;height:400px;
  border-radius:50%;
  border:1px solid rgba(201,168,76,0.12);
}
.hero-content{position:relative;z-index:1;max-width:680px}
.hero-kicker{
  display:inline-flex;align-items:center;gap:8px;
  background:rgba(201,168,76,0.1);
  border:1px solid rgba(201,168,76,0.3);
  color:var(--gold-light);
  padding:8px 18px;border-radius:100px;
  font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;
  margin-bottom:28px;
}
.hero-kicker i{font-size:10px}
.hero-h1{
  font-family:'Playfair Display',serif;
  font-size:clamp(40px,5.5vw,72px);
  color:var(--putih);
  line-height:1.1;
  margin-bottom:24px;
  font-weight:900;
}
.hero-h1 em{
  font-style:normal;
  background:linear-gradient(135deg,var(--gold),var(--gold-light));
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
  background-clip:text;
}
.hero-sub{
  font-size:18px;color:rgba(255,255,255,0.5);
  font-weight:300;margin-bottom:8px;letter-spacing:0.5px;
}
.hero-desc{
  font-size:15px;color:rgba(255,255,255,0.55);
  line-height:1.8;margin-bottom:44px;max-width:520px;
}
.hero-stats{
  display:flex;gap:0;margin-bottom:44px;
  border:1px solid rgba(255,255,255,0.08);
  border-radius:16px;overflow:hidden;
  backdrop-filter:blur(10px);
  background:rgba(255,255,255,0.03);
  width:fit-content;
}
.stat-item{
  padding:20px 32px;text-align:center;
  position:relative;
}
.stat-item:not(:last-child)::after{
  content:'';position:absolute;right:0;top:20%;bottom:20%;
  width:1px;background:rgba(255,255,255,0.08);
}
.stat-num{
  font-family:'Playfair Display',serif;
  font-size:32px;font-weight:900;
  background:linear-gradient(135deg,var(--gold),var(--gold-light));
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
  line-height:1;margin-bottom:4px;
}
.stat-lbl{font-size:11px;color:rgba(255,255,255,0.45);font-weight:500;letter-spacing:0.5px}
.hero-actions{display:flex;gap:14px;flex-wrap:wrap}
.btn-gold{
  background:linear-gradient(135deg,var(--gold),var(--gold-light));
  color:var(--navy);padding:15px 32px;border-radius:8px;
  font-weight:700;font-size:14px;text-decoration:none;
  letter-spacing:0.3px;transition:all .2s;
  box-shadow:0 8px 32px rgba(201,168,76,0.3);
}
.btn-gold:hover{transform:translateY(-2px);box-shadow:0 12px 40px rgba(201,168,76,0.4)}
.btn-ghost{
  border:1px solid rgba(255,255,255,0.2);color:var(--putih);
  padding:14px 32px;border-radius:8px;
  font-weight:500;font-size:14px;text-decoration:none;
  transition:all .2s;backdrop-filter:blur(10px);
}
.btn-ghost:hover{border-color:rgba(255,255,255,0.5);background:rgba(255,255,255,0.05)}
.hero-badge-float{
  position:absolute;right:6%;top:50%;transform:translateY(-50%);
  display:flex;flex-direction:column;gap:16px;z-index:1;
}
.float-card{
  background:rgba(255,255,255,0.05);
  border:1px solid rgba(201,168,76,0.2);
  backdrop-filter:blur(20px);
  border-radius:16px;padding:20px 24px;
  color:var(--putih);min-width:180px;
}
.float-card .fc-icon{font-size:24px;margin-bottom:10px}
.float-card .fc-val{font-size:26px;font-weight:800;color:var(--gold-light);font-family:'Playfair Display',serif}
.float-card .fc-lbl{font-size:11px;color:rgba(255,255,255,0.5);margin-top:2px}

/* DIVIDER */
.divider-gold{
  height:1px;
  background:linear-gradient(90deg,transparent,var(--gold),transparent);
  margin:0;
}

/* SECTION BASE */
.sec{padding:100px 6%}
.sec-tag{
  font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;
  color:var(--gold);margin-bottom:12px;display:flex;align-items:center;gap:8px;
}
.sec-tag::before{content:'';width:24px;height:1px;background:var(--gold)}
.sec-h2{
  font-family:'Playfair Display',serif;
  font-size:clamp(28px,3.5vw,44px);
  color:var(--navy);font-weight:900;margin-bottom:16px;line-height:1.2;
}
.sec-desc{font-size:15px;color:var(--abu);line-height:1.8;max-width:560px}
@extends('layouts.app')

@section('styles')
<style>
#hero{
  min-height:100vh;
  background:var(--navy);
  display:flex;
  align-items:center;
  padding:200px 12% 100px 12%;
  position:relative;
  overflow:hidden;
}
.hero-bg{
  position:absolute;inset:0;
  background:radial-gradient(ellipse 80% 60% at 70% 50%,rgba(18,83,164,0.4) 0%,transparent 60%),
    radial-gradient(ellipse 40% 40% at 20% 80%,rgba(201,168,76,0.08) 0%,transparent 50%),
    linear-gradient(180deg,var(--navy) 0%,#061830 100%);
}
.hero-lines{position:absolute;inset:0;overflow:hidden}
.hero-lines::before{content:'';position:absolute;top:-50%;right:-10%;width:600px;height:600px;border-radius:50%;border:1px solid rgba(201,168,76,0.08)}
.hero-lines::after{content:'';position:absolute;top:-30%;right:-5%;width:400px;height:400px;border-radius:50%;border:1px solid rgba(201,168,76,0.12)}
<div class="nav-l.hero-batik{
  position:absolute;inset:0;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Ccircle cx='25' cy='25' r='20' fill='none' stroke='rgba(255,255,255,0.06)' stroke-width='1.5'/%3E%3Ccircle cx='25' cy='25' r='12' fill='none' stroke='rgba(255,255,255,0.05)' stroke-width='1'/%3E%3Ccircle cx='75' cy='25' r='20' fill='none' stroke='rgba(255,255,255,0.06)' stroke-width='1.5'/%3E%3Ccircle cx='75' cy='75' r='20' fill='none' stroke='rgba(255,255,255,0.06)' stroke-width='1.5'/%3E%3Ccircle cx='25' cy='75' r='20' fill='none' stroke='rgba(255,255,255,0.06)' stroke-width='1.5'/%3E%3Ccircle cx='50' cy='50' r='20' fill='none' stroke='rgba(201,168,76,0.06)' stroke-width='1.5'/%3E%3Ccircle cx='50' cy='50' r='10' fill='none' stroke='rgba(201,168,76,0.04)' stroke-width='1'/%3E%3C/svg%3E");
  background-size:100px 100px;
  background-repeat:repeat;
  pointer-events:none;
  z-index:0;
}
 viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgba(255,255,255,0.07)' stroke-width='1.5'%3E%3Cpath d='M0 100 Q25 60 50 100 Q75 140 100 100 Q125 60 150 100 Q175 140 200 100'/%3E%3Cpath d='M0 80 Q25 40 50 80 Q75 120 100 80 Q125 40 150 80 Q175 120 200 80'/%3E%3Cpath d='M0 120 Q25 80 50 120 Q75 160 100 120 Q125 80 150 120 Q175 160 200 120'/%3E%3Cpath d='M0 60 Q25 20 50 60 Q75 100 100 60 Q125 20 150 60 Q175 100 200 60'/%3E%3Cpath d='M0 140 Q25 100 50 140 Q75 180 100 140 Q125 100 150 140 Q175 180 200 140'/%3E%3Cpath d='M0 40 Q25 0 50 40 Q75 80 100 40 Q125 0 150 40 Q175 80 200 40'/%3E%3Cpath d='M0 160 Q25 120 50 160 Q75 200 100 160 Q125 120 150 160 Q175 200 200 160'/%3E%3C/g%3E%3Cg fill='none' stroke='rgba(201,168,76,0.05)' stroke-width='1'%3E%3Ccircle cx='50' cy='50' r='30'/%3E%3Ccircle cx='50' cy='50' r='20'/%3E%3Ccircle cx='50' cy='50' r='10'/%3E%3Ccircle cx='150' cy='150' r='30'/%3E%3Ccircle cx='150' cy='150' r='20'/%3E%3Ccircle cx='150' cy='150' r='10'/%3E%3Ccircle cx='150' cy='50' r='30'/%3E%3Ccircle cx='150' cy='50' r='20'/%3E%3Ccircle cx='50' cy='150' r='30'/%3E%3Ccircle cx='50' cy='150' r='20'/%3E%3C/g%3E%3C/svg%3E");
  background-size:200px 200px;
  background-repeat:repeat;
  opacity:1;
  pointer-events:none;
  z-index:0;
}ogo-fallback">MBG</div>
.hero-content{position:relative;z-index:1;max-width:680px}
.hero-kicker{
  display:inline-flex;align-items:center;gap:8px;
  background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.3);
  color:var(--gold-light);padding:8px 18px;border-radius:100px;
  font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;
  margin-bottom:32px;
}
.hero-h1{
  font-family:'Playfair Display',serif;
  font-size:clamp(40px,5.5vw,72px);
  color:var(--putih);line-height:1.15;
  margin-bottom:24px;font-weight:900;font-style:normal;
}
.hero-h1 .gold-text{
  font-style:normal;
  background:linear-gradient(135deg,var(--gold),var(--gold-light));
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
}
.hero-tagline{
  font-family:'Playfair Display',serif;font-style:italic;
  font-size:17px;color:rgba(255,255,255,0.6);
  border-left:3px solid var(--gold);padding-left:14px;
  margin-bottom:20px;
}
.hero-desc{font-size:15px;color:rgba(255,255,255,0.55);line-height:1.8;margin-bottom:48px;max-width:520px}
.hero-stats{
  display:flex;gap:0;margin-bottom:48px;
  border:1px solid rgba(255,255,255,0.08);border-radius:16px;overflow:hidden;
  backdrop-filter:blur(10px);background:rgba(255,255,255,0.03);width:fit-content;
}
.stat-item{padding:20px 28px;text-align:center;position:relative}
.stat-item:not(:last-child)::after{content:'';position:absolute;right:0;top:20%;bottom:20%;width:1px;background:rgba(255,255,255,0.08)}
.stat-num{
  font-family:'Playfair Display',serif;font-size:30px;font-weight:900;
  background:linear-gradient(135deg,var(--gold),var(--gold-light));
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
  line-height:1;margin-bottom:4px;
}
.stat-lbl{font-size:11px;color:rgba(255,255,255,0.45);font-weight:500;letter-spacing:0.5px}
.hero-actions{display:flex;gap:14px;flex-wrap:wrap}
.btn-gold{
  background:linear-gradient(135deg,var(--gold),var(--gold-light));
  color:var(--navy);padding:15px 32px;border-radius:8px;
  font-weight:700;font-size:14px;text-decoration:none;
  box-shadow:0 8px 32px rgba(201,168,76,0.3);transition:all .2s;
}
.btn-gold:hover{transform:translateY(-2px);box-shadow:0 12px 40px rgba(201,168,76,0.4)}
.btn-ghost{
  border:1px solid rgba(255,255,255,0.2);color:var(--putih);
  padding:14px 32px;border-radius:8px;font-weight:500;font-size:14px;
  text-decoration:none;transition:all .2s;
}
.btn-ghost:hover{border-color:rgba(255,255,255,0.5);background:rgba(255,255,255,0.05)}
.hero-badge-float{
  position:absolute;right:6%;top:50%;transform:translateY(-50%);
  display:flex;flex-direction:column;gap:16px;z-index:1;
}
.float-card{
  background:rgba(255,255,255,0.05);border:1px solid rgba(201,168,76,0.2);
  backdrop-filter:blur(20px);border-radius:16px;padding:20px 24px;
  color:var(--putih);min-width:180px;
}
.float-card .fc-icon{font-size:24px;margin-bottom:10px}
.float-card .fc-val{font-family:'Playfair Display',serif;font-size:24px;font-weight:900;color:var(--gold-light)}
.float-card .fc-lbl{font-size:11px;color:rgba(255,255,255,0.5);margin-top:2px}
.fc-stars{color:var(--gold);font-size:13px;margin-top:6px;letter-spacing:3px}

/* UNTUK SIAPA */
#untuk{background:var(--putih-soft);position:relative;overflow:hidden}
#untuk::before{
  content:'';position:absolute;
  left:-120px;top:50%;transform:translateY(-50%);
  width:350px;height:350px;border-radius:50%;
  border:40px solid rgba(10,46,92,0.06);
}
#untuk::after{
  content:'';position:absolute;
  right:-120px;top:50%;transform:translateY(-50%);
  width:350px;height:350px;border-radius:50%;
  border:40px solid rgba(10,46,92,0.06);
}
.untuk-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:48px}
.untuk-card{background:var(--putih);border-radius:20px;padding:32px;border:1px solid #E8EDF5;transition:all .3s;text-align:center}
.untuk-card:hover{
  transform:translateY(-6px);
  box-shadow:0 16px 48px rgba(10,46,92,0.15);
  border-color:transparent;
  background:linear-gradient(135deg,var(--navy),var(--biru-mid));
}
.untuk-card:hover .untuk-title{color:var(--gold-light)}
.untuk-card:hover .untuk-desc{color:rgba(255,255,255,0.7)}
.untuk-icon{font-size:48px;margin-bottom:16px;display:block}
.untuk-title{font-family:'Inter',sans-serif;font-size:18px;color:var(--navy);margin-bottom:8px;font-weight:800;letter-spacing:0.5px;text-transform:uppercase}
.untuk-desc{font-size:13px;color:var(--abu);line-height:1.7;margin-bottom:16px}
.untuk-badge{display:inline-block;background:linear-gradient(135deg,var(--navy),var(--biru-mid));color:var(--putih);padding:6px 16px;border-radius:100px;font-size:11px;font-weight:700}

/* TESTIMONI */
#testimoni{background:var(--navy);position:relative;overflow:hidden}
#testimoni::before{content:'';position:absolute;top:-100px;right:-100px;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(201,168,76,0.05),transparent 70%)}
#testimoni .sec-h2{color:var(--putih)}
#testimoni .sec-tag{color:var(--gold)}
#testimoni .sec-desc{color:rgba(255,255,255,0.5)}
.testi-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:48px;position:relative;z-index:1}
.testi-card{background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:28px;transition:all .3s}
.testi-card:hover{transform:translateY(-4px);border-color:rgba(201,168,76,0.3);background:rgba(255,255,255,0.07)}
.testi-quote{font-size:56px;color:var(--gold);opacity:0.25;font-family:'Playfair Display',serif;line-height:1;margin-bottom:4px}
.testi-text{font-size:14px;color:rgba(255,255,255,0.7);line-height:1.8;font-style:italic;margin-bottom:18px}
.testi-stars{color:var(--gold);font-size:13px;margin-bottom:16px;letter-spacing:3px}
.testi-footer{display:flex;align-items:center;gap:12px}
.testi-avatar{width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-light));display:flex;align-items:center;justify-content:center;color:var(--navy);font-size:18px;flex-shrink:0}
.testi-name{font-size:14px;font-weight:700;color:var(--putih)}
.testi-role{font-size:12px;color:rgba(255,255,255,0.4)}

/* CTA */
#cta-banner{background:linear-gradient(135deg,var(--biru),var(--biru-mid));padding:80px 12%;text-align:center;position:relative;overflow:hidden}
#cta-banner::before{content:'';position:absolute;top:-100px;left:-100px;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,0.04)}
.cta-h2{font-family:'Playfair Display',serif;font-size:clamp(28px,3vw,42px);color:var(--putih);font-weight:900;margin-bottom:16px;position:relative;z-index:1}
.cta-desc{font-size:15px;color:rgba(255,255,255,0.7);margin-bottom:32px;position:relative;z-index:1}
.cta-btns{display:flex;gap:14px;justify-content:center;flex-wrap:wrap;position:relative;z-index:1}

@media(max-width:900px){
  #hero{padding:140px 8% 80px 8%}
  .hero-badge-float{display:none}
  .untuk-grid,.testi-grid{grid-template-columns:1fr 1fr}
}
</style>
@endsection

@section('content')
<section id="hero">
  <div class="hero-bg"></div>
  <div class="hero-lines"></div>
  <div class="hero-batik"></div>
  <div class="hero-content">
    <div class="hero-kicker"><i class="fas fa-utensils"></i> Program Makan Bergizi Gratis · 2026</div>
    <h1 class="hero-h1">Gizi Terjamin,<br>Generasi <span class="gold-text">Sehat & Cerdas</span></h1>
    <p class="hero-tagline">CV. Seguci Catering — SPPG Baturaja Timur, OKU</p>
    <p class="hero-desc">Mitra resmi program Makan Bergizi Gratis pemerintah, menghadirkan makanan bergizi, higienis, dan lezat untuk mewujudkan generasi Indonesia yang sehat, kuat, dan berprestasi.</p>
    <div class="hero-stats">
      <div class="stat-item"><div class="stat-num"><span class="count-num" data-target="3000">0</span>+</div><div class="stat-lbl">Porsi Per Hari</div></div>
      <div class="stat-item"><div class="stat-num"><span class="count-num" data-target="6">0</span></div><div class="stat-lbl">Sekolah Mitra</div></div>
      <div class="stat-item"><div class="stat-num">100%</div><div class="stat-lbl">Bahan Segar</div></div>
      <div class="stat-item"><div class="stat-num"><span class="count-num" data-target="2">0</span></div><div class="stat-lbl">Tahun Pengalaman</div></div>
    </div>
    <div class="hero-actions">
      <a href="/menu" class="btn-gold"><i class="fas fa-bowl-food"></i> &nbsp;Lihat Menu Hari Ini</a>
      <a href="/tentang" class="btn-ghost">Tentang Kami &nbsp;<i class="fas fa-arrow-right"></i></a>
    </div>
  </div>
  <div class="hero-badge-float">
    <div class="float-card"><div class="fc-icon">🏅</div><div class="fc-val">Halal</div><div class="fc-lbl">Bersertifikat MUI</div></div>
    <div class="float-card"><div class="fc-icon">⭐</div><div class="fc-val">A+</div><div class="fc-lbl">Standar Higienitas</div></div>
    <div class="float-card"><div class="fc-icon">🕰️</div><div class="fc-val">On Time</div><div class="fc-lbl">Distribusi Tepat Waktu</div></div>
  </div>
</section>

<div class="divider-gold"></div>

<section id="untuk" class="sec">
  <div class="sec-tag">Program MBG</div>
  <h2 class="sec-h2">MBG Diperuntukkan<br>untuk Siapa?</h2>
  <p class="sec-desc">Program Makan Bergizi Gratis (MBG) merupakan program strategis pemerintah Republik Indonesia yang bertujuan memenuhi kebutuhan gizi masyarakat secara merata, adil, dan berkelanjutan di seluruh wilayah Indonesia.</p>
  <div class="untuk-grid fade-up">
    <div class="untuk-card"><span class="untuk-icon">👦</span><div class="untuk-title">Siswa SD</div><div class="untuk-desc">Anak usia 6–12 tahun yang membutuhkan gizi optimal untuk tumbuh kembang dan konsentrasi belajar.</div><span class="untuk-badge">Kelas 1 – 6 SD</span></div>
    <div class="untuk-card"><span class="untuk-icon">👧</span><div class="untuk-title">Siswa SMP</div><div class="untuk-desc">Remaja usia 12–15 tahun dalam masa pertumbuhan pesat yang membutuhkan protein, zat besi, dan kalsium.</div><span class="untuk-badge">Kelas 7 – 9 SMP</span></div>
    <div class="untuk-card"><span class="untuk-icon">🏫</span><div class="untuk-title">Seluruh Peserta Didik</div><div class="untuk-desc">Tidak memandang latar belakang ekonomi. Setiap siswa berhak mendapat makanan bergizi gratis.</div><span class="untuk-badge">Tanpa Syarat Ekonomi</span></div>
    <div class="untuk-card"><span class="untuk-icon">🤱</span><div class="untuk-title">Ibu Hamil & Menyusui</div><div class="untuk-desc">Mendukung kesehatan ibu dan bayi melalui pemenuhan gizi yang mencukupi selama kehamilan dan menyusui.</div><span class="untuk-badge">Prioritas Gizi Ibu</span></div>
    <div class="untuk-card"><span class="untuk-icon">👶</span><div class="untuk-title">Balita & PAUD</div><div class="untuk-desc">Anak di bawah lima tahun yang berada pada periode emas tumbuh kembang otak dan fisik.</div><span class="untuk-badge">Usia 0 – 5 Tahun</span></div>
    <div class="untuk-card"><span class="untuk-icon">🎓</span><div class="untuk-title">Siswa Rentan Gizi</div><div class="untuk-desc">Siswa yang terindikasi stunting, anemia, atau kurang gizi mendapat perhatian khusus dengan menu tambahan.</div><span class="untuk-badge">Prioritas Khusus</span></div>
  </div>
</section>

<div class="divider-gold"></div>

<section id="testimoni" class="sec">
  <div class="sec-tag">Kata Mereka</div>
  <h2 class="sec-h2">Testimoni dari<br>Adik-Adik Kita 💛</h2>
  <p class="sec-desc">Senyum mereka adalah alasan terbesar kami terus berkomitmen menghadirkan yang terbaik setiap hari.</p>
  <div class="testi-grid fade-up">
    <div class="testi-card"><div class="testi-quote">"</div><div class="testi-text">Makanannya enak banget! Ayam balado hari Senin itu favoritku. Aku jadi semangat masuk sekolah!</div><div class="testi-stars">★★★★★</div><div class="testi-footer"><div class="testi-avatar">👦</div><div><div class="testi-name">Rizky Pratama</div><div class="testi-role">Kelas 5 · SDN 1 Baturaja</div></div></div></div>
    <div class="testi-card"><div class="testi-quote">"</div><div class="testi-text">Setiap hari menunya beda-beda, jadi nggak bosen. Nasi rendang lelenya rasanya kayak masakan rumah!</div><div class="testi-stars">★★★★★</div><div class="testi-footer"><div class="testi-avatar">👧</div><div><div class="testi-name">Siti Aisyah</div><div class="testi-role">Kelas 4 · SDN 3 Baturaja</div></div></div></div>
    <div class="testi-card"><div class="testi-quote">"</div><div class="testi-text">Sejak makan ini nilai ulanganku naik terus! Kata Bu Guru makanan ini bikin kita lebih pintar hehe!</div><div class="testi-stars">★★★★★</div><div class="testi-footer"><div class="testi-avatar">🧒</div><div><div class="testi-name">Dafa Ardiansyah</div><div class="testi-role">Kelas 6 · SDN 2 Baturaja</div></div></div></div>
    <div class="testi-card"><div class="testi-quote">"</div><div class="testi-text">Aku suka banget sayur sopnya! Biasanya susah makan sayur, tapi ini enaaaak banget!</div><div class="testi-stars">★★★★★</div><div class="testi-footer"><div class="testi-avatar">👧</div><div><div class="testi-name">Putri Ramadhani</div><div class="testi-role">Kelas 3 · SDN 4 Baturaja</div></div></div></div>
    <div class="testi-card"><div class="testi-quote">"</div><div class="testi-text">Makanannya selalu hangat dan enak! Teman-temanku bilang ini makanan paling enak di sekolah!</div><div class="testi-stars">★★★★★</div><div class="testi-footer"><div class="testi-avatar">👦</div><div><div class="testi-name">Bagas Saputra</div><div class="testi-role">Kelas 5 · SDN 5 Baturaja</div></div></div></div>
    <div class="testi-card"><div class="testi-quote">"</div><div class="testi-text">Anak saya jadi lebih sehat dan berat badannya naik. Konsentrasinya di kelas juga meningkat pesat!</div><div class="testi-stars">★★★★★</div><div class="testi-footer"><div class="testi-avatar">👩</div><div><div class="testi-name">Ibu Hartini</div><div class="testi-role">Orang Tua Siswa · SDN 6 Baturaja</div></div></div></div>
  </div>
</section>

<div class="divider-gold"></div>

<section id="cta-banner">
  <h2 class="cta-h2">Siap Bergabung dalam<br>Program MBG Bersama Kami?</h2>
  <p class="cta-desc">Daftarkan sekolah Anda atau hubungi kami untuk informasi lebih lanjut.</p>
  <div class="cta-btns">
    <a href="/sekolah" class="btn-gold"><i class="fas fa-school"></i> &nbsp;Lihat Sekolah Mitra</a>
    <a href="/kontak" class="btn-ghost">Hubungi Kami &nbsp;<i class="fas fa-arrow-right"></i></a>
  </div>
</section>
@endsection

@section('scripts')
<script>
function animateCount(el){
  const target=+el.dataset.target,duration=2000,step=target/duration*16;
  let current=0;
  const timer=setInterval(()=>{current+=step;if(current>=target){current=target;clearInterval(timer)}el.textContent=Math.floor(current).toLocaleString('id-ID')},16);
}
const countObs=new IntersectionObserver(entries=>{
  entries.forEach(e=>{if(e.isIntersecting){document.querySelectorAll('.count-num').forEach(el=>animateCount(el));countObs.disconnect()}});
},{threshold:0.3});
const heroEl=document.querySelector('#hero');
if(heroEl) countObs.observe(heroEl);
</script>
@endsection