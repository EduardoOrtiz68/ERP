<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editor tipo Notion</title>
  <?php
    include '../../../partials/head.php';
  ?>

  <!-- Quill 2 (libre, BSD-3-Clause) -->
  <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Lora:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    /* Tipografías disponibles en el selector */
    notion-editor .ql-font-serif { font-family: 'Lora', Georgia, serif; }
    notion-editor .ql-font-monospace { font-family: 'JetBrains Mono', monospace; }
    notion-editor .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="serif"]::before,
    notion-editor .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="serif"]::before {
      content: 'Serif';
      font-family: 'Lora', Georgia, serif;
    }
    notion-editor .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="monospace"]::before,
    notion-editor .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="monospace"]::before {
      content: 'Código';
      font-family: 'JetBrains Mono', monospace;
    }
    notion-editor .ql-snow .ql-picker.ql-font .ql-picker-label:not([data-value])::before,
    notion-editor .ql-snow .ql-picker.ql-font .ql-picker-item:not([data-value])::before {
      content: 'Inter';
      font-family: 'Inter', sans-serif;
    }

    /* Estética limpia tipo Notion + acentos brand (#007ACC) */
    notion-editor {
      display: block;
      background: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 0.75rem;
      overflow: hidden;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    }
    notion-editor .ql-toolbar.ql-snow {
      border: 0;
      border-bottom: 1px solid #e5e7eb;
      background: #f9fafb;
      padding: 0.5rem 0.75rem;
      font-family: 'Inter', sans-serif;
    }
    notion-editor .ql-container.ql-snow {
      border: 0;
      font-family: 'Inter', sans-serif;
      font-size: 0.95rem;
    }
    notion-editor .ql-editor {
      min-height: 260px;
      max-height: 55vh;
      overflow-y: auto;
      padding: 1.25rem 1.5rem;
      line-height: 1.7;
      color: #1f2937;
    }
    notion-editor .ql-editor.ql-blank::before {
      color: #9ca3af;
      font-style: normal;
      left: 1.5rem;
    }
    notion-editor .ql-editor blockquote {
      border-left: 3px solid #007ACC;
      background: #eff6ff;
      padding: 0.65rem 1rem;
      border-radius: 0 0.5rem 0.5rem 0;
      color: #1e3a5f;
    }
    notion-editor .ql-editor pre.ql-syntax {
      background: #0f172a;
      color: #e2e8f0;
      border-radius: 0.5rem;
      padding: 0.85rem 1rem;
      font-family: 'JetBrains Mono', monospace;
    }
    notion-editor .ql-editor img {
      max-width: 100%;
      border-radius: 0.5rem;
      margin: 0.75rem 0;
      box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
    }
    notion-editor .ql-snow a {
      color: #007ACC;
    }
  </style>
