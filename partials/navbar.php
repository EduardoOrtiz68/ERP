<style>
.nav-item {
  position: relative;
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.5rem 0.75rem;
  border-radius: 0.5rem;
  font-size: 0.875rem;
  font-weight: 500;
  color: #4b5563;
  transition: background-color 0.15s ease, color 0.15s ease, transform 0.15s ease;
}
.nav-item:hover {
  background-color: #f9fafb;
  color: #111827;
}
.nav-item:active {
  transform: scale(0.99);
}
.nav-item svg {
  width: 1rem;
  height: 1rem;
  color: #9ca3af;
  flex-shrink: 0;
  transition: color 0.15s ease, transform 0.15s ease;
}
.nav-item:hover svg {
  color: #007ACC;
  transform: translateX(2px);
}
.nav-item.is-active {
  background-color: #eff6ff;
  color: #0062A3;
  font-weight: 600;
}
.nav-item.is-active svg {
  color: #007ACC;
}
.nav-item.is-active::before {
  content: "";
  position: absolute;
  left: 0;
  top: 0.375rem;
  bottom: 0.375rem;
  width: 0.25rem;
  border-radius: 0 9999px 9999px 0;
  background-color: #007ACC;
}

</style>

<!-- Navbar Superior -->
<!-- Navbar Superior -->
<header class="bg-white border-b border-gray-200 z-50 shrink-0">
  <div class="max-w-full mx-auto px-4 sm:px-6 py-2 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 shrink-0">
      <button type="button" id="open-sidebar-btn" aria-label="Abrir menú"
        class="p-1.5 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-brand-500 transition focus:outline-none">
        <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>

      <a href="#" class="font-bold text-base tracking-tight whitespace-nowrap me-2">
        <span class="text-brand-500">Denty</span><span class="text-brand-accent">.ERP</span>
      </a>

      <nav class="hidden lg:flex items-center gap-1 text-sm">
        <a href="#" class="px-2.5 py-1.5 rounded-md text-gray-600 hover:bg-gray-50 hover:text-gray-900">Agenda</a>
        <a href="#" class="px-2.5 py-1.5 rounded-md text-gray-600 hover:bg-gray-50 hover:text-gray-900">CRM</a>
        <a href="#" class="px-2.5 py-1.5 rounded-md text-gray-600 hover:bg-gray-50 hover:text-gray-900">Presupuestos</a>
        <a href="#" class="px-2.5 py-1.5 rounded-md bg-brand-50 text-brand-600 font-medium">Ventas</a>
        <a href="#" class="px-2.5 py-1.5 rounded-md text-gray-600 hover:bg-gray-50 hover:text-gray-900">Blogs</a>
      </nav>
    </div>

    <!-- Buscador + Botón Agregar + (pegados a la derecha con margen cómodo) -->
    <div class="flex items-center gap-2.5 flex-1 justify-end mr-1 sm:mr-3 z-50">
      <div class="relative w-full max-w-xs sm:max-w-sm md:max-w-md">
        <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3">
          <svg class="size-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
          </svg>
        </div>
        <input type="text" id="patient-search-input" placeholder="Buscar lead, clínica o teléfono..."
          class="py-1.5 ps-9 pe-3 block w-full bg-gray-50 border border-gray-200 rounded-md text-sm focus:bg-white focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition">
      </div>

      <!-- Dropdown Agregar + -->
      <div class="relative shrink-0" id="add-menu-wrapper">
        <button type="button" id="add-menu-btn" aria-expanded="false" aria-haspopup="true"
          class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-brand-500 hover:bg-brand-600 text-white text-sm font-medium shadow-xs transition focus:outline-none focus:ring-2 focus:ring-brand-500/30 whitespace-nowrap">
          <span>Agregar</span>
          <span class="font-bold leading-none">+</span>
          <svg id="add-menu-chevron" class="size-3.5 text-white/80 transition-transform duration-200 ease-out" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7"/>
          </svg>
        </button>

        <div id="add-menu-dropdown" role="menu"
          class="hidden absolute right-0 mt-1.5 w-48 bg-white border border-gray-200 rounded-lg shadow-xl py-1 z-[60]">
          <button type="button" role="menuitem" data-quick-add="cita"
            class="w-full flex items-center gap-2.5 px-3.5 py-2 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-700 transition text-left">
            <svg class="size-4 text-brand-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
            </svg>
            <span>Cita</span>
          </button>

          <button type="button" role="menuitem" data-quick-add="venta"
            class="w-full flex items-center gap-2.5 px-3.5 py-2 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-700 transition text-left">
            <svg class="size-4 text-brand-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-8 2a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/>
            </svg>
            <span>Venta</span>
          </button>

          <button type="button" role="menuitem" data-quick-add="paciente"
            class="w-full flex items-center gap-2.5 px-3.5 py-2 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-700 transition text-left">
            <svg class="size-4 text-brand-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/>
            </svg>
            <span>Paciente</span>
          </button>

          <div class="my-1 border-t border-gray-100"></div>

          <button type="button" role="menuitem" data-quick-add="receta"
            class="w-full flex items-center gap-2.5 px-3.5 py-2 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-700 transition text-left">
            <svg class="size-4 text-brand-accent shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M12 12v6M9 15h6"/>
            </svg>
            <span>Receta</span>
          </button>

          <button type="button" role="menuitem" data-quick-add="tratamiento"
            class="w-full flex items-center gap-2.5 px-3.5 py-2 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-700 transition text-left">
            <svg class="size-4 text-brand-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect width="6" height="4" x="9" y="3" rx="1"/><path d="m9 14 2 2 4-4"/>
            </svg>
            <span>Tratamiento</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- Menú Lateral Izquierdo -->
