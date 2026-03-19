<?php
/**
 * ============================================================
 * CLEAR SKY® — Pantalla de Verificación
 * Archivo: index.php
 *
 * Primera pantalla que ve el usuario al escanear el QR.
 * Muestra información básica del producto y el formulario
 * para ingresar el código de autenticidad.
 *
 * Flujo:
 *   1. Usuario escanea QR → llega aquí
 *   2. Ingresa su código → js/verificar.js llama a api/verificar.php
 *   3a. Código válido   → modal de éxito → cuenta 5 s → brochure.php
 *   3b. Código inválido → modal de error → puede reintentar
 * ============================================================
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
  <meta name="theme-color" content="#1A9FD8">
  <title>CLEAR SKY® — Verifica tu producto</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/index.css">
</head>
<body>

  <!-- Orbes de luz decorativos -->
  <div class="bg-orb bg-orb--1"></div>
  <div class="bg-orb bg-orb--2"></div>

  <!-- ── TARJETA DE VERIFICACIÓN ── -->
  <main class="verify-page">
    <div class="verify-card">

      <!-- Logo -->
      <div class="verify-logo">
        <span class="logo-clear">CLEAR</span>
        <span class="logo-sky">sky</span>
        <span class="logo-reg">®</span>
      </div>

      <!-- Tagline -->
      <p class="verify-tagline">
        Ilumina tu visión<br>
        <span>con máxima protección</span>
      </p>

      <!-- Pildoras De Informacion -->
      <div class="verify-info">
        <div class="info-item">
          <span class="info-icon">◎</span>
          <span>Antirreflejo multicapa de alta precisión</span>
        </div>
        <div class="info-item">
          <span class="info-icon">⬡</span>
          <span>Topcoat superhidrofóbico y oleofóbico</span>
        </div>
        <div class="info-item">
          <span class="info-icon">☀</span>
          <span>Filtro solar 320–380 nm</span>
        </div>
      </div>

      <!-- Formulario de código -->
      <div class="verify-form-wrap">
        <p class="verify-form-label">Ingresa tu código de autenticidad</p>
        <div class="verify-input-row">
          <input
            type="text"
            id="codigoInput"
            class="verify-input"
            placeholder="Ej. CLRSKY-001A"
            maxlength="32"
            autocomplete="off"
            autocapitalize="characters"
            spellcheck="false"
          >
          <button id="verificarBtn" class="verify-btn" type="button">
            <span class="btn-text">Verificar</span>
            <!-- Spinner mientras carga -->
            <span class="btn-spinner" hidden>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                <path d="M12 2a10 10 0 0 1 10 10"/>
              </svg>
            </span>
          </button>
        </div>
        <p class="verify-hint">El código está impreso en tu certificado de autenticidad.</p>
      </div>

    </div>
  </main>


  <!-- ══════════════════════════════════════════
       MODAL — Código Válido ✓
       Redirige a brochure.php en 3 segundos.
  ══════════════════════════════════════════ -->
  <div class="modal-overlay" id="modalValido" hidden aria-modal="true" role="dialog">
    <div class="modal modal--success">

      <!-- Ícono checkmark animado -->
      <div class="modal-icon">
        <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle class="svg-circle" cx="26" cy="26" r="24"/>
          <polyline class="svg-check" points="14,27 22,35 38,17"/>
        </svg>
      </div>

      <h2 class="modal-title">¡Felicidades!</h2>
      <p class="modal-msg">
        Cuentas con un producto original de<br>
        <strong>CLEAR SKY®</strong>
      </p>

      <!-- Cuenta regresiva: 5 segundos -->
      <p class="modal-countdown">
        Serás redirigido en <strong id="cuentaNum">5</strong> segundos…
      </p>
      <div class="countdown-bar-wrap">
        <div class="countdown-bar" id="countdownBar"></div>
      </div>

    </div>
  </div>


  <!-- ══════════════════════════════════════════
       MODAL — Código Inválido ✗
  ══════════════════════════════════════════ -->
  <div class="modal-overlay" id="modalInvalido" hidden aria-modal="true" role="dialog">
    <div class="modal modal--error">

      <!-- Ícono cruz animada -->
      <div class="modal-icon">
        <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle class="svg-circle-err" cx="26" cy="26" r="24"/>
          <line class="svg-cross-a" x1="16" y1="16" x2="36" y2="36"/>
          <line class="svg-cross-b" x1="36" y1="16" x2="16" y2="36"/>
        </svg>
      </div>

      <h2 class="modal-title modal-title--err">Código inválido</h2>
      <p class="modal-msg">
        Por favor verifica el código e inténtalo de nuevo.
        <span class="modal-hint-small">
          Asegúrate de ingresarlo tal como aparece en tu certificado de autenticidad.
        </span>
      </p>

      <button class="modal-close-btn" id="cerrarInvalido" type="button">
        Intentar de nuevo
      </button>

    </div>
  </div>


  <script src="js/verificar.js"></script>
</body>
</html>


