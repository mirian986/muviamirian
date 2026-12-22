<?php $active = $active_nav ?? ''; ?>
<header class="site-header" id="siteHeader">
  <div class="container header__inner">
    <a class="brand" href="<?= base_url() ?>" hx-get="<?= base_url() ?>" hx-target="#contenido" hx-push-url="true" aria-label="MUVIA, ir al inicio">
      <img class="brand__logo" src="<?= base_url('assets/img/muvia_logo.png') ?>" alt="MUVIA" width="720" height="165" />
    </a>

    <nav class="nav" aria-label="Navegación principal">
      <ul class="nav__list">
        <li><a class="nav__link<?= $active === 'inicio' ? ' is-active' : '' ?>" href="<?= base_url() ?>" hx-get="<?= base_url() ?>" hx-target="#contenido" hx-push-url="true">Inicio</a></li>
        <li><a class="nav__link<?= $active === 'como-funciona' ? ' is-active' : '' ?>" href="<?= base_url('como-funciona') ?>" hx-get="<?= base_url('como-funciona') ?>" hx-target="#contenido" hx-push-url="true">Cómo funciona</a></li>
        <li><a class="nav__link<?= $active === 'preguntas-frecuentes' ? ' is-active' : '' ?>" href="<?= base_url('preguntas-frecuentes') ?>" hx-get="<?= base_url('preguntas-frecuentes') ?>" hx-target="#contenido" hx-push-url="true">Preguntas frecuentes</a></li>
        <li><a class="nav__link<?= $active === 'descargar' ? ' is-active' : '' ?>" href="<?= base_url('descargar') ?>" hx-get="<?= base_url('descargar') ?>" hx-target="#contenido" hx-push-url="true">Descargar</a></li>
      </ul>
    </nav>

    <div class="header__actions">
      <a class="btn btn--primary btn--sm header__cta" href="<?= base_url('descargas/Muvia.apk') ?>" download="Muvia.apk" data-magnetic>
        <i class="fa-solid fa-download" aria-hidden="true"></i>
        Descargar
      </a>
      <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="navPanel" aria-label="Abrir menú">
        <span></span><span></span>
      </button>
    </div>
  </div>
  <div class="scroll-progress" aria-hidden="true"><span id="scrollProgress"></span></div>
</header>

<div class="nav-panel" id="navPanel" aria-hidden="true">
  <div class="nav-panel__top">
    <span class="nav-panel__label">Menú</span>
    <button class="nav-panel__close" type="button" aria-label="Cerrar menú">
      <span></span><span></span>
    </button>
  </div>
  <nav class="nav-panel__nav" aria-label="Navegación móvil">
    <a class="nav-panel__link" href="<?= base_url() ?>" hx-get="<?= base_url() ?>" hx-target="#contenido" hx-push-url="true"><span>01</span>Inicio</a>
    <a class="nav-panel__link" href="<?= base_url('como-funciona') ?>" hx-get="<?= base_url('como-funciona') ?>" hx-target="#contenido" hx-push-url="true"><span>02</span>Cómo funciona</a>
    <a class="nav-panel__link" href="<?= base_url('preguntas-frecuentes') ?>" hx-get="<?= base_url('preguntas-frecuentes') ?>" hx-target="#contenido" hx-push-url="true"><span>03</span>Preguntas frecuentes</a>
    <a class="nav-panel__link" href="<?= base_url('descargar') ?>" hx-get="<?= base_url('descargar') ?>" hx-target="#contenido" hx-push-url="true"><span>04</span>Descargar app</a>
    <a class="nav-panel__link" href="<?= base_url('terminos') ?>" hx-get="<?= base_url('terminos') ?>" hx-target="#contenido" hx-push-url="true"><span>05</span>Términos y condiciones</a>
  </nav>
  <div class="nav-panel__foot">
    <p>Movilidad local en Ayaviri.</p>
    <span>Ayaviri · Puno · Perú</span>
  </div>
</div>