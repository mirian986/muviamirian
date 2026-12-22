<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="icon" type="image/png" href="assets/img/favicon.ico">
<style>body{margin:0}img{max-width:100%}</style>
<title>Mototaxi en Ayaviri | MUVIA</title>
<meta name="description" content="Solicita un servicio de mototaxi (torito) en Ayaviri, Puno, con MUVIA. Elige tu destino, solicita tu viaje y paga al llegar.">
<meta name="robots" content="index, follow">
<link rel="canonical" href="https://muvia.vcsistemas.com/">
<meta property="og:title" content="Mototaxi en Ayaviri | MUVIA">
<meta property="og:description" content="Solicita un servicio de mototaxi (torito) en Ayaviri, Puno, con MUVIA.">
<meta property="og:type" content="website">
<meta property="og:locale" content="es_PE">
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"Organization","name":"MUVIA","url":"https://muvia.vcsistemas.com/","description":"Plataforma de movilidad local: mototaxis (toritos) bajo demanda en Ayaviri, Puno","areaServed":{"@type":"Place","name":"Ayaviri, Puno"}}
</script>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@125,500..800&family=Manrope:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap">
<style>
/* Layout: hero con escena de fondo y letras, pasos en ruta, franja para conductores */
:root{--bg:#fffdf8;--ink:#05104f;--blue:#0036a8;--yellow:#ffd900;--orange:#ff8a00;--red:#ff2a05;--mute:#4d5478;
--display:'Manrope',system-ui,sans-serif;--body:'Manrope',system-ui,sans-serif;color-scheme:light}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{background:var(--bg);color:var(--ink);font:400 17px/1.65 var(--body);transition:background-color .55s ease,color .55s ease}
.wrap{width:100%;max-width:1120px;margin:0 auto;padding-left:max(20px,env(safe-area-inset-left,0px));padding-right:max(20px,env(safe-area-inset-right,0px))}
a:focus-visible,button:focus-visible{outline:3px solid var(--blue);outline-offset:3px}

