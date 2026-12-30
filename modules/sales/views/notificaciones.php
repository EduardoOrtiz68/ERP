<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notificaciones</title>
  <?php
    include '../../../partials/head.php';
  ?>
</head>
<body class="bg-gray-100 text-gray-800 antialiased h-screen flex flex-col overflow-hidden">
  <?php
    include '../../../partials/navbar.php';
  ?>

  <!-- Contenedor principal de prueba -->
  <main class="flex-1 overflow-y-auto kanban-scroll p-6 md:p-10">
    <div class="max-w-4xl mx-auto space-y-8">
      
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Sistema de Notificaciones</h1>
        <p class="text-gray-500 text-sm mt-1">Haz clic en los botones para probar los diferentes estilos.</p>
      </div>

      <!-- Sección 1: Toasts (Esquina superior derecha) -->
      <section class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">1. Notificaciones Flotantes (Toast)</h2>
        <div class="flex flex-wrap gap-3">
          <button onclick="showToast('success', '¡Éxito!', 'Los cambios se guardaron correctamente.')" 
                  class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition shadow-sm">
            Success
          </button>
          <button onclick="showToast('error', 'Error', 'No se pudo conectar con el servidor.')" 
                  class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition shadow-sm">
            Error
          </button>
          <button onclick="showToast('alert', 'Atención', 'Tu sesión expirará en 5 minutos.')" 
                  class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium rounded-lg transition shadow-sm">
            Alert
          </button>
          <button onclick="showToast('info', 'Información', 'Hay una nueva actualización disponible.')" 
                  class="px-4 py-2 bg-brand-500 hover:bg-brand-600 text-white text-sm font-medium rounded-lg transition shadow-sm">
            Info
          </button>
        </div>
      </section>

      <!-- Sección 2: Modales Centrados (Requieren Aceptar) -->
      <section class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">2. Notificaciones Centradas (Modal)</h2>
        <div class="flex flex-wrap gap-3">
          <button onclick="showAlert('success', '¡Operación completada!', 'El documento ha sido exportado exitosamente.')" 
                  class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition shadow-sm">
            Modal Success
          </button>
          <button onclick="showAlert('error', 'Ocurrió un problema', 'No tienes permisos suficientes para realizar esta acción.')" 
                  class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition shadow-sm">
            Modal Error
          </button>
          <button onclick="showAlert('alert', 'Advertencia importante', 'Algunos campos opcionales quedaron vacíos.')" 
                  class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium rounded-lg transition shadow-sm">
            Modal Alert
          </button>
          <button onclick="showAlert('info', 'Acerca del proceso', 'La sincronización automática se ejecuta cada 10 minutos.')" 
                  class="px-4 py-2 bg-brand-500 hover:bg-brand-600 text-white text-sm font-medium rounded-lg transition shadow-sm">
            Modal Info
          </button>
        </div>
      </section>

      <!-- Sección 3: Question / Confirmación (Promesa) -->
      <section class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">3. Pregunta de Confirmación (Async/Await)</h2>
        <button onclick="probarConfirmacion()" 
                class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium rounded-lg transition shadow-sm">
          Probar Confirmación (Eliminar registro)
        </button>
      </section>

    </div>
  </main>

  <?php
    include '../../../partials/footer.php';
  ?>
</body>
</html>
