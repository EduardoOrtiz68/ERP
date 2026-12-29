<!-- Navbar Superior -->
<header class="bg-white border-b border-gray-200 z-50 shrink-0">
<div class="max-w-full mx-auto px-4 sm:px-6 py-2 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3">
    <button type="button" id="open-sidebar-btn" aria-label="Abrir menú"
        class="p-1.5 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-brand-500 transition focus:outline-none">
        <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    <a href="#" class="font-bold text-base tracking-tight whitespace-nowrap me-2">
        <span class="text-brand-500">Clini</span><span class="text-brand-accent">.Online</span>
    </a>

    <nav class="hidden lg:flex items-center gap-1 text-sm">
        <a href="#" class="px-2.5 py-1.5 rounded-md text-gray-600 hover:bg-gray-50 hover:text-gray-900">Agenda</a>
        <a href="#" class="px-2.5 py-1.5 rounded-md text-gray-600 hover:bg-gray-50 hover:text-gray-900">CRM</a>
        <a href="#" class="px-2.5 py-1.5 rounded-md text-gray-600 hover:bg-gray-50 hover:text-gray-900">Presupuestos</a>
        <a href="#" class="px-2.5 py-1.5 rounded-md bg-brand-50 text-brand-600 font-medium">Ventas</a>
        <a href="#" class="px-2.5 py-1.5 rounded-md text-gray-600 hover:bg-gray-50 hover:text-gray-900">Blogs</a>
    </nav>
    </div>

    <!-- Buscador -->
    <div class="relative flex-1 max-w-md z-50">
    <div class="relative">
        <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3">
        <svg class="size-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
        </svg>
        </div>
        <input type="text" id="patient-search-input" placeholder="Buscar lead, clínica o teléfono..."
        class="py-1.5 ps-9 pe-3 block w-full bg-gray-50 border border-gray-200 rounded-md text-sm focus:bg-white focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition">
    </div>
    </div>

    <div class="flex items-center gap-3">
    <div class="size-7 rounded-full bg-brand-500 text-white text-xs font-semibold flex items-center justify-center">EM</div>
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
        <span class="text-brand-500">Clini</span><span class="text-brand-accent">.Online</span>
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
    <nav class="space-y-0.5 text-sm">
        <a href="#" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
        <svg class="size-4 text-gray-400 group-hover:text-brand-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
        <span class="font-medium">Agenda</span>
        </a>
        <a href="#" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
        <svg class="size-4 text-gray-400 group-hover:text-brand-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        <span class="font-medium">Clientes</span>
        </a>
        <a href="#" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
        <svg class="size-4 text-gray-400 group-hover:text-brand-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8"/></svg>
        <span class="font-medium">CRM</span>
        </a>
        <a href="#" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
        <svg class="size-4 text-gray-400 group-hover:text-brand-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8"/></svg>
        <span class="font-medium">Mapa</span>
        </a>
        <a href="#" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
        <svg class="size-4 text-gray-400 group-hover:text-brand-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8"/></svg>
        <span class="font-medium">Presupuestos</span>
        </a>
        <a href="#" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
        <svg class="size-4 text-gray-400 group-hover:text-brand-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8"/></svg>
        <span class="font-medium">Tablero</span>
        </a>
        <a href="#" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
        <svg class="size-4 text-gray-400 group-hover:text-brand-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect width="6" height="4" x="9" y="3" rx="1"/></svg>
        <span class="font-medium">Blogs</span>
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

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        closeSidebar();
        closeNewLeadModal();
      }
    });
</script>