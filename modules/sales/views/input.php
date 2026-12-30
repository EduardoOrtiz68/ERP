<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WhatsApp Input</title>
  <?php
    include '../../../partials/head.php';
  ?>
</head>
<body class="bg-gray-100 text-gray-800 antialiased h-screen flex flex-col overflow-hidden">
  <?php
    include '../../../partials/navbar.php';
  ?>

  <main class="flex-1 overflow-y-auto kanban-scroll p-6 md:p-10">
    <div class="max-w-lg mx-auto bg-white p-6 rounded-xl shadow-sm border border-gray-200 space-y-6">
      <div>
        <h1 class="text-xl font-bold text-gray-900">Etiqueta personalizada &lt;whatsapp-input&gt;</h1>
        <p class="text-sm text-gray-500 mt-1">Selecciona un país para ver su bandera en SVG y su extensión.</p>
      </div>

      <form id="demo-form" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Número de WhatsApp del paciente</label>
          <whatsapp-input
            id="wa-paciente"
            name="whatsapp"
            default-country="MX"
            placeholder="444 123 4567"
            required>
          </whatsapp-input>
        </div>

        <button type="submit"
                class="w-full px-4 py-2.5 bg-brand-500 hover:bg-brand-600 text-white text-sm font-semibold rounded-lg transition shadow-sm">
          Obtener valor completo
        </button>
      </form>

      <div id="resultado" class="hidden p-3 rounded-lg bg-brand-50 border border-brand-100 text-sm text-brand-700 font-mono"></div>
    </div>
  </main>

  <?php
    include '../../../partials/footer.php';
  ?>

  <!-- ======================================================== -->
  <!-- COMPONENTE <whatsapp-input> (Puedes moverlo a tu JS/footer) -->
  <!-- ======================================================== -->
  <script>

  </script>
</body>
</html>