</head>
<body class="bg-gray-100 text-gray-800 antialiased h-screen flex flex-col overflow-hidden">
  <?php
    include '../../../partials/navbar.php';
  ?>

  <main class="flex-1 overflow-y-auto kanban-scroll p-6 md:p-10">
    <form id="doc-form" class="max-w-4xl mx-auto space-y-5">
      <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm space-y-3">
        <input type="text" name="titulo" placeholder="Título de la nota, protocolo o artículo..."
          class="w-full text-2xl font-bold text-gray-900 placeholder-gray-300 focus:outline-none">
        <p class="text-xs text-gray-500">
          Usa la barra superior para apartados (H1–H3), tipografías, listas, checklist, citas, código o insertar imágenes.
        </p>
      </div>

      <notion-editor
        id="editor-nota"
        name="contenido_html"
        placeholder="Escribe '/' mentalmente o usa la barra para empezar..."
        min-height="300">
      </notion-editor>

      <div class="flex items-center justify-end gap-3">
        <button type="button" id="btn-limpiar"
          class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
          Limpiar
        </button>
        <button type="submit"
          class="px-5 py-2 text-sm font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition shadow-sm">
          Guardar contenido
        </button>
      </div>

      <pre id="preview-html" class="hidden bg-gray-900 text-gray-100 text-xs p-4 rounded-xl overflow-x-auto"></pre>
    </form>
  </main>

  <?php
    include '../../../partials/footer.php';
  ?>

  <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
  <script>
    class NotionEditor extends HTMLElement {
      connectedCallback() {
        if (this._initialized) return;
        this._initialized = true;

        const fieldName = this.getAttribute('name') || 'contenido';
        const placeholder = this.getAttribute('placeholder') || 'Escribe aquí...';
        const minHeight = parseInt(this.getAttribute('min-height') || '260', 10);
        const initialHtml = this.innerHTML.trim();

        this.innerHTML = `
          <div data-role="toolbar">
            <span class="ql-formats">
              <select class="ql-font" title="Tipografía">
                <option selected></option>
                <option value="serif"></option>
                <option value="monospace"></option>
              </select>
              <select class="ql-header" title="Apartado">
                <option value="1">Apartado 1</option>
                <option value="2">Apartado 2</option>
                <option value="3">Apartado 3</option>
                <option selected>Texto</option>
              </select>
            </span>
            <span class="ql-formats">
              <button class="ql-bold" title="Negrita"></button>
              <button class="ql-italic" title="Cursiva"></button>
              <button class="ql-underline" title="Subrayado"></button>
              <button class="ql-strike" title="Tachado"></button>
              <select class="ql-color" title="Color de texto"></select>
              <select class="ql-background" title="Resaltado"></select>
            </span>
            <span class="ql-formats">
              <button class="ql-list" value="ordered" title="Lista numerada"></button>
              <button class="ql-list" value="bullet" title="Lista con viñetas"></button>
              <button class="ql-list" value="check" title="Checklist"></button>
            </span>
            <span class="ql-formats">
              <button class="ql-blockquote" title="Cita / Nota"></button>
              <button class="ql-code-block" title="Bloque de código"></button>
              <button class="ql-link" title="Enlace"></button>
              <button class="ql-image" title="Insertar imagen"></button>
            </span>
            <span class="ql-formats">
              <button class="ql-clean" title="Limpiar formato"></button>
            </span>
          </div>
          <div data-role="surface"></div>
          <input type="hidden" name="${fieldName}" data-role="hidden">
        `;

        const toolbarEl = this.querySelector('[data-role="toolbar"]');
        const surfaceEl = this.querySelector('[data-role="surface"]');
        this.hiddenInput = this.querySelector('[data-role="hidden"]');

        const Font = Quill.import('formats/font');
        Font.whitelist = ['serif', 'monospace'];
        Quill.register(Font, true);

        this.quill = new Quill(surfaceEl, {
          theme: 'snow',
          placeholder,
          modules: {
            toolbar: {
              container: toolbarEl,
              handlers: {
                image: () => this._handleImageUpload()
              }
            }
          }
        });

        const editorArea = this.querySelector('.ql-editor');
        if (editorArea && Number.isFinite(minHeight)) {
          editorArea.style.minHeight = `${minHeight}px`;
        }

        if (initialHtml) {
          this.quill.clipboard.dangerouslyPasteHTML(initialHtml);
        }

        this._sync();
        this.quill.on('text-change', () => {
          this._sync();
          this.dispatchEvent(new CustomEvent('change', {
            bubbles: true,
            detail: { html: this.value, text: this.text }
          }));
        });
      }

      _handleImageUpload() {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/*';
        input.onchange = async () => {
          const file = input.files?.[0];
          if (!file) return;

          // Gancho opcional: si defines window.uploadEditorImage(file), úsalo para subir a PHP y devolver URL
          if (typeof window.uploadEditorImage === 'function') {
            const url = await window.uploadEditorImage(file);
            this._insertImageAtCursor(url);
            return;
          }

          const reader = new FileReader();
          reader.onload = () => this._insertImageAtCursor(reader.result);
          reader.readAsDataURL(file);
        };
        input.click();
      }

      _insertImageAtCursor(src) {
        if (!src) return;
        const range = this.quill.getSelection(true);
        this.quill.insertEmbed(range.index, 'image', src, 'user');
        this.quill.setSelection(range.index + 1);
        this._sync();
      }

      _sync() {
        const isEmpty = this.quill.getText().trim().length === 0 && !this.quill.root.querySelector('img');
        this.hiddenInput.value = isEmpty ? '' : this.quill.root.innerHTML;
      }

      get value() {
        return this.hiddenInput.value;
      }

      set value(html) {
        this.quill.clipboard.dangerouslyPasteHTML(html || '');
        this._sync();
      }

      get text() {
        return this.quill.getText().trim();
      }

      clear() {
        this.quill.setText('');
        this._sync();
      }
    }

    if (!customElements.get('notion-editor')) {
      customElements.define('notion-editor', NotionEditor);
    }

    const editor = document.getElementById('editor-nota');
    document.getElementById('btn-limpiar').addEventListener('click', () => editor.clear());

    document.getElementById('doc-form').addEventListener('submit', (e) => {
      e.preventDefault();
      const preview = document.getElementById('preview-html');
      preview.classList.remove('hidden');
      preview.textContent = editor.value || '(vacío)';
      if (typeof showToast === 'function') {
        showToast('success', 'Listo', 'HTML sincronizado para envío a PHP.');
      }
    });
  </script>
</body>
</html>
