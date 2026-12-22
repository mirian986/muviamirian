<footer class="footer">
  <div class="container footer__main">
    <div class="footer__brand">
      <a class="brand footer__brand-link" href="<?= base_url() ?>" hx-get="<?= base_url() ?>" hx-target="#contenido" hx-push-url="true" aria-label="MUVIA, ir al inicio">
        <span class="footer__logo-tile">
          <img src="<?= base_url('assets/img/muvia-logo.png') ?>" alt="Logo de MUVIA" width="54" height="40" />
        </span>
        <span class="brand__name">MUVIA</span>
      </a>
      <p>Aplicación de movilidad local en Ayaviri, Puno, Perú.</p>
    </div>
    <div class="footer__quick">
      <span class="footer__label">Acceso rápido</span>
      <nav class="footer__quick-nav" aria-label="Acceso rápido">
        <a href="<?= base_url() ?>" hx-get="<?= base_url() ?>" hx-target="#contenido" hx-push-url="true">Inicio</a>
        <a href="<?= base_url('como-funciona') ?>" hx-get="<?= base_url('como-funciona') ?>" hx-target="#contenido" hx-push-url="true">Cómo funciona</a>
        <a href="<?= base_url('preguntas-frecuentes') ?>" hx-get="<?= base_url('preguntas-frecuentes') ?>" hx-target="#contenido" hx-push-url="true">Preguntas frecuentes</a>
        <a href="<?= base_url('descargar') ?>" hx-get="<?= base_url('descargar') ?>" hx-target="#contenido" hx-push-url="true">Descargar</a>
        <a href="<?= base_url('descargas/Muvia.apk') ?>" download="Muvia.apk">Descargar app (.apk)</a>
        <a href="<?= base_url('terminos') ?>" hx-get="<?= base_url('terminos') ?>" hx-target="#contenido" hx-push-url="true">Términos y condiciones</a>
      </nav>
    </div>
    <div class="footer__contact-col">
      <span class="footer__label">Contacto</span>
      <div class="footer__contact">
        <a href="mailto:muvia@gmail.com">muvia@gmail.com</a>
        <span>Ayaviri · Puno · Perú</span>
      </div>
    </div>
  </div>
  <div class="container footer__bottom">
    <span>© <span id="year">2026</span> MUVIA</span>
    <div class="footer__bottom-links">
      <span>Movilidad local en Ayaviri</span>
      <a href="<?= base_url('terminos') ?>" hx-get="<?= base_url('terminos') ?>" hx-target="#contenido" hx-push-url="true">Términos y condiciones</a>
      <a class="footer__top" href="#contenido"><i class="fa-solid fa-arrow-up" aria-hidden="true"></i> Volver arriba</a>
    </div>
  </div>
</footer>