<aside id="sidebar-menu" class="fixed top-0 start-0 h-full w-[270px] bg-white border-e border-gray-200 shadow-2xl z-[70] transform -translate-x-full transition-transform duration-300 ease-in-out flex flex-col">
  <div class="h-14 px-5 border-b border-gray-100 flex items-center justify-between">
    <a href="#" class="flex items-center gap-2">
      <div class="size-7 rounded-lg bg-gradient-to-br from-brand-500 to-brand-accent flex items-center justify-center text-white font-bold text-xs shadow-sm">
        C
      </div>
      <span class="font-bold text-lg tracking-tight">
        <span class="text-brand-500">Denty</span><span class="text-brand-accent">.ERP</span>
      </span>
    </a>
    <button type="button" id="close-sidebar-btn" aria-label="Cerrar menú"
      class="size-8 inline-flex items-center justify-center rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition">
      <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
      </svg>
    </button>
  </div>

  <div class="flex-1 overflow-y-auto px-3 py-4 space-y-6">
    <div>
      <div class="px-3 mb-2 text-[10px] font-semibold text-gray-400 uppercase tracking-widest">Gestión Clínica</div>
        <nav class="space-y-1 text-sm" aria-label="Navegación principal">
        <!-- Ejemplo de item ACTIVO -->
        <a href="#" aria-current="page"
            class="group relative flex items-center gap-3 px-3 py-2 rounded-lg bg-brand-50 text-brand-600 font-semibold transition-all duration-150 active:scale-[0.99] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40">
            <span class="absolute start-0 top-1.5 bottom-1.5 w-1 rounded-r-full bg-brand-500"></span>
            <svg class="size-4 text-brand-500 shrink-0 transition-transform duration-150 group-hover:scale-105" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
            </svg>
            <span class="truncate">Agenda</span>
        </a>

        <a href="#"
            class="group flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-all duration-150 active:scale-[0.99] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/30">
            <svg class="size-4 text-gray-400 shrink-0 transition-all duration-150 group-hover:text-brand-500 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
            </svg>
            <span class="font-medium truncate">Clientes</span>
        </a>

        <a href="#"
            class="group flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-all duration-150 active:scale-[0.99] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/30">
            <svg class="size-4 text-gray-400 shrink-0 transition-all duration-150 group-hover:text-brand-500 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>
            </svg>
            <span class="font-medium truncate">CRM</span>
        </a>

        <a href="#"
            class="group flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-all duration-150 active:scale-[0.99] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/30">
            <svg class="size-4 text-gray-400 shrink-0 transition-all duration-150 group-hover:text-brand-500 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
            </svg>
            <span class="font-medium truncate">Mapa</span>
        </a>

        <a href="#"
            class="group flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-all duration-150 active:scale-[0.99] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/30">
            <svg class="size-4 text-gray-400 shrink-0 transition-all duration-150 group-hover:text-brand-500 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8"/>
            </svg>
            <span class="font-medium truncate">Presupuestos</span>
        </a>

        <a href="#"
            class="group flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-all duration-150 active:scale-[0.99] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/30">
            <svg class="size-4 text-gray-400 shrink-0 transition-all duration-150 group-hover:text-brand-500 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>
            </svg>
            <span class="font-medium truncate">Tablero</span>
        </a>

        <a href="#"
            class="group flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-all duration-150 active:scale-[0.99] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/30">
            <svg class="size-4 text-gray-400 shrink-0 transition-all duration-150 group-hover:text-brand-500 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect width="6" height="4" x="9" y="3" rx="1"/>
            </svg>
            <span class="font-medium truncate">Blogs</span>
        </a>
        </nav>

    </div>

    <div>
      <div class="px-3 mb-2 text-[10px] font-semibold text-gray-400 uppercase tracking-widest">Sistema y Seguridad</div>
      <nav class="space-y-0.5 text-sm">
        <a href="#" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
          <svg class="size-4 text-gray-400 group-hover:text-brand-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          <span class="font-medium">Roles y permisos</span>
        </a>
        <a href="#" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
          <svg class="size-4 text-gray-400 group-hover:text-brand-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 1 0-16 0"/></svg>
          <span class="font-medium">Usuarios</span>
        </a>
      </nav>
    </div>
  </div>

  <div class="p-3 border-t border-gray-100 bg-gray-50/70">
    <div class="flex items-center gap-3 px-2 py-1.5">
      <div class="size-8 rounded-full bg-brand-500 text-white text-xs font-semibold flex items-center justify-center shrink-0">EM</div>
      <div class="min-w-0 flex-1">
        <p class="text-xs font-semibold text-gray-900 truncate">Eduardo Martínez</p>
        <p class="text-[11px] text-gray-500 truncate">Administrador</p>
      </div>
    </div>
  </div>
