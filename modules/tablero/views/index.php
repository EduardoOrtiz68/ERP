<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tablero de Desarrollo - Clini.Online</title>
  <?php
  include '../../../partials/head.php';
  ?>
  <style>
    /* Fondo lindo y minimalista: degradado sutil + cuadrícula de puntos */
    .board-bg {
      background-color: #f8fafc;
      background-image: 
        radial-gradient(at 0% 0%, rgba(14, 165, 233, 0.14) 0px, transparent 50%),
        radial-gradient(at 100% 0%, rgba(0, 122, 204, 0.12) 0px, transparent 50%),
        radial-gradient(at 50% 100%, rgba(99, 102, 241, 0.08) 0px, transparent 50%),
        radial-gradient(#cbd5e1 1px, transparent 1px);
      background-size: 100% 100%, 100% 100%, 100% 100%, 24px 24px;
    }

    /* Scrollbar refinado para el tablero */
    .kanban-scroll::-webkit-scrollbar { height: 8px; width: 6px; }
    .kanban-scroll::-webkit-scrollbar-track { background: transparent; }
    .kanban-scroll::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.5); border-radius: 9999px; }
    .kanban-scroll::-webkit-scrollbar-thumb:hover { background: rgba(100, 116, 139, 0.7); }

    /* Efecto al arrastrar una tarjeta sobre una columna */
    .drag-over {
      background-color: rgba(239, 246, 255, 0.85) !important;
      border: 1.5px dashed #007ACC !important;
    }
    .dragging {
      opacity: 0.55;
      transform: rotate(1.5deg) scale(1.02);
    }
  </style>
