<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tablero tipo Notion</title>
  <?php
    include '../../../partials/head.php';
  ?>

  <!-- Quill 2 (BSD-3-Clause) para <notion-editor> -->
  <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Lora:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    /* Tipografías y estilos de <notion-editor> */
    notion-editor .ql-font-serif { font-family: 'Lora', Georgia, serif; }
    notion-editor .ql-font-monospace { font-family: 'JetBrains Mono', monospace; }
    notion-editor {
      display: block;
      background: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 0.75rem;
      overflow: hidden;
    }
    notion-editor .ql-toolbar.ql-snow {
      border: 0;
      border-bottom: 1px solid #e5e7eb;
      background: #f9fafb;
      padding: 0.45rem 0.65rem;
    }
    notion-editor .ql-container.ql-snow {
      border: 0;
      font-family: 'Inter', sans-serif;
      font-size: 0.92rem;
    }
    notion-editor .ql-editor {
      min-height: 210px;
      max-height: 45vh;
      overflow-y: auto;
      padding: 1rem 1.25rem;
      line-height: 1.65;
      color: #1f2937;
    }
    notion-editor .ql-editor blockquote {
      border-left: 3px solid #007ACC;
      background: #eff6ff;
      padding: 0.5rem 0.85rem;
      border-radius: 0 0.5rem 0.5rem 0;
      color: #1e3a5f;
    }
    notion-editor .ql-editor img {
      max-width: 100%;
      border-radius: 0.5rem;
      margin: 0.5rem 0;
    }

    /* Fondo degradado sutil inspirado en tu captura */
    .notion-board-bg {
      background: linear-gradient(135deg, #243b55 0%, #3b2f63 48%, #1f4e5f 100%);
    }
    .card-dragging {
      opacity: 0.45;
      transform: scale(0.98);
    }
  </style>
</head>
<body class="bg-gray-100 text-gray-800 antialiased h-screen flex flex-col overflow-hidden">
  <?php
    include '../../../partials/navbar.php';
  ?>

  <main class="flex-1 min-h-0 flex flex-col notion-board-bg overflow-hidden">
    <!-- Barra superior del tablero -->
    <div class="px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 border-b border-white/15 bg-black/15 backdrop-blur-xs shrink-0">
      <div class="flex items-center gap-3">
        <h1 class="text-white font-semibold text-base sm:text-lg tracking-tight">Tablero de Producto · Denty</h1>
        <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-white/15 text-white/90">
          Notion Board
        </span>
      </div>
      <div class="flex items-center gap-2">
        <button type="button" onclick="openCardModal('later')"
          class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-brand-500 hover:bg-brand-600 text-white text-xs sm:text-sm font-medium transition shadow-sm">
          <span>+ Nueva tarjeta</span>
        </button>
        <button type="button" onclick="resetBoard()"
          class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs sm:text-sm font-medium transition">
          Restablecer
        </button>
      </div>
    </div>

    <!-- Columnas del tablero -->
    <div id="board-columns" class="flex-1 min-h-0 overflow-x-auto overflow-y-hidden kanban-scroll p-4 sm:p-6 flex items-start gap-4"></div>
  </main>

  <?php
    include '../../../partials/footer.php';
  ?>

  <!-- Modal para crear / editar tarjeta con <notion-editor> -->
  <div id="card-modal" class="hidden fixed inset-0 z-[10000] bg-gray-950/70 backdrop-blur-[2px] flex items-center justify-center p-0 sm:p-5">
    <div class="bg-white w-full h-dvh sm:h-auto sm:max-h-[90vh] sm:max-w-3xl rounded-none sm:rounded-xl shadow-2xl border border-gray-200 flex flex-col overflow-hidden">
      <header class="flex items-center justify-between px-5 py-3.5 border-b border-gray-200 shrink-0">
        <h2 id="modal-title" class="text-base sm:text-lg font-semibold text-gray-900">Tarjeta</h2>
        <button type="button" onclick="closeCardModal()" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition">
          <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
          </svg>
        </button>
      </header>

      <div class="flex-1 min-h-0 overflow-y-auto kanban-scroll px-5 py-4 space-y-4">
        <input type="hidden" id="card-id">

        <div>
          <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Título</label>
          <input type="text" id="card-title" placeholder="Ej. Historial de seguros facultativos"
            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-brand-500">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Columna</label>
            <select id="card-col" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-brand-500">
              <option value="later">Más tarde</option>
              <option value="today">Hoy</option>
              <option value="progress">En Desarrollo</option>
              <option value="done">Terminados</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Encargado</label>
            <select id="card-assignee" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-brand-500">
              <option value="eduardo">Eduardo Martínez</option>
              <option value="sofia">Sofía Mendoza</option>
              <option value="carlos">Carlos Ruiz</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Etiqueta</label>
            <input type="text" id="card-tag" placeholder="Ej. Backend, ERP, UI"
              class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-brand-500">
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">
            Descripción detallada (Editor tipo Notion)
          </label>
          <notion-editor id="card-editor" name="descripcion_html" min-height="220"></notion-editor>
        </div>
      </div>

      <footer class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-2.5 px-5 py-3.5 border-t border-gray-200 bg-gray-50 shrink-0">
        <button type="button" id="btn-delete-card" onclick="deleteCurrentCard()"
          class="hidden w-full sm:w-auto px-4 py-2 text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition">
          Eliminar
        </button>
        <div class="flex flex-col-reverse sm:flex-row gap-2 sm:ms-auto">
          <button type="button" onclick="closeCardModal()"
            class="w-full sm:w-auto px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition">
            Cancelar
          </button>
          <button type="button" onclick="saveCardModal()"
            class="w-full sm:w-auto px-5 py-2 text-sm font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition shadow-sm">
            Guardar tarjeta
          </button>
        </div>
      </footer>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
  <script>
    const STORAGE_KEY = 'denty_notion_board_v1';

    const COLUMNS = [
      { id: 'later',    title: 'Más tarde',     bg: 'bg-slate-900/85',  border: 'border-slate-700/80',  badge: 'bg-slate-700 text-slate-200' },
      { id: 'today',    title: 'Hoy',           bg: 'bg-amber-950/80',  border: 'border-amber-700/60',  badge: 'bg-amber-500/20 text-amber-200' },
      { id: 'progress', title: 'En Desarrollo', bg: 'bg-indigo-950/85', border: 'border-indigo-700/60', badge: 'bg-indigo-500/25 text-indigo-200' },
      { id: 'done',     title: 'Terminados',    bg: 'bg-emerald-950/80',border: 'border-emerald-700/60',badge: 'bg-emerald-500/25 text-emerald-200' }
    ];

    const TEAM = {
      eduardo: { name: 'Eduardo Martínez', initials: 'EM', color: 'bg-brand-500',   avatar: '' },
      sofia:   { name: 'Sofía Mendoza',    initials: 'SM', color: 'bg-brand-accent', avatar: '' },
      carlos:  { name: 'Carlos Ruiz',      initials: 'CR', color: 'bg-violet-600',  avatar: '' }
    };

    const SEED_CARDS = [
      {
        id: 'c1', col: 'later', tag: 'ERP', assignee: 'eduardo',
        title: 'HISTORIAL de seguros facultativos para no borrarlos y actualizarlos con los nuevos',
        bodyHtml: '<p>Mantener trazabilidad histórica de pólizas sin eliminar registros anteriores.</p><ul><li>Agregar campo <code>vigente</code></li><li>Registrar fecha de renovación</li></ul>'
      },
      {
        id: 'c2', col: 'later', tag: 'Legal', assignee: 'sofia',
        title: 'Aceptar términos y condiciones de firma para documentos administrativos de asistencias',
        bodyHtml: '<p>Solicitar consentimiento explícito antes de timbrar reportes de asistencia.</p>'
      },
      {
        id: 'c3', col: 'progress', tag: 'UI', assignee: 'eduardo',
        title: 'Mostrar notificaciones cuando el servidor responde correctamente o con error',
        bodyHtml: '<p>Conectar respuestas JSON del backend con <code>showToast()</code> y <code>showAlert()</code>.</p>'
      },
      {
        id: 'c4', col: 'done', tag: 'Docs', assignee: 'carlos',
        title: 'Documentar el código y agregar buenos comentarios para facilitar el mantenimiento',
        bodyHtml: '<p>Estandarizar comentarios en controladores PHP y componentes JS.</p>'
      }
    ];

    // Componente <notion-editor>
    class NotionEditor extends HTMLElement {
      connectedCallback() {
        if (this._initialized) return;
        this._initialized = true;
        const placeholder = this.getAttribute('placeholder') || 'Escribe detalles, listas, apartados o pega una imagen...';
        const minHeight = parseInt(this.getAttribute('min-height') || '210', 10);

        this.innerHTML = `
          <div data-role="toolbar">
            <span class="ql-formats">
              <select class="ql-font"><option selected></option><option value="serif"></option><option value="monospace"></option></select>
              <select class="ql-header"><option value="1"></option><option value="2"></option><option value="3"></option><option selected></option></select>
            </span>
            <span class="ql-formats">
              <button class="ql-bold"></button><button class="ql-italic"></button><button class="ql-underline"></button>
              <select class="ql-color"></select><select class="ql-background"></select>
            </span>
            <span class="ql-formats">
              <button class="ql-list" value="ordered"></button><button class="ql-list" value="bullet"></button><button class="ql-list" value="check"></button>
            </span>
            <span class="ql-formats">
              <button class="ql-blockquote"></button><button class="ql-code-block"></button><button class="ql-link"></button><button class="ql-image"></button>
            </span>
          </div>
          <div data-role="surface"></div>
        `;

        const Font = Quill.import('formats/font');
        Font.whitelist = ['serif', 'monospace'];
        Quill.register(Font, true);

        this.quill = new Quill(this.querySelector('[data-role="surface"]'), {
          theme: 'snow',
          placeholder,
          modules: {
            toolbar: {
              container: this.querySelector('[data-role="toolbar"]'),
              handlers: { image: () => this._pickImage() }
            }
          }
        });

        const area = this.querySelector('.ql-editor');
        if (area) area.style.minHeight = `${minHeight}px`;
      }

      _pickImage() {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/*';
        input.onchange = () => {
          const file = input.files?.[0];
          if (!file) return;
          const reader = new FileReader();
          reader.onload = () => {
            const range = this.quill.getSelection(true);
            this.quill.insertEmbed(range.index, 'image', reader.result, 'user');
          };
          reader.readAsDataURL(file);
        };
        input.click();
      }

      get value() {
        const empty = this.quill.getText().trim().length === 0 && !this.quill.root.querySelector('img');
        return empty ? '' : this.quill.root.innerHTML;
      }

      set value(html) {
        this.quill.clipboard.dangerouslyPasteHTML(html || '');
      }
    }
    if (!customElements.get('notion-editor')) customElements.define('notion-editor', NotionEditor);

    let cards = loadCards();

    function loadCards() {
      try {
        const raw = localStorage.getItem(STORAGE_KEY);
        if (raw) return JSON.parse(raw);
      } catch (_) {}
      return structuredClone(SEED_CARDS);
    }

    function saveCards() {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(cards));
    }

    function stripHtml(html) {
      const div = document.createElement('div');
      div.innerHTML = html || '';
      return (div.textContent || '').trim();
    }

    function renderAvatar(assigneeKey) {
      const person = TEAM[assigneeKey] || TEAM.eduardo;
      if (person.avatar) {
        return `<img src="${person.avatar}" alt="${person.name}" title="${person.name}" class="size-6 rounded-full object-cover ring-2 ring-white/20 shrink-0">`;
      }
      return `<span title="${person.name}" class="size-6 rounded-full ${person.color} text-white text-[10px] font-bold inline-flex items-center justify-center ring-2 ring-white/20 shrink-0">${person.initials}</span>`;
    }

    function renderBoard() {
      const board = document.getElementById('board-columns');
      board.innerHTML = '';

      for (const col of COLUMNS) {
        const colCards = cards.filter(c => c.col === col.id);
        const colEl = document.createElement('section');
        colEl.dataset.col = col.id;
        colEl.className = `w-[310px] sm:w-[330px] shrink-0 max-h-full flex flex-col rounded-xl border ${col.bg} ${col.border} text-white shadow-xl overflow-hidden`;

        colEl.innerHTML = `
          <div class="px-3.5 py-3 flex items-center justify-between border-b border-white/10 shrink-0">
            <div class="flex items-center gap-2 min-w-0">
              <h2 class="text-sm font-semibold truncate">${col.title}</h2>
              <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold ${col.badge}">${colCards.length}</span>
            </div>
            <button type="button" onclick="openCardModal('${col.id}')" title="Agregar tarjeta"
              class="p-1 rounded-md text-white/70 hover:text-white hover:bg-white/10 transition">
              <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
            </button>
          </div>

          <div data-dropzone="${col.id}" class="flex-1 min-h-[120px] overflow-y-auto kanban-scroll p-2.5 space-y-2.5"></div>

          <button type="button" onclick="openCardModal('${col.id}')"
            class="px-3.5 py-2.5 text-left text-xs sm:text-sm text-white/75 hover:text-white hover:bg-white/10 border-t border-white/10 transition shrink-0">
            + Añade una tarjeta
          </button>
        `;

        const zone = colEl.querySelector('[data-dropzone]');
        zone.addEventListener('dragover', (e) => {
          e.preventDefault();
          zone.classList.add('drag-over');
        });
        zone.addEventListener('dragleave', () => zone.classList.remove('drag-over'));
        zone.addEventListener('drop', (e) => {
          e.preventDefault();
          zone.classList.remove('drag-over');
          const id = e.dataTransfer.getData('text/plain');
          const card = cards.find(c => c.id === id);
          if (card) {
            card.col = col.id;
            saveCards();
            renderBoard();
          }
        });

        for (const c of colCards) {
          const person = TEAM[c.assignee] || TEAM.eduardo;
          const summary = stripHtml(c.bodyHtml);
          const hasImage = /<img\b/i.test(c.bodyHtml || '');

          const cardEl = document.createElement('article');
          cardEl.draggable = true;
          cardEl.onclick = () => openCardModal(c.col, c.id);
          cardEl.className = 'group cursor-pointer rounded-lg bg-gray-900/90 hover:bg-gray-800 border border-white/10 hover:border-brand-accent/60 p-3 transition shadow-sm space-y-2';

          cardEl.innerHTML = `
            <div class="flex items-start justify-between gap-2">
              <h3 class="text-xs sm:text-sm font-medium text-gray-100 leading-snug">${escapeHtml(c.title)}</h3>
              <span class="opacity-0 group-hover:opacity-100 text-gray-400 transition shrink-0">
                <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m15 5 4 4L9 19H5v-4L15 5z"/></svg>
              </span>
            </div>
            ${summary ? `<p class="text-[11px] text-gray-400 line-clamp-2 leading-relaxed">${escapeHtml(summary)}</p>` : ''}
            <div class="flex items-center justify-between pt-1">
              <div class="flex items-center gap-1.5 flex-wrap">
                ${c.tag ? `<span class="px-2 py-0.5 rounded bg-brand-500/20 text-brand-accent text-[10px] font-medium">${escapeHtml(c.tag)}</span>` : ''}
                ${hasImage ? `<span class="px-1.5 py-0.5 rounded bg-white/10 text-gray-300 text-[10px]">Img</span>` : ''}
              </div>
              <div class="flex items-center gap-1.5">
                <span class="text-[10px] text-gray-400 hidden sm:inline">${person.name.split(' ')[0]}</span>
                ${renderAvatar(c.assignee)}
              </div>
            </div>
          `;

          cardEl.addEventListener('dragstart', (e) => {
            e.dataTransfer.setData('text/plain', c.id);
            cardEl.classList.add('card-dragging');
          });
          cardEl.addEventListener('dragend', () => cardEl.classList.remove('card-dragging'));

          zone.appendChild(cardEl);
        }

        board.appendChild(colEl);
      }
    }

    function openCardModal(colId = 'later', cardId = null) {
      const modal = document.getElementById('card-modal');
      const editor = document.getElementById('card-editor');
      const btnDel = document.getElementById('btn-delete-card');

      modal.classList.remove('hidden');

      if (cardId) {
        const card = cards.find(c => c.id === cardId);
        if (!card) return;
        document.getElementById('modal-title').textContent = 'Editar tarjeta';
        document.getElementById('card-id').value = card.id;
        document.getElementById('card-title').value = card.title;
        document.getElementById('card-col').value = card.col;
        document.getElementById('card-assignee').value = card.assignee || 'eduardo';
        document.getElementById('card-tag').value = card.tag || '';
        editor.value = card.bodyHtml || '';
        btnDel.classList.remove('hidden');
      } else {
        document.getElementById('modal-title').textContent = 'Nueva tarjeta';
        document.getElementById('card-id').value = '';
        document.getElementById('card-title').value = '';
        document.getElementById('card-col').value = colId;
        document.getElementById('card-assignee').value = 'eduardo';
        document.getElementById('card-tag').value = '';
        editor.value = '';
        btnDel.classList.add('hidden');
      }
    }

    function closeCardModal() {
      document.getElementById('card-modal').classList.add('hidden');
    }

    function saveCardModal() {
      const id = document.getElementById('card-id').value;
      const title = document.getElementById('card-title').value.trim();
      if (!title) {
        if (typeof showToast === 'function') showToast('alert', 'Falta título', 'Escribe un título para la tarjeta.');
        return;
      }

      const payload = {
        id: id || 'c_' + Date.now(),
        col: document.getElementById('card-col').value,
        assignee: document.getElementById('card-assignee').value,
        tag: document.getElementById('card-tag').value.trim(),
        title,
        bodyHtml: document.getElementById('card-editor').value
      };

      if (id) {
        cards = cards.map(c => c.id === id ? payload : c);
      } else {
        cards.push(payload);
      }

      saveCards();
      renderBoard();
      closeCardModal();
      if (typeof showToast === 'function') showToast('success', 'Tablero actualizado', 'La tarjeta se guardó correctamente.');
    }

    function deleteCurrentCard() {
      const id = document.getElementById('card-id').value;
      if (!id) return;
      cards = cards.filter(c => c.id !== id);
      saveCards();
      renderBoard();
      closeCardModal();
      if (typeof showToast === 'function') showToast('info', 'Eliminada', 'La tarjeta fue eliminada.');
    }

    function resetBoard() {
      cards = structuredClone(SEED_CARDS);
      saveCards();
      renderBoard();
    }

    function escapeHtml(str) {
      return String(str)
        .replace(/&/g, '&amp;').replace(/</g, '&lt;')
        .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    renderBoard();
  </script>
</body>
</html>
