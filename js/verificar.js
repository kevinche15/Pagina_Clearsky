/**
 * ============================================================
 * CLEAR SKY® — Lógica de Verificación
 * Archivo: js/verificar.js
 *
 * Responsabilidades:
 *   1. Enviar el código a api/verificar.php vía fetch (POST)
 *   2. Mostrar modal de éxito o error según la respuesta
 *   3. Cuenta regresiva de 5 segundos + barra de progreso
 *   4. Redirigir automáticamente a brochure.php
 * ============================================================
 */

(function () {
  'use strict';

  /* ── Referencias al DOM ─────────────────────────────────── */
  const input        = document.getElementById('codigoInput');
  const btnVerificar = document.getElementById('verificarBtn');
  const btnText      = btnVerificar.querySelector('.btn-text');
  const btnSpinner   = btnVerificar.querySelector('.btn-spinner');

  const modalValido   = document.getElementById('modalValido');
  const modalInvalido = document.getElementById('modalInvalido');
  const cuentaNum     = document.getElementById('cuentaNum');
  const countdownBar  = document.getElementById('countdownBar');
  const btnCerrar     = document.getElementById('cerrarInvalido');

  /* Tiempo antes de redirigir (milisegundos) */
  const REDIRECT_DELAY = 3000;

  let countdownTimer = null;

  /* ── Eventos ────────────────────────────────────────────── */

  // Verificar al presionar el botón
  btnVerificar.addEventListener('click', handleVerificar);

  // Verificar al presionar Enter dentro del input
  input.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') handleVerificar();
  });

  // Limpiar estado de error cuando el usuario empieza a escribir
  input.addEventListener('input', function () {
    input.classList.remove('input--error');
  });

  // Cerrar modal de error con el botón
  btnCerrar.addEventListener('click', cerrarError);

  // Cerrar modal de error al tocar el fondo oscuro
  modalInvalido.addEventListener('click', function (e) {
    if (e.target === modalInvalido) cerrarError();
  });

  /* ── Función principal ──────────────────────────────────── */

  /**
   * Lee el input, hace la petición a la API y gestiona
   * la respuesta mostrando el modal correcto.
   */
  async function handleVerificar() {
    const codigo = input.value.trim().toUpperCase();

    // Validación mínima en el cliente
    if (codigo === '') {
      input.focus();
      input.classList.add('input--error');
      return;
    }

    setLoading(true);

    try {
      const res = await fetch('api/verificar.php', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify({ codigo: codigo })
      });

      if (!res.ok) throw new Error('Error HTTP ' + res.status);

      const datos = await res.json();

      if (datos.valido === true) {
        mostrarExito();
      } else {
        mostrarError();
      }

    } catch (err) {
      console.error('[CLEAR SKY] Error al verificar:', err);
      mostrarError();
    } finally {
      setLoading(false);
    }
  }

  /* ── Modal éxito ────────────────────────────────────────── */

  /**
   * Muestra el modal de éxito y lanza la cuenta regresiva
   * de 5 segundos con barra de progreso animada.
   */
  function mostrarExito() {
    modalValido.hidden = false;

    // Iniciar barra de progreso (colapsa de 100% → 0% en 5 s)
    // Se usa setTimeout para que el navegador pinte primero el 100%
    requestAnimationFrame(function () {
      requestAnimationFrame(function () {
        countdownBar.style.width = '0%';
      });
    });

    let segundosRestantes = Math.round(REDIRECT_DELAY / 1000);
    cuentaNum.textContent = segundosRestantes;

    countdownTimer = setInterval(function () {
      segundosRestantes--;
      cuentaNum.textContent = segundosRestantes;

      if (segundosRestantes <= 0) {
        clearInterval(countdownTimer);
        window.location.href = 'brochure.php';
      }
    }, 1000);
  }

  /* ── Modal error ────────────────────────────────────────── */

  /** Muestra el modal de código inválido. */
  function mostrarError() {
    input.classList.add('input--error');
    modalInvalido.hidden = false;
  }

  /** Cierra el modal de error y resetea el input. */
  function cerrarError() {
    modalInvalido.hidden = true;
    input.value = '';
    input.classList.remove('input--error');
    input.focus();
  }

  /* ── Estado de carga ────────────────────────────────────── */

  /**
   * Alterna el botón entre estado normal y estado de carga.
   * @param {boolean} loading
   */
  function setLoading(loading) {
    btnVerificar.disabled = loading;
    btnText.hidden        = loading;
    btnSpinner.hidden     = !loading;
  }

})();