.hero{position:relative;overflow:hidden;min-height:100svh;display:flex;flex-direction:column;background:#fff;font-family:'Poppins',system-ui,sans-serif}
/* Header blanco de 80px: logo original a la izquierda; redes y «Conocer más» a la derecha */
.topbar{position:relative;z-index:6;flex:0 0 80px;height:80px;background:#fff;display:flex;align-items:center;justify-content:space-between;gap:24px;padding-inline:clamp(20px,4vw,56px);box-shadow:0 10px 30px rgba(7,28,82,.08)}
.brand{display:flex;align-items:center;text-decoration:none}
.brand-logo{height:44px;width:auto;display:block}
.topbar-actions{display:flex;align-items:center;gap:14px}
.social{display:grid;place-items:center;width:42px;height:42px;border-radius:50%;background:#071C52;color:#fff;text-decoration:none;transition:background .25s,transform .25s}
.social svg{width:17px;height:17px;display:block;fill:currentColor}
.social:hover{background:#0055D9;transform:translateY(-2px)}
.btn-conocer{background:#071C52;color:#fff;text-decoration:none;font:600 15px/1 'Poppins',sans-serif;padding:14px 28px;border-radius:999px;box-shadow:0 10px 22px rgba(7,28,82,.18);transition:background .25s,transform .25s}
.btn-conocer:hover{background:#0055D9;transform:translateY(-1px)}
/* Botón sol/luna: muestra el sol en modo claro y la luna en modo oscuro */
.hero,.topbar{transition:background-color .55s ease,color .55s ease}
.hero-photo img{transition:filter .55s ease}
.tema-toggle{width:42px;height:42px;border-radius:50%;border:1px solid #dbe7ff;background:#fff;color:#071C52;display:grid;place-items:center;cursor:pointer;padding:0;transition:background .25s,color .25s,border-color .25s,transform .25s}
.tema-toggle svg{width:20px;height:20px;display:block;grid-area:1/1}
.tema-icon-sol{color:#FF7900}
.tema-icon-luna{display:none;color:#FFC400}
.tema-toggle:hover{background:#FFC400;border-color:#FFC400;transform:translateY(-1px)}
html[data-theme="dark"] .tema-icon-sol{display:none}
html[data-theme="dark"] .tema-icon-luna{display:block}
/* Hero en dos columnas (45% / 55%): foto de la plaza a la derecha, difuminada hacia la izquierda */
.hero-main{position:relative;flex:1;display:grid;grid-template-columns:45% 55%;width:100%}
.hero-photo{position:absolute;z-index:1;top:0;right:0;bottom:0;left:0;overflow:hidden}
.hero-photo img{width:100%;height:100%;object-fit:cover;object-position:50% 20%;display:block}
.hero-photo::before{content:"";position:absolute;inset:0;z-index:1;background:linear-gradient(90deg,#ffffff 0%,rgba(255,255,255,.97) 28%,rgba(255,255,255,.5) 47%,rgba(255,255,255,0) 66%)}
.hero-photo::after{content:"";position:absolute;inset:0;z-index:1;background:linear-gradient(180deg,rgba(255,255,255,.35) 0%,rgba(255,255,255,0) 22%,rgba(255,255,255,0) 60%,rgba(255,255,255,.8) 100%)}
.hero-copy{position:relative;z-index:3;grid-column:1;align-self:center;padding:clamp(24px,4vw,48px) 8px 128px clamp(24px,4.5vw,72px)}
.hero-chip{display:inline-flex;align-items:center;gap:8px;background:#fff;color:#071C52;border:1px solid #dbe7ff;border-radius:999px;padding:10px 18px;font:600 14px/1 'Poppins',sans-serif;box-shadow:0 8px 20px rgba(7,28,82,.10)}
.hero-chip svg{width:16px;height:16px;display:block;fill:#FF7900}
.hero h1{font:800 clamp(44px,4.8vw,72px)/1.06 'Poppins',sans-serif;color:#071C52;letter-spacing:-.02em;margin:26px 0 34px}
.hero h1 .hl{color:#FF7900}
.hero-btn{display:inline-flex;align-items:center;gap:10px;background:#0055D9;color:#fff;text-decoration:none;font:600 17px/1 'Poppins',sans-serif;padding:17px 34px;border-radius:999px;box-shadow:0 16px 32px rgba(0,85,217,.28);transition:background .25s,transform .25s,box-shadow .25s}
.hero-btn .arrow{transition:transform .25s}
.hero-btn:hover{background:#071C52;transform:translateY(-2px);box-shadow:0 20px 38px rgba(7,28,82,.32)}
.hero-btn:hover .arrow{transform:translateX(4px)}
/* Mototaxi protagonista: volteado para mirar a la izquierda, con sombra y líneas de velocidad detrás */
.hero-vehicle{position:relative;z-index:3;grid-column:2;align-self:end;justify-self:center;width:min(660px,52vw);margin:0 24px 30px 0}
.torito{position:relative;z-index:1;display:block;width:100%;height:auto;transform:scaleX(-1);filter:drop-shadow(0 22px 22px rgba(7,28,82,.16))}
.torito-shadow{position:absolute;z-index:0;left:5%;right:3%;bottom:-16px;height:28px;border-radius:50%;background:radial-gradient(ellipse at center,rgba(7,28,82,.38) 0%,rgba(7,28,82,0) 70%);filter:blur(2px)}
.speedlines{position:absolute;z-index:0;top:36%;right:-4%;width:32%;display:flex;flex-direction:column;gap:12px}
.speedlines i{display:block;height:6px;border-radius:999px;margin-left:auto}
.speedlines .s1{width:100%;background:#FF7900;opacity:.85}
.speedlines .s2{width:68%;background:#FFC400;opacity:.8}
.speedlines .s3{width:84%;background:#0055D9;opacity:.5}
/* Carretera curva inferior con ondas azul/amarillo/naranja y línea discontinua amarilla */
.hero-road{position:absolute;z-index:2;left:0;bottom:0;width:100%;height:clamp(96px,15vh,148px);display:block;pointer-events:none}
@media(prefers-reduced-motion:reduce){.social,.btn-conocer,.hero-btn,.hero-btn .arrow{transition:none}}
@media(max-width:900px){
 .hero-main{grid-template-columns:1fr}
 .hero-photo{width:100%;height:54%;top:auto}
 .hero-photo img{object-position:center 28%}
 .hero-photo::before{background:linear-gradient(180deg,#ffffff 0%,rgba(255,255,255,.55) 38%,rgba(255,255,255,0) 72%)}
 .hero-copy{grid-column:1;min-width:0;padding:42px 24px 6px}
 .hero h1{font-size:clamp(36px,9.5vw,58px)}
 .hero-vehicle{grid-column:1;width:min(520px,92vw);margin:14px auto 52px}
 .brand-logo{height:36px}
 .social,.tema-toggle{width:38px;height:38px}
 .btn-conocer{padding:12px 18px;font-size:14px}
}
@media(max-width:560px){
 .topbar{gap:10px;padding-inline:12px}
 .brand-logo{height:26px}
 .topbar-actions{gap:6px}
 .social,.tema-toggle{width:32px;height:32px}
 .tema-toggle svg{width:16px;height:16px}
 .btn-conocer{padding:10px 12px;font-size:12px}
 .hero-copy{padding:36px 20px 6px}
}
/* Modo oscuro del hero: azul marino, foto de la plaza atenuada y degradados en oscuro */
html[data-theme="dark"] .hero{background:#081233}
html[data-theme="dark"] .topbar{background:#0a1437;box-shadow:0 10px 30px rgba(0,0,0,.35)}
html[data-theme="dark"] .brand{background:#fff;border-radius:999px;padding:7px 16px;box-shadow:0 8px 20px rgba(0,0,0,.35)}
html[data-theme="dark"] .tema-toggle{background:#16245e;border-color:#16245e;color:#FFC400}
html[data-theme="dark"] .tema-toggle:hover{background:#FFC400;border-color:#FFC400;color:#071C52}
html[data-theme="dark"] .social{background:#1b2f6e}
html[data-theme="dark"] .social:hover{background:#0055D9}
html[data-theme="dark"] .btn-conocer{background:#FFC400;color:#071C52;box-shadow:0 10px 22px rgba(0,0,0,.35)}
html[data-theme="dark"] .btn-conocer:hover{background:#FF7900;color:#fff}
html[data-theme="dark"] .hero-photo img{filter:brightness(.58) saturate(.92)}
html[data-theme="dark"] .hero-photo::before{background:linear-gradient(90deg,#081233 0%,rgba(8,18,51,.97) 28%,rgba(8,18,51,.55) 47%,rgba(8,18,51,0) 66%)}
html[data-theme="dark"] .hero-photo::after{background:linear-gradient(180deg,rgba(8,18,51,.45) 0%,rgba(8,18,51,0) 22%,rgba(8,18,51,0) 60%,rgba(8,18,51,.85) 100%)}
html[data-theme="dark"] .hero-chip{background:#132056;color:#fff;border-color:#24377a;box-shadow:0 8px 20px rgba(0,0,0,.35)}
html[data-theme="dark"] .hero h1{color:#fff}
html[data-theme="dark"] .hero-btn:hover{background:#FFC400;color:#071C52}
@media(max-width:900px){html[data-theme="dark"] .hero-photo::before{background:linear-gradient(180deg,#081233 0%,rgba(8,18,51,.55) 38%,rgba(8,18,51,0) 72%)}}
.word{display:inline-block;white-space:nowrap}.ch{display:inline-block}
.btn{font:600 16px/1 var(--body);text-decoration:none;border-radius:999px;padding:15px 30px;color:var(--ink);border:0;background:#fff;box-shadow:0 2px 10px rgba(5,16,79,.10);transition:box-shadow .2s,background .2s}
.btn.main{background:var(--blue);color:#fff;box-shadow:0 2px 12px rgba(0,54,168,.28)}
.btn:hover{box-shadow:0 5px 18px rgba(5,16,79,.16)}
.btn.main:hover{background:#00246e;box-shadow:0 5px 18px rgba(0,36,110,.34)}

section{padding-block:96px}
h2{font:800 clamp(28px,4.6vw,48px)/1.15 var(--display);letter-spacing:-.03em;margin:0 0 40px;text-wrap:balance}
.steps{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:clamp(20px,2.5vw,32px);list-style:none;padding:0;margin:28px 0 0;width:100%}
.steps li{position:relative;min-width:0;background:#fff;border:1px solid rgba(5,16,79,.09);border-radius:22px;box-shadow:0 14px 36px rgba(5,16,79,.10);padding:40px 26px 30px;text-align:center;transition:translate .35s ease,box-shadow .35s ease}
.steps li:hover{translate:0 -6px;box-shadow:0 22px 44px rgba(5,16,79,.16)}
.steps li:not(:last-child)::after{content:"";position:absolute;top:50%;right:calc(clamp(20px,2.5vw,32px)/-2);transform:translate(50%,-50%);rotate:45deg;width:12px;height:12px;border-top:3px solid var(--blue);border-right:3px solid var(--blue);z-index:2}
.paso-num{position:absolute;top:0;left:50%;transform:translate(-50%,-50%);scale:1;transition:scale .35s ease;width:56px;height:56px;border-radius:50%;background:var(--yellow);color:var(--ink);border:3px solid #fff;box-shadow:0 8px 18px rgba(5,16,79,.18);display:grid;place-items:center;font:800 24px/1 var(--display)}
.steps li:hover .paso-num{scale:1.08}
@media(max-width:900px){
 .steps{grid-template-columns:minmax(0,1fr);gap:54px 16px;max-width:560px;margin:28px auto 0}
 .steps li:not(:last-child)::after{top:auto;bottom:-27px;right:50%;transform:translate(50%,50%);rotate:135deg}
}
.paso-ilustracion{height:150px;display:grid;place-items:center;margin-bottom:4px}
.paso-ilustracion svg{height:96px;width:auto;display:block}
.paso-ilustracion img{height:122px;width:auto;max-width:100%;object-fit:contain;display:block}
.paso-detalle{width:38px;height:4px;border-radius:4px;background:var(--yellow);margin:0 auto 16px}
h3{font:600 20px var(--display);margin:20px 0 6px}
.steps h3{font:800 21px/1.25 var(--display);color:var(--ink);margin:0 0 8px}
p{margin:0}.steps p{color:#33406b;font-size:16px;line-height:1.7;max-width:36ch;margin:0 auto}
#como{padding:0;display:flex;flex-direction:column}
.wave-head{position:relative;background:var(--ink);color:#fff;text-align:center;padding-top:clamp(40px,6vw,64px);overflow:hidden}
.wave-head h2{color:#fff;margin-bottom:0}
.waves{display:block;width:100%;height:clamp(64px,8vw,96px);margin-top:clamp(26px,4vw,44px)}
.steps-area{flex:none;display:flex;flex-direction:column;justify-content:flex-start;width:100%;max-width:1180px;margin-inline:auto;padding-left:clamp(20px,3vw,36px);padding-right:clamp(20px,3vw,36px);padding-top:clamp(20px,3vw,36px);padding-bottom:clamp(44px,6vw,68px)}
.duo{background:var(--bg);color:var(--ink);position:relative;overflow:hidden;padding-block:clamp(48px,6vw,72px)}
.eyebrow{display:inline-flex;align-items:center;gap:10px;font:700 13px/1 var(--display);letter-spacing:.12em;text-transform:uppercase;color:var(--blue);margin:0 0 14px}
.eyebrow::before{content:"";width:28px;height:2px;border-radius:2px;background:currentColor}
.duo h2{margin-bottom:16px}
.duo-lead{max-width:720px;color:var(--mute);margin:0 0 24px;font-size:18px;line-height:1.7}
.duo-grid{display:grid;grid-template-columns:1fr 1fr;gap:28px;align-items:stretch}
.duo-card{border-radius:24px;padding:32px;display:flex;flex-direction:column}
.duo-card__head{display:flex;gap:16px;align-items:flex-start;margin-bottom:20px}
.duo-badge{flex:0 0 52px;width:52px;height:52px;border-radius:16px;display:grid;place-items:center;background:rgba(0,54,168,.1);color:var(--blue)}
.duo-badge svg{width:26px;height:26px;display:block}
.duo-badge--dark{background:rgba(255,217,0,.14);color:var(--yellow)}
.duo-card h3{font:800 26px/1.2 var(--display);margin:0 0 6px}
.duo-card__head p{margin:0;color:var(--mute);font-size:15px}
.duo-conductores .duo-card__head p{color:rgba(255,255,255,.78)}
.benefit-list{list-style:none;padding:0;margin:0;display:grid;gap:0;flex:1}
.benefit-item{display:flex;gap:14px;align-items:flex-start;padding:14px 0;border-top:1px solid rgba(5,16,79,.1)}
.benefit-item:last-child{padding-bottom:0}
.benefit-icon{flex:0 0 42px;width:42px;height:42px;border-radius:12px;display:grid;place-items:center;background:#eef4ff;color:var(--blue)}
.benefit-icon svg{width:20px;height:20px;display:block}
.benefit-item strong{display:block;font:700 15px/1.3 var(--display);color:var(--ink);margin-bottom:4px}
.benefit-item small{display:block;font:500 13px/1.6 var(--body);color:var(--mute)}
.duo-pasajeros{background:#fff;border:1px solid rgba(5,16,79,.08);box-shadow:0 14px 40px rgba(5,16,79,.10)}
.duo-pasajeros h3{color:var(--blue)}
.duo-conductores{background:var(--ink);color:#fff;box-shadow:0 18px 50px rgba(5,16,79,.18)}
.duo-conductores h3{color:var(--yellow)}
.duo-conductores .benefit-item{border-top-color:rgba(255,255,255,.14)}
.duo-conductores .benefit-icon{background:rgba(255,217,0,.12);color:var(--yellow)}
.duo-conductores .benefit-item strong{color:#fff}
.duo-conductores .benefit-item small{color:rgba(255,255,255,.74)}
.duo-visual{margin-top:28px;display:grid;grid-template-columns:1fr 1fr;gap:20px}
.duo-visual__card{position:relative;border-radius:20px;overflow:hidden;min-height:220px;border:1px solid rgba(5,16,79,.08);background:#f4f7fb;display:flex;align-items:flex-end}
.duo-visual__card img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block}
.duo-visual__card--contain img{object-fit:contain;padding:18px;background:linear-gradient(180deg,#fffaf0,#fff)}
.duo-visual__label{position:relative;z-index:1;margin:16px;padding:10px 14px;border-radius:12px;background:rgba(255,255,255,.92);backdrop-filter:blur(6px);font:700 13px/1.3 var(--display);color:var(--ink);box-shadow:0 8px 20px rgba(5,16,79,.1)}
.duo-visual__label span{display:block;font:500 12px/1.4 var(--body);color:var(--mute);margin-top:3px}
.descargas{display:flex;align-items:center;background:var(--bg);padding-block:clamp(48px,6vw,76px)}
.desc-grid{display:grid;grid-template-columns:auto minmax(0,1fr) auto;gap:clamp(24px,3vw,40px);align-items:center}
.desc-text h2{margin-bottom:14px}
.desc-text>p{color:var(--mute);margin:0 0 18px}
.version{display:inline-block;font:700 13px/1 var(--display);letter-spacing:.06em;color:var(--blue);background:rgba(0,54,168,.08);border-radius:999px;padding:10px 16px;margin:0 0 24px}
.pasos-install{margin:0 0 30px;padding:0;list-style:none;display:grid;gap:14px;counter-reset:paso}
.pasos-install li{counter-increment:paso;padding-left:42px;position:relative}
.pasos-install li::before{content:counter(paso);position:absolute;left:0;top:1px;width:26px;height:26px;border-radius:50%;background:var(--blue);color:#fff;font:700 13px/26px var(--display);text-align:center}
.desc-phone{display:flex;align-items:flex-end;justify-content:center;gap:clamp(8px,1.2vw,18px)}
.desc-zorro{height:clamp(240px,30vw,340px);width:auto;display:block;flex:0 1 auto;min-width:0}
.desc-phone .screen{width:clamp(121px,16.9vw,188px);height:auto;display:block;flex:0 1 auto;min-width:0;border-radius:30px;border:9px solid var(--ink);box-shadow:0 24px 50px rgba(5,16,79,.22);background:#fff}
.btn[disabled]{background:rgba(5,16,79,.08);color:var(--mute);box-shadow:none;cursor:not-allowed}

/* Testimonios: fondo oscuro azul marino, tarjetas claras, 2 visibles y desplazamiento horizontal */
.testimonios{padding-block:clamp(52px,6.5vw,80px);background:radial-gradient(circle at 88% 0%,rgba(255,217,0,.16),transparent 42%),radial-gradient(circle at 4% 100%,rgba(255,138,0,.12),transparent 40%),var(--ink);color:#fff;overflow:hidden}
.testimonios-head{display:flex;align-items:flex-end;justify-content:space-between;gap:24px;flex-wrap:wrap;margin-bottom:26px}
.testimonios-eyebrow{font:700 13px/1 var(--display);letter-spacing:.16em;text-transform:uppercase;color:var(--yellow);margin:0 0 12px}
.testimonios h2{color:#fff;margin:0}
.testimonios-lead{color:rgba(255,255,255,.76);margin:10px 0 0;max-width:52ch}
.testimonios-nav{display:flex;gap:10px;flex:0 0 auto}
.testimonios-btn{width:48px;height:48px;border-radius:50%;border:1px solid rgba(255,255,255,.4);background:transparent;color:#fff;display:grid;place-items:center;cursor:pointer;transition:background .25s,color .25s,border-color .25s,opacity .25s}
.testimonios-btn svg{width:20px;height:20px;display:block}
.testimonios-btn:hover:not(:disabled){background:var(--yellow);border-color:var(--yellow);color:var(--ink)}
.testimonios-btn:disabled{opacity:.35;cursor:default}
.testimonios-track{display:flex;gap:24px;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;padding:8px 4px 20px;scrollbar-width:none}
.testimonios-track::-webkit-scrollbar{display:none}
.testimonio-card{flex:0 0 calc((100% - 24px)/2);scroll-snap-align:start;display:flex;flex-direction:column;min-height:248px;background:#fff;color:var(--ink);border-radius:24px;padding:clamp(24px,3vw,34px);box-shadow:0 18px 45px rgba(2,6,35,.35)}
.testimonio-cabecera{display:flex;align-items:center;gap:16px;margin-bottom:18px}
.testimonio-avatar{flex:0 0 64px;width:64px;height:64px;border-radius:50%;display:grid;place-items:center;font:800 20px/1 var(--display);letter-spacing:.02em;color:#fff;background:var(--blue);box-shadow:0 0 0 3px #fff,0 0 0 5px rgba(255,217,0,.85)}
img.testimonio-avatar{object-fit:cover;display:block}
.testimonio-card:nth-child(2) .testimonio-avatar{background:var(--ink);color:var(--yellow)}
.testimonio-card:nth-child(3) .testimonio-avatar{background:var(--orange)}
.testimonio-card:nth-child(4) .testimonio-avatar{background:var(--red)}
.testimonio-card h3{font:800 17px/1.25 var(--display);color:var(--ink);margin:0}
.testimonio-rol{display:block;font-size:13px;color:var(--mute);margin-top:3px}
.testimonio-comentario{font-size:15.5px;line-height:1.65;color:#39466e;margin:0}
.testimonio-comentario::before{content:"“";display:block;font:800 42px/0.7 var(--display);color:var(--orange);margin-bottom:14px}
.testimonio-estrellas{display:flex;gap:3px;color:#ffaa00;margin-top:auto;padding-top:20px}
.testimonio-estrellas svg{width:18px;height:18px;display:block;fill:currentColor}
@media(prefers-reduced-motion:reduce){.testimonios-track{scroll-behavior:auto}}


footer{padding:22px 0;text-align:center;border-top:1px solid rgba(5,16,79,.14)}
footer p{margin:0;color:var(--mute);font-size:14px}

/* Franja de estadísticas: azul marino a todo ancho, 4 en una sola fila */
.stats-strip{margin:clamp(20px,3vw,36px) clamp(14px,3vw,36px) clamp(24px,3vw,36px);background:radial-gradient(circle at 90% 0%,rgba(255,217,0,.15),transparent 45%),var(--ink);border-radius:24px;box-shadow:0 18px 45px rgba(5,16,79,.18);padding:clamp(26px,3.5vw,42px) clamp(10px,2.5vw,32px)}
.stats-strip__list{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));width:100%;list-style:none;margin:0;padding:0}
.stats-strip__item{padding:2px clamp(8px,1.8vw,26px);text-align:center;min-width:0}
.stats-strip__item+.stats-strip__item{border-left:1px solid rgba(255,255,255,.22)}
.stats-strip__icon{display:block;color:var(--yellow);margin:0 auto 12px}
.stats-strip__icon svg{width:clamp(24px,2.6vw,36px);height:auto;display:block;margin:0 auto}
.stats-strip__number{font:800 clamp(17px,2.4vw,28px)/1 var(--display);color:#fff;margin:0 0 8px;overflow-wrap:break-word}
.stats-strip__desc{font-size:clamp(11px,1.15vw,15px);line-height:1.45;color:rgba(255,255,255,.78);max-width:26ch;margin:0 auto;overflow-wrap:break-word}

/* Franja de beneficios: 4 en una sola fila a todo ancho, sin apilarse */
.benefits-strip{width:100%;background:#fff;padding:clamp(26px,3.2vw,42px) clamp(12px,2.5vw,48px)}
.benefits-strip__list{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));width:100%;list-style:none;margin:0;padding:0}
.benefits-strip__item{display:flex;flex-direction:column;align-items:center;min-width:0;padding:2px clamp(10px,2vw,36px);text-align:center}
.benefits-strip__item+.benefits-strip__item{border-left:1px solid rgba(5,16,79,.22)}
.benefits-strip__icon{display:grid;place-items:center;flex:0 0 auto;width:clamp(46px,5vw,68px);height:clamp(46px,5vw,68px);margin:0 auto 14px;border-radius:50%;background:var(--ink);box-shadow:0 10px 22px rgba(5,16,79,.18)}
.benefits-strip__icon svg{display:block;width:54%;height:54%}
.benefits-strip__item h3{font:800 clamp(12px,1.4vw,18px)/1.25 var(--display);color:var(--ink);margin:0 0 6px;overflow-wrap:break-word}
.benefits-strip__item p{font-size:clamp(11px,1vw,14px);line-height:1.5;color:var(--mute);max-width:29ch;margin:0;overflow-wrap:break-word}
@media(max-width:420px){.benefits-strip{padding-inline:6px}.benefits-strip__item{padding-inline:6px}.benefits-strip__item h3{font-size:11.5px}.benefits-strip__item p{font-size:10px;line-height:1.45}.benefits-strip__icon{margin-bottom:10px}}

/* Modo oscuro (botón sol/luna): fondos blancos a azul marino, textos legibles, detalles amarillos/azules */
body,.benefits-strip,.duo-pasajeros,.testimonio-card,.btn,.duo-visual__card,.wave-head,.stats-strip,.testimonios,footer{transition:background-color .55s ease,color .55s ease,border-color .55s ease,box-shadow .55s ease}
.steps li{transition:translate .35s ease,box-shadow .55s ease,background-color .55s ease,color .55s ease,border-color .55s ease}
:root[data-theme="dark"]{--bg:#0a1437;--mute:#a9b6dd;color-scheme:dark}
html[data-theme="dark"] body{background-color:#0a1437;color:#eef2ff}
html[data-theme="dark"] .waves path:last-child{fill:#0a1437}
html[data-theme="dark"] .btn{background:#16245e;color:#fff}
html[data-theme="dark"] .benefits-strip{background:#0e1a44}
html[data-theme="dark"] .benefits-strip__item+.benefits-strip__item{border-left-color:rgba(255,255,255,.22)}
html[data-theme="dark"] .benefits-strip__icon{box-shadow:0 10px 22px rgba(0,0,0,.35),0 0 0 2px rgba(255,217,0,.4)}
html[data-theme="dark"] .benefits-strip__item h3{color:#fff}
html[data-theme="dark"] .steps li{background:#132056;border-color:rgba(255,255,255,.12)}
html[data-theme="dark"] .steps h3{color:#fff}
html[data-theme="dark"] .steps p{color:#c3cdf0}
html[data-theme="dark"] .steps li:not(:last-child)::after{border-color:#7aa5ff}
html[data-theme="dark"] .duo{color:#eef2ff}
html[data-theme="dark"] .eyebrow{color:#7aa5ff}
html[data-theme="dark"] .duo-pasajeros{background:#132056;border-color:rgba(255,255,255,.12)}
html[data-theme="dark"] .duo-pasajeros h3{color:#7aa5ff}
html[data-theme="dark"] .duo-pasajeros .duo-badge{background:rgba(122,165,255,.16);color:#7aa5ff}
html[data-theme="dark"] .duo-pasajeros .benefit-icon{background:rgba(122,165,255,.16);color:#7aa5ff}
html[data-theme="dark"] .benefit-item{border-top-color:rgba(255,255,255,.14)}
html[data-theme="dark"] .benefit-item strong{color:#fff}
html[data-theme="dark"] .duo-visual__card{background:#132056;border-color:rgba(255,255,255,.12)}
html[data-theme="dark"] .version{color:#7aa5ff;background:rgba(122,165,255,.16)}
html[data-theme="dark"] .btn[disabled]{background:rgba(255,255,255,.12)}
html[data-theme="dark"] .testimonio-card{background:#132056;color:#eef2ff}
html[data-theme="dark"] .testimonio-card h3{color:#fff}
html[data-theme="dark"] .testimonio-comentario{color:#c3cdf0}
html[data-theme="dark"] .stats-strip{border:1px solid rgba(255,255,255,.14)}
html[data-theme="dark"] footer{border-top-color:rgba(255,255,255,.16)}

@media(max-width:700px){
 .steps,.duo-grid,.duo-visual{grid-template-columns:1fr}
 .steps{gap:54px 16px}
 .desc-grid{grid-template-columns:auto minmax(0,1fr) auto;gap:10px;align-items:center}
 .desc-text{font-size:14.5px;line-height:1.55}
 .desc-text h2{font-size:22px}
 .version{font-size:11.5px;padding:8px 10px}
 .duo-card{padding:24px}
 .duo-visual__card{min-height:180px}
 .hero{min-height:100svh}
 .desc-zorro{width:clamp(64px,20vw,86px);height:auto}
 .desc-phone .screen{width:clamp(86px,25vw,104px)}
 section{padding-block:68px}
}
</style>

</head>
<body>
<header class="hero">
  <div class="topbar">
    <a class="brand" href="#" aria-label="MUVIA, inicio"><img class="brand-logo" src="assets/img/muvia_logo.png" alt="MUVIA" width="720" height="165"></a>
    <div class="topbar-actions">
      <button type="button" class="tema-toggle" id="tema-toggle" aria-label="Activar modo oscuro" aria-pressed="false">
        <svg class="tema-icon-sol" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4.2" fill="currentColor" stroke="none"/><path d="M12 2.5v2.2M12 19.3v2.2M4.6 4.6l1.6 1.6M17.8 17.8l1.6 1.6M2.5 12h2.2M19.3 12h2.2M4.6 19.4l1.6 1.6M17.8 6.2l1.6-1.6"/></svg>
        <svg class="tema-icon-luna" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M20.6 13.2A8.5 8.5 0 1 1 10.8 3.4a7 7 0 0 0 9.8 9.8z"/></svg>
      </button>
      <a class="social" href="https://www.facebook.com/profile.php?id=61596235898869" target="_blank" rel="noopener" aria-label="Facebook de MUVIA"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
      <a class="social" href="https://www.tiktok.com/@muvia.ayaviri?_r=1&_t=ZS-9COL3kevBAn" target="_blank" rel="noopener" aria-label="TikTok de MUVIA"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.65 2.65 0 1 1-2.65-2.65c.28 0 .54.04.79.12V9.66a6.1 6.1 0 0 0-.79-.05A6.11 6.11 0 0 0 3.6 15.72a6.11 6.11 0 0 0 6.12 6.1 6.11 6.11 0 0 0 6.12-6.09V9.01a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1.02-.43z"/></svg></a>
      <a class="btn-conocer" href="#como">Conocer más</a>
    </div>
  </div>

  <div class="hero-main">
    <div class="hero-photo" aria-hidden="true"><img src="assets/img/plaza.webp" alt=""></div>

    <div class="hero-copy">
      <span class="hero-chip"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-6.5-5.4-6.5-10.2A6.5 6.5 0 1 1 18.5 10.8C18.5 15.6 12 21 12 21Z"/><circle cx="12" cy="10.5" r="2.4" fill="#fff"/></svg>Ayaviri</span>
      <h1>Pide tu mototaxi<br>en <span class="hl">Ayaviri</span></h1>
      <a class="hero-btn" href="#como">Cómo funciona <span class="arrow" aria-hidden="true">→</span></a>
    </div>

    <div class="hero-vehicle">
      <span class="speedlines" aria-hidden="true"><i class="s1"></i><i class="s2"></i><i class="s3"></i></span>
      <span class="torito-shadow" aria-hidden="true"></span>
      <img class="torito" src="assets/img/toritoazul.webp" alt="Mototaxi torito azul y blanco de MUVIA frente a la plaza de Ayaviri">
    </div>
  </div>

  <svg class="hero-road" viewBox="0 0 1440 160" preserveAspectRatio="none" aria-hidden="true">
    <defs>
      <linearGradient id="asfalto" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#0d2f73"/><stop offset="1" stop-color="#071C52"/></linearGradient>
    </defs>
    <path fill="#FF7900" opacity=".9" d="M0 44C260 14 520 60 780 36C1040 12 1240 46 1440 28V160H0Z"/>
    <path fill="#FFC400" opacity=".95" d="M0 58C260 30 520 74 780 50C1040 26 1240 60 1440 42V160H0Z"/>
    <path fill="#0055D9" d="M0 72C260 44 520 88 780 64C1040 40 1240 74 1440 56V160H0Z"/>
    <path fill="url(#asfalto)" d="M0 86C260 58 520 102 780 78C1040 54 1240 88 1440 70V160H0Z"/>
    <path id="lane" fill="none" stroke="#FFC400" stroke-width="6" stroke-linecap="round" stroke-dasharray="44 30" d="M-10 124C260 98 520 140 780 116C1040 92 1240 126 1450 108"/>
  </svg>
</header>

<main>
  <section class="benefits-strip" aria-label="Beneficios de MUVIA">
    <ul class="benefits-strip__list">
      <li class="benefits-strip__item">
        <span class="benefits-strip__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2.5 4.8 13.2h6L9.3 21.5l9.9-11.5h-6.3L13 2.5Z"/><circle cx="18.2" cy="5.2" r="1.7" fill="#ffd900" stroke="none"/></svg></span>
        <h3>Rápido</h3>
        <p>Encuentra un mototaxi en segundos.</p>
      </li>
      <li class="benefits-strip__item">
        <span class="benefits-strip__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 19 5.6V11c0 4.6-3 7.7-7 9.2C8 18.7 5 15.6 5 11V5.6L12 3Z"/><path d="m9 11.8 2.1 2.1 3.9-4.4" stroke="#ffd900"/></svg></span>
        <h3>Seguro</h3>
        <p>Conductores verificados y seguimiento en tiempo real.</p>
      </li>
      <li class="benefits-strip__item">
        <span class="benefits-strip__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3.5 3.5H11l9.5 9.5a2 2 0 0 1 0 2.8l-4.7 4.7a2 2 0 0 1-2.8 0L3.5 10.5V3.5Z"/><circle cx="8" cy="8" r="1.7" fill="#ffd900" stroke="none"/></svg></span>
        <h3>Tarifas transparentes</h3>
        <p>Conoce el precio antes de viajar.</p>
      </li>
      <li class="benefits-strip__item">
        <span class="benefits-strip__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-6.5-5.4-6.5-10.2A6.5 6.5 0 1 1 18.5 10.8C18.5 15.6 12 21 12 21Z"/><circle cx="12" cy="10.5" r="2.4" fill="#ffd900" stroke="none"/></svg></span>
        <h3>Local</h3>
        <p>Apoyamos el transporte en Ayaviri.</p>
      </li>
    </ul>
  </section>

  <section id="como">
  <header class="wave-head">
    <div class="wrap"><h2 class="split reveal">¿Cómo funciona MUVIA?</h2></div>
    <svg class="waves" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
      <path fill="#0036a8" opacity=".55" d="M0 56C240 24 480 24 720 56C960 88 1200 88 1440 56V120H0Z"/>
      <path fill="#fffdf8" d="M0 72C240 100 480 100 720 72C960 44 1200 44 1440 72V120H0Z"/>
    </svg>
  </header>
  <div class="steps-area">
    <ol class="steps">
      <li>
        <span class="paso-num" aria-hidden="true">1</span>
        <div class="paso-ilustracion" aria-hidden="true"><svg viewBox="0 0 72 72" fill="none"><rect x="6" y="15" width="60" height="44" rx="7" fill="#e9f1ff" stroke="#05104f" stroke-width="2.5"/><path d="M26 15v44M46 15v44" stroke="#05104f" stroke-opacity=".28" stroke-width="2"/><path d="M13 49c10-8 18-3 24-11 3-4 7-6 11-6" stroke="#ff8a00" stroke-width="2.5" stroke-dasharray="5 4" stroke-linecap="round"/><circle cx="13" cy="49" r="3" fill="#05104f"/><path d="M54 4c-6.6 0-12 5.3-12 11.8C42 24 54 35 54 35s12-11 12-19.2C66 9.3 60.6 4 54 4z" fill="#ffd900" stroke="#05104f" stroke-width="2.2"/><circle cx="54" cy="16" r="4.2" fill="#05104f"/></svg></div>
        <div class="paso-detalle" aria-hidden="true"></div>
        <h3>Elige tu destino</h3>
        <p>El pasajero indica su ubicación y el lugar al que desea viajar dentro de Ayaviri.</p>
      </li>
      <li>
        <span class="paso-num" aria-hidden="true">2</span>
        <div class="paso-ilustracion"><img src="assets/img/toritoazul.webp" alt="Mototaxi torito azul y blanco de MUVIA" loading="lazy"></div>
        <div class="paso-detalle" aria-hidden="true"></div>
        <h3>Encuentra tu moto</h3>
        <p>MUVIA conecta al pasajero con un conductor de mototaxi cercano y disponible.</p>
      </li>
      <li>
        <span class="paso-num" aria-hidden="true">3</span>
        <div class="paso-ilustracion" aria-hidden="true"><svg viewBox="0 0 72 72" fill="none"><path d="M36 6l24 8v18c0 16-10.5 26.5-24 32C22.5 58.5 12 48 12 32V14z" fill="#0036a8" stroke="#05104f" stroke-width="2.5" stroke-linejoin="round"/><path d="M24 36l8.5 8.5L50 26" stroke="#ffd900" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
        <div class="paso-detalle" aria-hidden="true"></div>
        <h3>Viaja tranquilo</h3>
        <p>El pasajero puede conocer los detalles de su viaje y llegar a su destino de manera segura.</p>
      </li>
    </ol>
  </div></section>

  <section class="duo" id="conductores"><div class="wrap">
    <p class="eyebrow eyebrow--soft split reveal">Beneficios</p>
    <h2 class="split reveal">Utilidad e importancia</h2>
    <p class="duo-lead reveal">MUVIA facilita la solicitud de mototaxis mediante la ubicación del pasajero por GPS, ayudando a los conductores a identificar el punto exacto de recojo en Ayaviri.</p>
    <div class="duo-grid">
      <div class="duo-card duo-pasajeros">
        <div class="duo-card__head">
          <span class="duo-badge" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.2"/><path d="M5 20a7 7 0 0 1 14 0"/></svg>
          </span>
          <div>
            <h3>Para pasajeros</h3>
            <p>Tu torito en unos toques:</p>
          </div>
        </div>
        <ul class="benefit-list">
          <li class="benefit-item">
            <span class="benefit-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-6.5-5.4-6.5-10.2A6.5 6.5 0 1 1 18.5 10.8C18.5 15.6 12 21 12 21Z"/><circle cx="12" cy="10.5" r="2.5"/></svg></span>
            <span><strong>Cerca de ti</strong><small>Encuentra mototaxis disponibles en cualquier punto de Ayaviri.</small></span>
          </li>
          <li class="benefit-item">
            <span class="benefit-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7.5h11v7H3z"/><path d="M14 10h3l2 2.2V14.5h-5z"/><circle cx="7.5" cy="16.5" r="1.8"/><circle cx="16.5" cy="16.5" r="1.8"/></svg></span>
            <span><strong>Recojo rápido</strong><small>Solicita tu viaje y un conductor cercano recibe tu pedido.</small></span>
          </li>
          <li class="benefit-item">
            <span class="benefit-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18"/><path d="M7 7c0-1.7 2.2-3 5-3s5 1.3 5 3-2.2 3-5 3-5 1.3-5 3 2.2 3 5 3 5-1.3 5-3"/></svg></span>
            <span><strong>Pago al llegar</strong><small>Sin tarjeta ni complicaciones: pagas al finalizar tu recorrido.</small></span>
          </li>
          <li class="benefit-item">
            <span class="benefit-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 14.9 8.9 21.4 9.8 16.7 14.4 17.8 20.8 12 17.8 6.2 20.8 7.3 14.4 2.6 9.8 9.1 8.9z"/></svg></span>
            <span><strong>Conductores locales</strong><small>Viaja con conductores de Ayaviri que conocen las rutas de la ciudad.</small></span>
          </li>
          <li class="benefit-item">
            <span class="benefit-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3Z"/><path d="m9 12 2 2 4-5"/></svg></span>
            <span><strong>Más confianza</strong><small>Identifica el punto de recojo y el recorrido antes de subir.</small></span>
          </li>
        </ul>
      </div>
      <div class="duo-card duo-conductores">
        <div class="duo-card__head">
          <span class="duo-badge duo-badge--dark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 6.5a3 3 0 1 0-5 0"/><path d="M5 18.5 7 10h10l2 8.5"/><path d="M8.5 14h7"/></svg>
          </span>
          <div>
            <h3>Para conductores</h3>
            <p>MUVIA conecta tu unidad con pasajeros:</p>
          </div>
        </div>
        <ul class="benefit-list">
          <li class="benefit-item">
            <span class="benefit-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="2"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/></svg></span>
            <span><strong>Solicitudes cercanas</strong><small>Recibe pedidos de pasajeros que están cerca de tu ubicación.</small></span>
          </li>
          <li class="benefit-item">
            <span class="benefit-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 7v5l3 2"/><circle cx="12" cy="12" r="8"/></svg></span>
            <span><strong>Horarios flexibles</strong><small>Conéctate cuando quieras y trabaja a tu ritmo.</small></span>
          </li>
          <li class="benefit-item">
            <span class="benefit-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-6.5-5.4-6.5-10.2A6.5 6.5 0 1 1 18.5 10.8C18.5 15.6 12 21 12 21Z"/><circle cx="12" cy="10.5" r="2.5"/></svg></span>
            <span><strong>Punto de recojo claro</strong><small>Visualiza la ubicación exacta del pasajero antes de partir.</small></span>
          </li>
          <li class="benefit-item">
            <span class="benefit-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="3.2"/><path d="M22 21v-2a4 4 0 0 0-3-3.9"/><path d="M16 3.1a3.2 3.2 0 0 1 0 6.2"/></svg></span>
            <span><strong>Más pasajeros</strong><small>Llega a más personas que necesitan movilidad en la ciudad.</small></span>
          </li>
          <li class="benefit-item">
            <span class="benefit-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19h16"/><path d="M7 16V9"/><path d="M12 16V5"/><path d="M17 16v-7"/></svg></span>
            <span><strong>Más oportunidades</strong><small>Aprovecha mejor tu tiempo con solicitudes organizadas.</small></span>
          </li>
        </ul>
      </div>
    </div>
    <div class="duo-visual" aria-label="Ilustraciones de beneficios">
      <figure class="duo-visual__card duo-visual__card--contain">
        <img src="assets/img/app-preview.png" alt="Vista previa de la aplicación MUVIA" loading="lazy">
        <figcaption class="duo-visual__label">Solicitud desde tu celular<span>Ubica y pide tu mototaxi fácilmente.</span></figcaption>
      </figure>
      <figure class="duo-visual__card">
        <img src="assets/img/fondo.webp" alt="Ciudad de Ayaviri donde opera MUVIA" loading="lazy">
        <figcaption class="duo-visual__label">Movilidad local en Ayaviri<span>Conectando pasajeros y conductores.</span></figcaption>
      </figure>
    </div>
  </div></section>
  <section class="descargas" id="descargas"><div class="wrap desc-grid">
    <div class="desc-phone">
      <img class="desc-zorro" src="assets/img/zorro.webp" alt="Zorro mascota de MUVIA con gorra azul y el celular en la mano" loading="lazy">
    </div>
    <div class="desc-text">
      <h2 class="split reveal">Descarga la aplicación MUVIA</h2>
      <p>Lleva muvia en tu celular y pide tu torito estés donde estés en Ayaviri.</p>
      <p class="version">Versión 1.0 · Android 8.0 o superior</p>
      <ol class="pasos-install">
        <li>Toca el botón de descarga y espera que el archivo termine de bajarse.</li>
        <li>Abre el archivo que se descargó.</li>
        <li>Toca «Instalar» y espera unos segundos.</li>
        <li>Abre muvia y pide tu primer viaje.</li>
      </ol>
      <button class="btn" type="button" disabled>Nueva versión próximamente</button>
    </div>
    <div class="desc-phone">
      <!-- Screenshot real: cambia el src de esta img por la ruta de la imagen (ej. assets/img/app.png) -->
      <img class="screen" src="assets/img/app-preview.png" alt="Pantalla de la app muvia">
    </div>
  </div></section>

  <section class="testimonios" id="testimonios" aria-labelledby="testimonios-titulo">
    <svg width="0" height="0" style="position:absolute" aria-hidden="true"><symbol id="icono-estrella" viewBox="0 0 24 24"><path d="M12 2l2.9 6.26 6.6.57-5 4.36 1.5 6.45L12 16.9 5.99 19.64 7.5 13.19 2.5 8.83l6.6-.57z"/></symbol></svg>
    <div class="wrap">
      <div class="testimonios-head">
        <div>
          <p class="testimonios-eyebrow">Testimonios</p>
          <h2 id="testimonios-titulo" class="split reveal">Lo que dicen nuestros usuarios</h2>
          <p class="testimonios-lead">Pasajeros de Ayaviri que ya se mueven con MUVIA.</p>
        </div>
        <div class="testimonios-nav">
          <button class="testimonios-btn" id="testimonios-prev" type="button" aria-label="Ver testimonios anteriores" disabled><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
          <button class="testimonios-btn" id="testimonios-next" type="button" aria-label="Ver testimonios siguientes"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
        </div>
      </div>
      <!-- Para usar una foto real, reemplaza el <span class="testimonio-avatar"> por <img class="testimonio-avatar" src="assets/img/testimonios/tu-foto.jpg" alt="Foto de ..."> -->
      <div class="testimonios-track" id="testimonios-track" tabindex="0" aria-label="Testimonios de usuarios de MUVIA en Ayaviri">
        <article class="testimonio-card">
          <div class="testimonio-cabecera">
            <span class="testimonio-avatar" aria-hidden="true">MQ</span>
            <div><h3>María Quispe</h3><span class="testimonio-rol">Pasajera · Ayaviri</span></div>
          </div>
          <p class="testimonio-comentario">Pido mi torito desde mi casa y en segundos veo dónde está. Es rápido, seguro y el precio ya lo sé antes de viajar. Lo uso para ir a la plaza, al mercado y a visitar a mi familia, y siempre llega puntual al punto exacto que marco en el mapa.</p>
          <div class="testimonio-estrellas" role="img" aria-label="Valoración: 5 de 5 estrellas"><svg aria-hidden="true"><use href="#icono-estrella"/></svg><svg aria-hidden="true"><use href="#icono-estrella"/></svg><svg aria-hidden="true"><use href="#icono-estrella"/></svg><svg aria-hidden="true"><use href="#icono-estrella"/></svg><svg aria-hidden="true"><use href="#icono-estrella"/></svg></div>
        </article>
        <article class="testimonio-card">
          <div class="testimonio-cabecera">
            <span class="testimonio-avatar" aria-hidden="true">JM</span>
            <div><h3>Jorge Mamani</h3><span class="testimonio-rol">Pasajero · Ayaviri</span></div>
          </div>
          <p class="testimonio-comentario">Uso MUVIA para ir al mercado cada mañana y llegar a tiempo a mi trabajo. El conductor llega justo al punto que marco en el mapa, sin vueltas ni esperas largas. Además, pago solo al llegar y sé cuánto me va a costar antes de subir.</p>
          <div class="testimonio-estrellas" role="img" aria-label="Valoración: 5 de 5 estrellas"><svg aria-hidden="true"><use href="#icono-estrella"/></svg><svg aria-hidden="true"><use href="#icono-estrella"/></svg><svg aria-hidden="true"><use href="#icono-estrella"/></svg><svg aria-hidden="true"><use href="#icono-estrella"/></svg><svg aria-hidden="true"><use href="#icono-estrella"/></svg></div>
        </article>
        <article class="testimonio-card">
          <div class="testimonio-cabecera">
            <span class="testimonio-avatar" aria-hidden="true">LH</span>
            <div><h3>Lucero Huamán</h3><span class="testimonio-rol">Pasajera · Ayaviri</span></div>
          </div>
          <p class="testimonio-comentario">Viajo tranquila porque sé quién me recoge y puedo seguir el recorrido en tiempo real hasta llegar a mi destino. Los conductores son muy amables, conocen bien Ayaviri y siempre me dejan cerca de la puerta. Para mí es comodidad y confianza todos los días.</p>
          <div class="testimonio-estrellas" role="img" aria-label="Valoración: 5 de 5 estrellas"><svg aria-hidden="true"><use href="#icono-estrella"/></svg><svg aria-hidden="true"><use href="#icono-estrella"/></svg><svg aria-hidden="true"><use href="#icono-estrella"/></svg><svg aria-hidden="true"><use href="#icono-estrella"/></svg><svg aria-hidden="true"><use href="#icono-estrella"/></svg></div>
        </article>
        <article class="testimonio-card">
          <div class="testimonio-cabecera">
            <span class="testimonio-avatar" aria-hidden="true">PC</span>
            <div><h3>Pedro Ccoa</h3><span class="testimonio-rol">Pasajero · Ayaviri</span></div>
          </div>
          <p class="testimonio-comentario">Antes esperaba en la esquina sin saber cuánto tardaría un torito ni cuánto me cobraría. Ahora lo pido por la app, veo cuánto falta para que llegue y ahorro tiempo todos los días. Ya lo recomiendo a mis vecinos porque el servicio es simple y siempre funciona.</p>
          <div class="testimonio-estrellas" role="img" aria-label="Valoración: 5 de 5 estrellas"><svg aria-hidden="true"><use href="#icono-estrella"/></svg><svg aria-hidden="true"><use href="#icono-estrella"/></svg><svg aria-hidden="true"><use href="#icono-estrella"/></svg><svg aria-hidden="true"><use href="#icono-estrella"/></svg><svg aria-hidden="true"><use href="#icono-estrella"/></svg></div>
        </article>
      </div>
    </div>
  </section>

  <?php $valoracionPromedio = $estadisticas['valoracion'] ?? null; ?>
  <section class="stats-strip" aria-label="Estadísticas de MUVIA">
    <ul class="stats-strip__list">
      <li class="stats-strip__item">
        <span class="stats-strip__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.2"/><path d="M3.5 19a5.5 5.5 0 0 1 11 0"/><path d="M15.5 5.2a3.2 3.2 0 0 1 0 5.9M17.8 14.1a5.5 5.5 0 0 1 2.7 4.9"/></svg></span>
        <p class="stats-strip__number"><span class="stats-num" data-target="<?= (int) ($estadisticas['usuarios'] ?? 0) ?>"><?= (int) ($estadisticas['usuarios'] ?? 0) ?></span></p>
        <p class="stats-strip__desc">Usuarios registrados</p>
      </li>
      <li class="stats-strip__item">
        <span class="stats-strip__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7.5h11v7H3z"/><path d="M14 10h3l2 2.2V14.5h-5z"/><circle cx="7.5" cy="16.5" r="1.8"/><circle cx="16.5" cy="16.5" r="1.8"/></svg></span>
        <p class="stats-strip__number"><span class="stats-num" data-target="<?= (int) ($estadisticas['conductores'] ?? 0) ?>"><?= (int) ($estadisticas['conductores'] ?? 0) ?></span></p>
        <p class="stats-strip__desc">Conductores</p>
      </li>
      <li class="stats-strip__item">
        <span class="stats-strip__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-6.5-5.4-6.5-10.2A6.5 6.5 0 1 1 18.5 10.8C18.5 15.6 12 21 12 21Z"/><circle cx="12" cy="10.5" r="2.5"/></svg></span>
        <p class="stats-strip__number"><span class="stats-num" data-target="<?= (int) ($estadisticas['viajes'] ?? 0) ?>"><?= (int) ($estadisticas['viajes'] ?? 0) ?></span></p>
        <p class="stats-strip__desc">Viajes realizados</p>
      </li>
      <li class="stats-strip__item">
        <span class="stats-strip__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path fill="currentColor" d="M12 2l2.9 6.26 6.6.57-5 4.36 1.5 6.45L12 16.9 5.99 19.64 7.5 13.19 2.5 8.83l6.6-.57z"/></svg></span>
        <p class="stats-strip__number"><span class="stats-num" data-target="<?= $valoracionPromedio === null ? 0 : (float) $valoracionPromedio ?>" data-decimals="1"><?= number_format((float) ($valoracionPromedio ?? 0), 1, ',', '.') ?></span></p>
        <p class="stats-strip__desc">Valoración promedio</p>
      </li>
    </ul>
  </section>

</main>

<footer>
  <div class="wrap">
    <p>© 2026 Muvia · Ayaviri · Todos los derechos reservados</p>
  </div>
</footer>

<script>
// Modo oscuro/claro con el botón sol/luna del header (recuerda la elección)
(function(){
  const btn=document.getElementById('tema-toggle');
  if(!btn) return;
  const root=document.documentElement;
  const aplicar=dark=>{
    root.dataset.theme=dark?'dark':'light';
    btn.setAttribute('aria-pressed',String(dark));
    btn.setAttribute('aria-label',dark?'Activar modo claro':'Activar modo oscuro');
    try{localStorage.setItem('muvia-tema',dark?'dark':'light');}catch(e){}
  };
  let inicial='light';
  try{
    const guardado=localStorage.getItem('muvia-tema');
    if(guardado==='dark'||guardado==='light') inicial=guardado;
    else if(matchMedia('(prefers-color-scheme: dark)').matches) inicial='dark';
  }catch(e){}
  aplicar(inicial==='dark');
  btn.addEventListener('click',()=>aplicar(root.dataset.theme!=='dark'));
})();
</script>
<script>
// Estadísticas: conteo progresivo al aparecer en pantalla
(function(){
  const nums=document.querySelectorAll('.stats-num');
  if(!nums.length) return;
  const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;
  const formato=(el,v)=>{const d=+el.dataset.decimals||0;el.textContent=v.toFixed(d).replace('.',',');};
  const animar=el=>{
    const target=+el.dataset.target||0;
    if(reduce||!('requestAnimationFrame' in window)){formato(el,target);return;}
    const dur=1600,t0=performance.now();
    const tick=t=>{
      const p=Math.min((t-t0)/dur,1),e=1-Math.pow(1-p,3);
      formato(el,target*e);
      if(p<1) requestAnimationFrame(tick);
    };
    formato(el,0);requestAnimationFrame(tick);
  };
  if(!('IntersectionObserver' in window)){nums.forEach(animar);return;}
  const io=new IntersectionObserver(ents=>{
    ents.forEach(en=>{if(en.isIntersecting){animar(en.target);io.unobserve(en.target);}});
  },{threshold:.4});
  nums.forEach(el=>io.observe(el));
})();
</script>
<script>
// Testimonios: flechas que desplazan una tarjeta por vez, con desplazamiento suave
(function(){
  const track=document.getElementById('testimonios-track');
  const prev=document.getElementById('testimonios-prev');
  const next=document.getElementById('testimonios-next');
  if(!track||!prev||!next) return;
  const paso=()=>{const c=track.querySelectorAll('.testimonio-card');return c.length>1?c[1].offsetLeft-c[0].offsetLeft:track.clientWidth/2;};
  const actualizar=()=>{
    const max=track.scrollWidth-track.clientWidth;
    prev.disabled=track.scrollLeft<=4;
    next.disabled=track.scrollLeft>=max-4;
  };
  prev.addEventListener('click',()=>track.scrollBy({left:-paso(),behavior:'smooth'}));
  next.addEventListener('click',()=>track.scrollBy({left:paso(),behavior:'smooth'}));
  track.addEventListener('scroll',actualizar,{passive:true});
  addEventListener('resize',actualizar);
  actualizar();
})();
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/ScrollTrigger.min.js"></script>
<script>
(function(){
  // divide los textos en letras sin cortar palabras
  document.querySelectorAll('.split').forEach(el=>{
    const text=el.textContent; el.setAttribute('aria-label',text); el.textContent='';
    text.split(' ').forEach((w,i)=>{
      if(i) el.append(' ');
      const ws=document.createElement('span'); ws.className='word'; ws.setAttribute('aria-hidden','true');
      [...w].forEach(c=>{const s=document.createElement('span');s.className='ch';s.textContent=c;ws.append(s)});
      el.append(ws);
    });
  });
  if(matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if(!window.gsap) return;
  if(window.ScrollTrigger) gsap.registerPlugin(ScrollTrigger);

  const ease='power3.out';
  gsap.timeline({defaults:{ease}})
    .from('.hero-photo',{opacity:0,scale:1.04,duration:1.2,clearProps:'transform'},0)
    .from('.hero-chip',{y:16,opacity:0,duration:.6},.15)
    .from('.hero h1',{y:26,opacity:0,duration:.8},.3)
    .from('.hero-vehicle',{x:70,opacity:0,duration:.9},.45)
    .from('.hero-btn',{y:16,opacity:0,duration:.6},.6)
    .from('.hero-road',{y:24,opacity:0,duration:.8},.5);
  gsap.to('#lane',{strokeDashoffset:74,duration:1.4,repeat:-1,ease:'none'});

  if(window.ScrollTrigger){
    const at=(t,p)=>({scrollTrigger:{trigger:t,start:p||'top 85%',once:true}});
    gsap.utils.toArray('.reveal').forEach(h=>gsap.from(h.querySelectorAll('.ch'),{opacity:0,y:14,duration:.7,stagger:.018,ease,...at(h)}));
    gsap.from('.steps li',{y:24,opacity:0,stagger:.14,duration:.9,ease,clearProps:'transform,opacity',...at('.steps')});
    gsap.from('.duo-card',{y:28,opacity:0,stagger:.16,duration:.9,ease,...at('.duo-grid')});
    gsap.from('.benefit-item',{y:14,opacity:0,stagger:.06,duration:.55,ease,...at('.duo-grid','top 80%')});
    gsap.from('.duo-visual__card',{y:24,opacity:0,stagger:.14,duration:.9,ease,...at('.duo-visual')});
    gsap.from('.testimonio-card',{y:24,opacity:0,stagger:.12,duration:.8,ease,...at('.testimonios-track')});
  }
})();
</script>

</body>
</html>