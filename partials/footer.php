<!-- partials/footer.php -->
<footer class="bg-gray-900 text-gray-300 border-t border-gray-800 flex-shrink-0">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
      
      <!-- Logo y filosofía de denty.cloud -->
      <div class="flex flex-col sm:flex-row sm:items-center gap-4 max-w-2xl">
        <a href="https://denty.cloud" target="_blank" rel="noopener noreferrer" class="flex-shrink-0 inline-flex items-center">
          <img
            src="https://denty.cloud/img/logo-white.webp"
            alt="denty.cloud"
            class="h-7 w-auto object-contain"
          >
        </a>
        <p class="text-xs sm:text-sm text-gray-400 leading-relaxed sm:border-l sm:border-gray-700 sm:pl-4">
          Desarollamos tecnologia para ayudar a las clinicas a mejorar la salud de cientos de personas.
        </p>
      </div>

      <!-- Enlaces rápidos y créditos -->
      <div class="flex flex-wrap items-center justify-between sm:justify-end gap-x-6 gap-y-2 text-xs text-gray-400">
        <a href="https://denty.cloud" target="_blank" rel="noopener noreferrer" class="hover:text-brand-accent transition">
          denty.cloud
        </a>
        <span class="text-gray-600">•</span>
        <span>© <?php echo date('Y'); ?> denty.cloud. Todos los derechos reservados.</span>
      </div>

    </div>
  </div>
</footer>

<?php
include '../../../partials/notifications.php';
include '../../../partials/pop.php';
include '../../../partials/panel.php';
?>