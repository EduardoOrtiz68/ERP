<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Popups / Modales</title>
  <?php
    include '../../../partials/head.php';
  ?>
</head>
<body class="bg-gray-100 text-gray-800 antialiased h-screen flex flex-col overflow-hidden">
  <?php
    include '../../../partials/navbar.php';
  ?>
  <main class="flex-1 overflow-y-auto kanban-scroll p-6 md:p-10">
    <div class="max-w-3xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-gray-200 space-y-4">
      <h1 class="text-xl font-bold text-gray-900">Etiqueta &lt;slide-panel&gt;</h1>
      <p class="text-sm text-gray-500">
        En celular ocupa el <strong>100%</strong>; en escritorio usa el porcentaje de <code>size</code> (ej. <code>50</code>) y sale desde <code>left</code> o <code>right</code>.
      </p>

      <div class="flex flex-wrap gap-3 pt-2">
        <button type="button"  onclick="openPanel('panel-derecho')"
                class="px-4 py-2 bg-brand-500 hover:bg-brand-600 text-white text-sm font-medium rounded-lg transition shadow-sm">
          Abrir Derecha (50%)
        </button>

        <button type="button" onclick="document.getElementById('panel-izquierdo').show()"
                class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium rounded-lg transition shadow-sm">
          Abrir Izquierda (35%) con getElementById()
        </button>
      </div>
    </div>
  </main>
  <!-- Panel Derecho (50%) -->
  <slide-panel id="panel-derecho" title="Detalle del paciente" size="50" direction="right">
    <div class="body-panel space-y-3">
      <p class="text-sm text-gray-600">
        Contenido con scroll vertical dentro de <code>.body-panel</code>.
      </p>
      <div class="p-3.5 rounded-lg bg-gray-50 border border-gray-200 text-sm">Historial 1</div>
      <div class="p-3.5 rounded-lg bg-gray-50 border border-gray-200 text-sm">Historial 2</div>
      <div class="p-3.5 rounded-lg bg-gray-50 border border-gray-200 text-sm">Historial 3</div>
      <div class="p-3.5 rounded-lg bg-gray-50 border border-gray-200 text-sm">Historial 4</div>
      <div class="p-3.5 rounded-lg bg-gray-50 border border-gray-200 text-sm">Historial 5</div>
      <div class="p-3.5 rounded-lg bg-gray-50 border border-gray-200 text-sm">Historial 6</div>
    </div>

    <div class="footer-panel">
      <button type="button" data-panel-close
              class="w-full sm:w-auto px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition">
        Cancelar
      </button>
      <button type="button" onclick="guardarPanelEjemplo('panel-derecho')"
              class="w-full sm:w-auto px-4 py-2 text-sm font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition shadow-sm">
        Guardar
      </button>
    </div>
  </slide-panel>

  <!-- Panel Izquierdo (35%) -->
  <slide-panel id="panel-izquierdo" title="Filtros rápidos" size="35" direction="left">
    <div class="body-panel space-y-4">
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Buscar</label>
        <input type="text" placeholder="Nombre o folio..."
               class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-brand-500">
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Estado</label>
        <select class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-brand-500">
          <option>Todos</option>
          <option>Activos</option>
          <option>Pendientes</option>
        </select>
      </div>
    </div>

    <div class="footer-panel">
      <button type="button" data-panel-close
              class="w-full sm:w-auto px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition">
        Cerrar
      </button>
      <button type="button" onclick="closePanel('panel-izquierdo')"
              class="w-full sm:w-auto px-4 py-2 text-sm font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition shadow-sm">
        Aplicar
      </button>
    </div>
  </slide-panel>

  <?php
    include '../../../partials/footer.php';
  ?>
</body>
</html>
