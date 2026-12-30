<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Popups / Modales</title>
  <?php
    include '../../../partials/head.php';
  ?>
  <style>
    @keyframes popIn {
      from { transform: scale(0.96); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }
    .popup-panel-enter {
      animation: popIn 0.18s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
  </style>
</head>
<body class="bg-gray-100 text-gray-800 antialiased h-screen flex flex-col overflow-hidden">
  <?php
    include '../../../partials/navbar.php';
  ?>

  <main class="flex-1 overflow-y-auto kanban-scroll p-6 md:p-10">
    <div class="max-w-3xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-gray-200 space-y-4">
      <h1 class="text-xl font-bold text-gray-900">Sistema de Popups Adaptables</h1>
      <p class="text-sm text-gray-500">
        En móvil ocupa pantalla completa con botones pegados abajo; en escritorio se centra sobre fondo oscuro opaco.
      </p>

      <div class="flex flex-wrap gap-3 pt-2">
        <button type="button" onclick="openPopup('popup-paciente')"
                class="px-4 py-2 bg-brand-500 hover:bg-brand-600 text-white text-sm font-medium rounded-lg transition shadow-sm">
          Abrir por ID (openPopup)
        </button>

        <button type="button" onclick="document.getElementById('popup-paciente').show()"
                class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium rounded-lg transition shadow-sm">
          Abrir por elemento (.show())
        </button>
      </div>
    </div>
  </main>

  <!-- ======================================================== -->
  <!-- EJEMPLO DE POPUP                                         -->
  <!-- ======================================================== -->
    <message-pop id="popup-paciente" title="Detalle del paciente">
    <div class="body-pop">
        <!-- Todo tu contenido con scroll automático -->
    </div>

    <div class="footer-pop">
        <button type="button"
                data-popup-close
                class="w-full sm:w-auto px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition">
          Cancelar
        </button>
        <button type="button"
                onclick="guardarPopupEjemplo()"
                class="w-full sm:w-auto px-4 py-2 text-sm font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition shadow-sm">
          Guardar cambios
        </button>
    </div>
    </message-pop>

  <?php
    include '../../../partials/footer.php';
  ?>
</body>
</html>
