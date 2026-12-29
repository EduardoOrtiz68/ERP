<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ventas</title>
    <?php
    include '../../../partials/head.php';
    ?>
</head>
<body class="bg-gray-100 text-gray-800 antialiased h-screen flex flex-col overflow-hidden">
<?php
include '../../../partials/navbar.php';
?>
<!-- Sub-barra de acciones -->
<div class="bg-white border-b border-gray-200 px-4 sm:px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 shrink-0">
    <div class="flex items-center gap-3">
        <h1 class="text-sm font-semibold text-gray-900">Pipeline Comercial</h1>
        <button type="button" onclick="openNewLeadModal()"
        class="py-1.5 px-3 inline-flex items-center gap-x-1.5 text-xs font-semibold rounded-md bg-brand-500 text-white hover:bg-brand-600 transition shadow-sm">
        <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
        Nuevo Lead
        </button>
    </div>

    <div class="flex items-center gap-4 text-xs text-gray-500">
        <span>Arrastra las tarjetas entre columnas para cambiar de etapa</span>
        <span class="hidden sm:inline-block h-4 w-px bg-gray-200"></span>
        <span class="font-medium text-gray-700" id="total-pipeline">Pipeline total: $0</span>
    </div>
</div>



</body>
</html>