</head>
<body class="bg-gray-100 text-gray-800 antialiased h-screen flex flex-col overflow-hidden">
  <?php
  include '../../../partials/navbar.php';
  ?>

  <!-- Sub-barra de acciones -->
  <div class="bg-white/90 backdrop-blur-md border-b border-gray-200 px-4 sm:px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 shrink-0 z-10">
    <div class="flex items-center gap-3">
      <div class="flex items-center gap-2">
        <span class="size-2.5 rounded-full bg-brand-500 ring-4 ring-brand-50"></span>
        <h1 class="text-sm font-semibold text-gray-900">Tablero de Desarrollo</h1>
      </div>
      <button type="button" onclick="openTaskModal()"
        class="py-1.5 px-3 inline-flex items-center gap-x-1.5 text-xs font-semibold rounded-md bg-brand-500 text-white hover:bg-brand-600 transition shadow-sm cursor-pointer">
        <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
        Nueva Tarea
      </button>
    </div>

    <div class="flex items-center gap-4 text-xs text-gray-500">
      <span class="hidden md:inline">Arrastra las tarjetas entre columnas para actualizar el estado</span>
      <span class="hidden md:inline-block h-4 w-px bg-gray-200"></span>
      <div class="flex items-center gap-2">
        <span class="font-medium text-gray-700" id="total-tasks">Total: 0 tareas</span>
      </div>
    </div>
  </div>

  <!-- Contenedor principal del tablero -->
  <main class="flex-1 board-bg overflow-x-auto overflow-y-hidden kanban-scroll p-4 sm:p-5">
    <div id="board-columns" class="flex items-start gap-4 h-full w-max">
      <!-- Las columnas se generan dinámicamente con JS -->
    </div>
  </main>

  <!-- Modal para Crear / Editar Tarea -->
  <div id="task-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
    <div class="bg-white rounded-xl border border-gray-200 shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
      <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between">
        <h2 id="modal-title" class="text-sm font-semibold text-gray-900">Nueva Tarea</h2>
        <button type="button" onclick="closeTaskModal()" class="text-gray-400 hover:text-gray-600 p-1 rounded-md hover:bg-gray-100 transition">
          <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>

      <form id="task-form" class="p-5 space-y-4">
        <input type="hidden" id="task-id">

        <div>
          <label class="block text-xs font-medium text-gray-700 mb-1">Título</label>
          <input type="text" id="task-title" required placeholder="Ej. Conectar módulo de recetas con PDF"
            class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition">
        </div>

        <div>
          <label class="block text-xs font-medium text-gray-700 mb-1">Descripción (opcional)</label>
          <textarea id="task-desc" rows="3" placeholder="Detalles técnicos, endpoints o notas..."
            class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition resize-none"></textarea>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Etapa</label>
            <select id="task-column"
              class="w-full px-2.5 py-2 text-xs rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
              <!-- Opciones dinámicas -->
            </select>
          </div>
          <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Prioridad</label>
            <select id="task-priority"
              class="w-full px-2.5 py-2 text-xs rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
              <option value="baja">Baja</option>
              <option value="media" selected>Media</option>
              <option value="alta">Alta</option>
              <option value="urgente">Urgente</option>
            </select>
          </div>
        </div>

        <div>
          <label class="block text-xs font-medium text-gray-700 mb-1">Etiqueta / Módulo</label>
          <input type="text" id="task-tag" placeholder="Ej. Backend, UI, SQL, API"
            class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition">
        </div>

        <div class="pt-2 flex items-center justify-between gap-2">
          <button type="button" id="delete-task-btn" onclick="deleteCurrentTask()"
            class="hidden py-1.5 px-3 text-xs font-medium text-red-600 hover:bg-red-50 rounded-md transition">
            Eliminar
          </button>
          <div class="flex items-center gap-2 ml-auto">
            <button type="button" onclick="closeTaskModal()"
              class="py-1.5 px-3 text-xs font-medium text-gray-600 hover:bg-gray-100 rounded-md transition">
              Cancelar
            </button>
            <button type="submit"
              class="py-1.5 px-4 text-xs font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-md shadow-sm transition">
              Guardar
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <script>
    // Definición de las 7 etapas con colores minimalistas y distintos
    const COLUMNS = [
      { id: 'ideas',        title: 'Ideas',         dot: 'bg-purple-500',  badge: 'bg-purple-100 text-purple-700',  border: 'border-t-purple-500' },
      { id: 'planeacion',   title: 'Planeación',    dot: 'bg-indigo-500',  badge: 'bg-indigo-100 text-indigo-700',  border: 'border-t-indigo-500' },
      { id: 'este_mes',     title: 'Este mes',      dot: 'bg-sky-500',     badge: 'bg-sky-100 text-sky-700',        border: 'border-t-sky-500' },
      { id: 'esta_semana',  title: 'Esta semana',   dot: 'bg-amber-500',   badge: 'bg-amber-100 text-amber-700',    border: 'border-t-amber-500' },
      { id: 'en_desarrollo',title: 'En desarrollo', dot: 'bg-brand-500',   badge: 'bg-blue-100 text-brand-700',     border: 'border-t-brand-500' },
      { id: 'terminado',    title: 'Terminado',     dot: 'bg-teal-500',    badge: 'bg-teal-100 text-teal-700',      border: 'border-t-teal-500' },
      { id: 'en_produccion',title: 'En producción', dot: 'bg-emerald-500', badge: 'bg-emerald-100 text-emerald-700',border: 'border-t-emerald-500' }
    ];

    const PRIORITY_STYLES = {
      baja:    { label: 'Baja',    class: 'bg-slate-100 text-slate-600' },
      media:   { label: 'Media',   class: 'bg-blue-50 text-brand-600' },
      alta:    { label: 'Alta',    class: 'bg-amber-50 text-amber-700' },
      urgente: { label: 'Urgente', class: 'bg-rose-50 text-rose-700' }
    };

    const STORAGE_KEY = 'dev_kanban_tasks_v1';

    // Datos iniciales de ejemplo si localStorage está vacío
    let tasks = JSON.parse(localStorage.getItem(STORAGE_KEY)) || [
      { id: 't1', title: 'Exportar recetas médicas a PDF', desc: 'Incluir logo de la clínica, firma y datos del paciente.', column: 'ideas', priority: 'media', tag: 'Recetas' },
      { id: 't2', title: 'Optimizar consultas de Agenda', desc: 'Agregar índices para acelerar carga semanal.', column: 'planeacion', priority: 'alta', tag: 'SQL' },
      { id: 't3', title: 'Módulo de roles y permisos', desc: 'Definir matriz de acceso por usuario.', column: 'en_desarrollo', priority: 'urgente', tag: 'Seguridad' },
      { id: 't4', title: 'Diseño responsive de la barra superior', desc: 'Ajustar menú móvil y buscador global.', column: 'en_produccion', priority: 'baja', tag: 'UI' }
    ];

    let draggedTaskId = null;

    function saveTasks() {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(tasks));
    }

    function renderBoard() {
      const container = document.getElementById('board-columns');
      const selectCol = document.getElementById('task-column');
      
      container.innerHTML = '';
      selectCol.innerHTML = COLUMNS.map(c => `<option value="${c.id}">${c.title}</option>`).join('');

      COLUMNS.forEach(col => {
        const colTasks = tasks.filter(t => t.column === col.id);

        const colEl = document.createElement('section');
        colEl.className = `w-[290px] shrink-0 max-h-full flex flex-col rounded-xl bg-white/75 backdrop-blur-md border border-gray-200/80 border-t-4 ${col.border} shadow-sm transition-colors`;
        colEl.dataset.column = col.id;

        // Eventos Drag & Drop de la columna
        colEl.addEventListener('dragover', e => {
          e.preventDefault();
          colEl.classList.add('drag-over');
        });
        colEl.addEventListener('dragleave', () => colEl.classList.remove('drag-over'));
        colEl.addEventListener('drop', e => {
          e.preventDefault();
          colEl.classList.remove('drag-over');
          if (!draggedTaskId) return;
          const task = tasks.find(t => t.id === draggedTaskId);
          if (task && task.column !== col.id) {
            task.column = col.id;
            saveTasks();
            renderBoard();
          }
        });

        // Header de la columna
        colEl.innerHTML = `
          <div class="px-3.5 py-2.5 flex items-center justify-between border-b border-gray-100 shrink-0">
            <div class="flex items-center gap-2">
              <span class="size-2 rounded-full ${col.dot}"></span>
              <h2 class="text-xs font-semibold text-gray-800 tracking-tight">${col.title}</h2>
              <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded-full ${col.badge}">${colTasks.length}</span>
            </div>
            <button type="button" onclick="openTaskModal('${col.id}')" title="Añadir tarea en ${col.title}"
              class="text-gray-400 hover:text-brand-500 hover:bg-brand-50 p-1 rounded-md transition cursor-pointer">
              <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
            </button>
          </div>
          <div class="p-2.5 space-y-2.5 overflow-y-auto kanban-scroll flex-1" id="col-list-${col.id}"></div>
        `;

        const listEl = colEl.querySelector(`#col-list-${col.id}`);

        if (colTasks.length === 0) {
          listEl.innerHTML = `
            <div class="text-center py-6 px-3 border border-dashed border-gray-200 rounded-lg text-[11px] text-gray-400">
              Sin tareas aquí
            </div>
          `;
        } else {
          colTasks.forEach(task => {
            const p = PRIORITY_STYLES[task.priority] || PRIORITY_STYLES.media;
            const card = document.createElement('article');
            card.draggable = true;
            card.className = 'group bg-white p-3 rounded-lg border border-gray-200/90 shadow-xs hover:border-brand-500/50 hover:shadow-md transition-all cursor-grab active:cursor-grabbing';

            card.addEventListener('dragstart', () => {
              draggedTaskId = task.id;
              setTimeout(() => card.classList.add('dragging'), 0);
            });
            card.addEventListener('dragend', () => {
              draggedTaskId = null;
              card.classList.remove('dragging');
            });
            card.addEventListener('click', () => editTask(task.id));

            card.innerHTML = `
              <div class="flex items-start justify-between gap-2 mb-1.5">
                <span class="px-1.5 py-0.5 text-[10px] font-medium rounded ${p.class}">${p.label}</span>
                ${task.tag ? `<span class="px-1.5 py-0.5 text-[10px] font-medium rounded bg-gray-100 text-gray-600 truncate max-w-[110px]">${escapeHtml(task.tag)}</span>` : ''}
              </div>
              <h3 class="text-xs font-semibold text-gray-900 leading-snug mb-1">${escapeHtml(task.title)}</h3>
              ${task.desc ? `<p class="text-[11px] text-gray-500 line-clamp-2 leading-relaxed">${escapeHtml(task.desc)}</p>` : ''}
            `;

            listEl.appendChild(card);
          });
        }

        container.appendChild(colEl);
      });

      document.getElementById('total-tasks').textContent = `Total: ${tasks.length} ${tasks.length === 1 ? 'tarea' : 'tareas'}`;
    }

    function openTaskModal(defaultColumn = 'ideas') {
      document.getElementById('modal-title').textContent = 'Nueva Tarea';
      document.getElementById('task-id').value = '';
      document.getElementById('task-title').value = '';
      document.getElementById('task-desc').value = '';
      document.getElementById('task-column').value = defaultColumn;
      document.getElementById('task-priority').value = 'media';
      document.getElementById('task-tag').value = '';
      document.getElementById('delete-task-btn').classList.add('hidden');

      const modal = document.getElementById('task-modal');
      modal.classList.remove('hidden');
      modal.classList.add('flex');
      document.getElementById('task-title').focus();
    }

    function editTask(id) {
      const task = tasks.find(t => t.id === id);
      if (!task) return;

      document.getElementById('modal-title').textContent = 'Editar Tarea';
      document.getElementById('task-id').value = task.id;
      document.getElementById('task-title').value = task.title;
      document.getElementById('task-desc').value = task.desc || '';
      document.getElementById('task-column').value = task.column;
      document.getElementById('task-priority').value = task.priority;
      document.getElementById('task-tag').value = task.tag || '';
      document.getElementById('delete-task-btn').classList.remove('hidden');

      const modal = document.getElementById('task-modal');
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function closeTaskModal() {
      const modal = document.getElementById('task-modal');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    function deleteCurrentTask() {
      const id = document.getElementById('task-id').value;
      if (!id) return;
      tasks = tasks.filter(t => t.id !== id);
      saveTasks();
      renderBoard();
      closeTaskModal();
    }

    document.getElementById('task-form').addEventListener('submit', e => {
      e.preventDefault();
      const id = document.getElementById('task-id').value;
      const data = {
        title: document.getElementById('task-title').value.trim(),
        desc: document.getElementById('task-desc').value.trim(),
        column: document.getElementById('task-column').value,
        priority: document.getElementById('task-priority').value,
        tag: document.getElementById('task-tag').value.trim()
      };

      if (id) {
        const idx = tasks.findIndex(t => t.id === id);
        if (idx !== -1) tasks[idx] = { ...tasks[idx], ...data };
      } else {
        tasks.push({ id: 't_' + Date.now(), ...data });
      }

      saveTasks();
      renderBoard();
      closeTaskModal();
    });

    function escapeHtml(text) {
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML;
    }

    // Cerrar modal con Escape o clic fuera
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeTaskModal(); });
    document.getElementById('task-modal').addEventListener('click', e => {
      if (e.target === e.currentTarget) closeTaskModal();
    });

    renderBoard();
  </script>
</body>
</html>