</aside>

<!-- Backdrop oscuro para el buscador -->
<div id="search-backdrop" class="hidden fixed inset-0 bg-gray-900/50 backdrop-blur-[1px] z-40 transition-opacity duration-200"></div>

<!-- Backdrop oscuro para el menú lateral izquierdo -->
<div id="sidebar-backdrop" class="hidden fixed inset-0 bg-gray-900/40 backdrop-blur-[2px] z-[60] transition-opacity duration-300 opacity-0"></div>

<script>
  // --- Menú Lateral Izquierdo ---
  const sidebar = document.getElementById('sidebar-menu');
  const sidebarBackdrop = document.getElementById('sidebar-backdrop');
  document.getElementById('open-sidebar-btn').addEventListener('click', () => {
    sidebarBackdrop.classList.remove('hidden');
    void sidebarBackdrop.offsetWidth;
    sidebarBackdrop.classList.remove('opacity-0');
    sidebar.classList.remove('-translate-x-full');
  });
  function closeSidebar() {
    sidebar.classList.add('-translate-x-full');
    sidebarBackdrop.classList.add('opacity-0');
    setTimeout(() => sidebarBackdrop.classList.add('hidden'), 300);
  }
  document.getElementById('close-sidebar-btn').addEventListener('click', closeSidebar);
  sidebarBackdrop.addEventListener('click', closeSidebar);

  // --- Dropdown Agregar + ---
  // --- Dropdown Agregar + ---
  const addMenuWrapper = document.getElementById('add-menu-wrapper');
  const addMenuBtn = document.getElementById('add-menu-btn');
  const addMenuChevron = document.getElementById('add-menu-chevron');
  const addMenuDropdown = document.getElementById('add-menu-dropdown');

  function toggleAddMenu(force) {
    const isOpen = typeof force === 'boolean' ? force : addMenuDropdown.classList.contains('hidden');
    addMenuDropdown.classList.toggle('hidden', !isOpen);
    addMenuBtn.setAttribute('aria-expanded', String(isOpen));
    addMenuChevron.classList.toggle('rotate-180', isOpen);
  }

  addMenuBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    toggleAddMenu();
  });

  document.addEventListener('click', (e) => {
    if (!addMenuWrapper.contains(e.target)) {
      toggleAddMenu(false);
    }
  });

  addMenuDropdown.querySelectorAll('[data-quick-add]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const action = btn.dataset.quickAdd;
      toggleAddMenu(false);

      const targets = {
        cita: 'panel-nueva-cita',
        venta: 'popup-nueva-venta',
        paciente: 'panel-nuevo-paciente',
        receta: 'popup-nueva-receta',
        tratamiento: 'panel-nuevo-tratamiento'
      };

      const targetId = targets[action];
      if (targetId && document.getElementById(targetId)) {
        if (typeof openPanel === 'function' && targetId.startsWith('panel-')) {
          openPanel(targetId);
        } else if (typeof openPopup === 'function') {
          openPopup(targetId);
        }
      }

      document.dispatchEvent(new CustomEvent('denty:quick-add', { detail: { action } }));
    });
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      toggleAddMenu(false);
    }
  });
</script>
