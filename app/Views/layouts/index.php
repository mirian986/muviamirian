<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#ffffff" />
  <meta name="color-scheme" content="light" />
  <title><?= $page_title ?? 'MUVIA — Movilidad local en Ayaviri' ?></title>
  <meta name="description" content="<?= $page_description ?? 'MUVIA es una aplicación de movilidad local que conecta a pasajeros y conductores de motos Torito en Ayaviri.' ?>" />
  <meta property="og:title" content="MUVIA — Tu próxima moto Torito, más cerca." />
  <meta property="og:description" content="Una nueva forma de conectar a pasajeros y conductores en Ayaviri." />
  <meta property="og:type" content="website" />
  <meta property="og:image" content="<?= base_url('assets/img/app-preview.png') ?>" />

  <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/favicon.svg') ?>" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="<?= base_url('assets/css/styles.css') ?>" />

  <?= $this->renderSection('head') ?>
</head>
<body>


  <main id="contenido"><?= $this->include($section ?? 'home/index') ?></main>


  <div class="toast" id="toast" role="status" aria-live="polite"></div>

  <script src="<?= base_url('assets/vendor/htmx.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/gsap.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/ScrollTrigger.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/SplitText.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/MotionPathPlugin.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/ScrollToPlugin.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/main.js') ?>"></script>

  <?= $this->renderSection('scripts') ?>
</body>
</html>