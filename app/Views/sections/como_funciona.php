<!-- ============================== CÓMO FUNCIONA ============================== -->
<section class="section section--how" id="como-funciona">
  <div class="container">
    <div class="how__layout">
      <div class="how__sticky">
        <p class="kicker" data-reveal><span class="kicker__num">02</span> Cómo funciona</p>
        <h2 class="display display--md" data-split>Tres pasos, <em>una ruta</em>.</h2>
        <p class="lead" data-reveal>Así de simple es pedir tu moto Torito con MUVIA.</p>

        <div class="how__visual" data-reveal>
          <div class="how__visual-top">
            <span class="mono">Vista de la app</span>
            <span class="how__count"><span id="howCurrent">01</span><i>/ 03</i></span>
          </div>

          <div class="how__screens">
            <div class="screen is-active" data-screen="0">
              <span class="screen__label">Paso 01</span>
              <div class="screen__map">
                <svg viewBox="0 0 320 170" fill="none" aria-hidden="true">
                  <path d="M-10 46H330M-10 102H330M-10 158H330M50-10V180M130-10V180M210-10V180M290-10V180" stroke="#DCE7F2" />
                  <path d="M26 140C74 122 70 72 130 68S218 46 294 24" stroke="#FF8A1F" stroke-width="3" stroke-dasharray="5 6" stroke-linecap="round" />
                  <circle cx="26" cy="140" r="5" fill="#0E2A47" />
                  <circle cx="294" cy="24" r="5" fill="#FF4B2B" />
                </svg>
                <span class="screen__pin screen__pin--a">A</span>
                <span class="screen__pin screen__pin--b">B</span>
              </div>
              <div class="screen__rows">
                <div class="screen__row"><span class="p-dot p-dot--navy"></span><div><small>Origen</small><strong>Centro de Ayaviri</strong></div></div>
                <div class="screen__row"><span class="p-dot p-dot--red"></span><div><small>Destino</small><strong>Terminal terrestre</strong></div></div>
              </div>
            </div>

            <div class="screen" data-screen="1">
              <span class="screen__label">Paso 02</span>
              <div class="screen__price">
                <span class="mono">Precio estimado</span>
                <strong>S/ 5.00 <small>ref.</small></strong>
                <div class="screen__bars" aria-hidden="true">
                  <span style="height:36%"></span><span style="height:58%"></span><span style="height:46%"></span><span style="height:78%"></span><span style="height:64%"></span><span style="height:92%"></span><span style="height:72%"></span>
                </div>
              </div>
              <div class="screen__rows">
                <div class="screen__row"><span class="p-dot p-dot--orange"></span><div><small>Distancia referencial</small><strong>Ruta urbana</strong></div></div>
              </div>
              <p class="screen__fine">El monto es una referencia y puede variar.</p>
            </div>

            <div class="screen" data-screen="2">
              <span class="screen__label">Paso 03</span>
              <div class="screen__search">
                <span class="search-ring"></span>
                <span class="search-ring search-ring--2"></span>
                <span class="search-core">
                  <i class="fa-solid fa-motorcycle"></i>
                </span>
              </div>
              <p class="screen__status"><span class="pulse-dot"></span>Búsqueda de conductores</p>
            </div>
          </div>

          <div class="how__meter" aria-hidden="true"><span id="howMeter"></span></div>
        </div>
      </div>

      <ol class="how__steps">
        <li class="step is-active">
          <div class="step__head">
            <span class="step__num">01</span>
            <span class="step__tag step__tag--yellow">Ubicación</span>
          </div>
          <h3 class="step__title">Elige tu ubicación</h3>
          <p class="step__text">Indica origen y destino sobre el mapa para definir el recorrido que necesitas.</p>
          <span class="step__state">En la app</span>
        </li>
        <li class="step">
          <div class="step__head">
            <span class="step__num">02</span>
            <span class="step__tag step__tag--orange">Referencia</span>
          </div>
          <h3 class="step__title">Consulta el precio</h3>
          <p class="step__text">Visualiza un precio estimado antes de iniciar la solicitud del servicio.</p>
          <span class="step__state">En la app</span>
        </li>
        <li class="step">
          <div class="step__head">
            <span class="step__num">03</span>
            <span class="step__tag step__tag--red">Conexión</span>
          </div>
          <h3 class="step__title">Busca conductores</h3>
          <p class="step__text">Inicia la solicitud y conecta con conductores de motos Torito en tu zona.</p>
          <span class="step__state step__state--red">Conexión directa</span>
        </li>
      </ol>
    </div>

    <div class="section-cta" data-reveal>
      <p class="section-cta__text">¿Listo para probar MUVIA?</p>
      <div class="section-cta__actions">
        <a class="btn btn--primary btn--lg" href="<?= base_url('descargas/Muvia.apk') ?>" download="Muvia.apk" data-magnetic>
          <i class="fa-solid fa-download" aria-hidden="true"></i>
          Descargar app
        </a>
        <a class="btn btn--ghost btn--lg" href="<?= base_url('preguntas-frecuentes') ?>" hx-get="<?= base_url('preguntas-frecuentes') ?>" hx-target="#contenido" hx-push-url="true">
          <i class="fa-regular fa-circle-question" aria-hidden="true"></i>
          Preguntas frecuentes
        </a>
      </div>
    </div>
  </div>
</section>