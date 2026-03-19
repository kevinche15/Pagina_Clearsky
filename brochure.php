<?php
/**
 * ============================================================
 * CLEAR SKY® — Brochure (7 Diapositivas)
 * Archivo: brochure.php
 *
 * Las imágenes se cargan desde la carpeta /imagenes/ dentro
 * de C:\xampp\htdocs\Clearsky\imagenes\
 * ============================================================
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#1A9FD8">
  <title>CLEAR SKY® — Tu producto original</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/brochure.css">
</head>
<body class="brochure-body">

<!-- Orbes de luz (fijos, decorativos) -->
<div class="bg-orb bg-orb--1"></div>
<div class="bg-orb bg-orb--2"></div>


<!-- ══════════════════════════════════════════════
     SLIDE 1 — HERO
     "Ilumina tu visión con máxima protección"
══════════════════════════════════════════════ -->
<section class="slide slide-1">
  <div class="s1-wrap">

    <!-- Izquierda: foto modelo con gafas -->
    <div class="s1-photo">
      <img src="imagenes/modelo.jpg" alt="Mujer con gafas CLEAR SKY antirreflejo">

      <!-- Etiquetas sobre la foto (igual al PDF) -->
      <div class="s1-ann s1-ann--top">
        <span class="s1-ann-line"></span>
        <span class="s1-ann-text">Libre de reflejo<br>en toda su superficie</span>
      </div>
      <div class="s1-ann s1-ann--bot">
        <span class="s1-ann-line"></span>
        <span class="s1-ann-text">Claridad total</span>
      </div>
      <span class="s1-ar-label">antirreflejo</span>
    </div>

    <!-- Derecha: logo + tagline -->
    <div class="s1-right">
      <div class="brand-logo reveal">
        <span class="logo-clear">CLEAR</span>
        <span class="logo-sky">sky</span>
        <span class="logo-reg">®</span>
      </div>
      <div class="reveal">
        <p class="s1-tagline-bold">Ilumina tu visión</p>
        <p class="s1-tagline-light">con máxima protección</p>
      </div>
    </div>

  </div>
</section>


<!-- ══════════════════════════════════════════════
     SLIDE 2 — VIVE LA MÁXIMA CLARIDAD
══════════════════════════════════════════════ -->
<section class="slide slide-2">

  <!-- Imagen semitransparente de fondo -->
  <div class="s2-bg">
    <img src="imagenes/lente.jpg" alt="">
  </div>

  <div class="slide-inner">
    <h2 class="slide-title reveal">Vive la máxima claridad</h2>

    <div class="s2-cols">
      <div class="reveal">
        <p>
          CLEAR SKY® eleva la experiencia visual:
          es el tratamiento antirreflejo de alta
          precisión con topcoat superhidrofóbico
          y oleofóbico que reduce la energía
          superficial del lente, para que agua,
          sudor y grasa no se adhieran.
        </p>
      </div>
      <div class="reveal">
        <p>
          Su formulación optimizada con largas
          cadenas moleculares de
          fluorocarbonos y siloxanos con un
          índice de refracción nAR=1.3 consolida
          un desempeño óptico de nivel
          superior.
        </p>
        <p class="s2-result">¿El resultado?</p>
        <p class="s2-result-bold">
          Visión perfecta y&nbsp; limpieza sencilla a la
          altura de un estilo de vida exigente.
        </p>
      </div>
    </div>
  </div>

</section>


<!-- ══════════════════════════════════════════════
     SLIDE 3 — DISFRUTA UNA VISIÓN SIEMPRE IMPECABLE
══════════════════════════════════════════════ -->
<section class="slide slide-3">
  <div class="slide-inner">
    <div class="s3-layout">

      <div class="s3-left">
        <h2 class="slide-title reveal">Disfruta una visión<br>siempre impecable</h2>
        <p class="reveal">En lentes comunes, los residuos de líquidos y grasas son inevitables.</p>
        <p class="reveal">
          Con <strong>CLEAR SKY®</strong> eso no es problema ya que su ingeniería actúa
          a nivel molecular, reduciendo drásticamente la energía superficial
          mediante moléculas apolares que hacen que el agua y la grasa formen
          esferas perfectas que se deslizan sin dejar rastro.
        </p>
      </div>

      <div class="s3-right">
        <!-- Ángulos de contacto -->
        <div class="contact-angles">
          <div class="angle-row reveal">
            <span class="angle-deg">70°</span>
            <div><div class="drop drop--flat"></div></div>
          </div>
          <div class="angle-row reveal">
            <span class="angle-deg">100°</span>
            <div><div class="drop drop--med"></div></div>
          </div>
          <div class="angle-row angle-row--sup reveal">
            <span class="angle-deg">+120°</span>
            <div><div class="drop drop--sphere"></div></div>
            <span class="superior-tag">Superior</span>
          </div>
        </div>

        <!-- Lente con dot-grid -->
        <div class="lens-wrap reveal">
          <div class="lens-circle">
            <div class="lens-dots"></div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════
     SLIDE 4 — TECNOLOGÍA INVISIBLE QUE TRANSFORMA TU MIRADA
══════════════════════════════════════════════ -->
<section class="slide slide-4">
  <div class="slide-inner">
    <div class="s4-layout">

      <!-- Foto modelo 2 -->
      <div class="s4-photo reveal">
        <img src="imagenes/modelo1.jpg" alt="Modelo CLEAR SKY tecnología antirreflejo">
      </div>

      <div>
        <h2 class="slide-title reveal">Tecnología invisible que
          <br>transforma tu mirada</h2>
        <p class="s4-intro reveal">
          <strong>CLEAR SKY®</strong> es un antirreflejo multicapa desarrollado
          para ordenar la luz a través de su innovadora fórmula.
        </p>

        <div class="benefits-grid">
          <div>
            <div class="benefit-item reveal">
              <span class="b-bullet">•</span>
              <div><strong>Claridad total</strong> – Visión impecable en alta definición.</div>
            </div>
            <div class="benefit-item reveal">
              <span class="b-bullet">•</span>
              <div><strong>Protección avanzada</strong> – Escudo invisible contra agua, polvo, manchas y marcas indeseadas.</div>
            </div>
            <div class="benefit-item reveal">
              <span class="b-bullet">•</span>
              <div><strong>Durabilidad superior</strong> – Rendimiento prolongado en el tiempo.</div>
            </div>
            <div class="benefit-item reveal">
              <span class="b-bullet">•</span>
              <div><strong>Estética</strong> – Apariencia libre de reflejos.</div>
            </div>
          </div>
          <div>
            <div class="benefit-item reveal">
              <span class="b-bullet">•</span>
              <div><strong>Filtro solar</strong> – Resguarda al usuario incluso con aquellos rayos de luz que vienen de la parte posterior.</div>
            </div>
            <div class="benefit-item reveal">
              <span class="b-bullet">•</span>
              <div><strong>Experiencia premium</strong> – Tecnología óptica que une precisión, confort y estilo.</div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════
     SLIDE 5 — PROTECCIÓN INVISIBLE (MÉTRICAS)
══════════════════════════════════════════════ -->
<section class="slide slide-5">
  <div class="slide-inner">
    <div class="s5-layout">

      <!-- Foto lente -->
      <div class="s5-photo reveal">
        <img src="imagenes/lente1.jpg" alt="Lente CLEAR SKY con tratamiento antirreflejo">
      </div>

      <div>
        <h2 class="slide-title reveal">Protección invisible.</h2>

        <div class="metrics-grid">

          <!-- 99.9% Claridad total -->
          <div class="metric-box reveal">
            <div class="metric-ring">
              <svg viewBox="0 0 110 110">
                <circle class="ring-track" cx="55" cy="55" r="46"/>
                <circle class="ring-fill ring-fill--full" cx="55" cy="55" r="46"/>
              </svg>
              <div class="metric-val">99.9%</div>
            </div>
            <p class="metric-label">Claridad<br>total</p>
          </div>

          <!-- +60% Durabilidad -->
          <div class="metric-box reveal">
            <div class="metric-ring">
              <svg viewBox="0 0 110 110">
                <circle class="ring-track" cx="55" cy="55" r="46"/>
                <circle class="ring-fill ring-fill--part" cx="55" cy="55" r="46"/>
              </svg>
              <div class="metric-val">+60%</div>
            </div>
            <p class="metric-label">Durabilidad<br>+60% superior</p>
          </div>

          <!-- +60% Antiadherencia -->
          <div class="metric-box reveal">
            <div class="metric-ring">
              <svg viewBox="0 0 110 110">
                <circle class="ring-track" cx="55" cy="55" r="46"/>
                <circle class="ring-fill ring-fill--part" cx="55" cy="55" r="46"/>
              </svg>
              <div class="metric-val">+60%</div>
            </div>
            <p class="metric-label">Protección<br>antiadherencia</p>
          </div>

          <!-- Filtro solar 320–380 nm -->
          <div class="metric-box reveal">
            <div class="wave-box">
              <svg viewBox="0 0 110 80" class="wave-svg">
                <polyline class="wave-low"  points="0,68 20,64 38,57 55,50 70,43"/>
                <polyline class="wave-high" points="70,43 82,32 92,17 102,7 110,2"/>
              </svg>
            </div>
            <p class="metric-label">Filtro solar<br>320 a 380 nm.</p>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════
     SLIDE 6 — CLARIDAD QUE INSPIRA CADA DÍA
══════════════════════════════════════════════ -->
<section class="slide slide-6">
  <div class="slide-inner">
    <div class="s6-layout">

      <div class="s6-left">
        <h2 class="slide-title reveal">Claridad que inspira<br>cada día</h2>
        <p class="reveal">
          <strong>CLEAR SKY®</strong> es un proceso tecnológico&nbsp; de antirreflejo
          óptimo de alto rendimiento, creado para ofrecer una experiencia visual
          superior y un acabado de excelencia.
        </p>
        <p class="reveal">
          Su ingeniería molecular de vanguardia genera una superficie duradera,
          fácil de mantener y siempre impecable, asegurando que tu visión
          permanezca tan clara como tu estilo.
        </p>
      </div>

      <!-- Foto gafas -->
      <div class="s6-photo reveal">
        <img src="imagenes/lente.jpg" alt="Gafas con tratamiento CLEAR SKY">
      </div>

    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════
     SLIDE 7 — CIERRE / BRANDING FINAL
══════════════════════════════════════════════ -->
<section class="slide slide-7">
  <div class="slide-inner">
    <div class="s7-layout">

      <div class="s7-left">
        <div class="brand-logo brand-logo--lg reveal">
          <span class="logo-clear">CLEAR</span>
          <span class="logo-sky">sky</span>
          <span class="logo-reg">®</span>
        </div>
        <p class="s7-txt reveal">No es solo descubrir tu<br>mejor visión,</p>
        <p class="s7-txt s7-txt--light reveal">
          es vivir en modo alta definición, con la nitidez
          y el estilo del futuro en cada mirada.
        </p>
      </div>

      <div class="s7-right">
        <div class="s7-photo reveal">
          <img src="imagenes/modelo1.jpg" alt="CLEAR SKY certificado de autenticidad">
        </div>
        <div class="cert-card reveal">
          <div class="cert-logo">
            <span class="logo-clear">CLEAR</span>
            <span class="logo-sky">sky</span>
            <span class="logo-reg">®</span>
          </div>
          <p class="cert-label">Certificado de autenticidad</p>
        </div>
      </div>

    </div>
  </div>
</section>


<script src="js/brochure.js"></script>
</body>
</html>
