
  <style>
    @keyframes popIn {
      from { transform: scale(0.96); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }

    /* Clases globales para cuerpo y footer del popup */
    .body-pop {
      flex: 1 1 0%;
      min-height: 0;
      overflow-y: auto;
      padding: 1rem 1.25rem;
    }
    .body-pop::-webkit-scrollbar { height: 8px; width: 6px; }
    .body-pop::-webkit-scrollbar-track { background: #f1f5f9; }
    .body-pop::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    .body-pop::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

    .footer-pop {
      display: flex;
      flex-direction: column-reverse;
      gap: 0.625rem;
      padding: 0.875rem 1.25rem;
      border-top: 1px solid #e5e7eb;
      background-color: #f9fafb;
      flex-shrink: 0;
    }
    @media (min-width: 640px) {
      .footer-pop {
        flex-direction: row;
        justify-content: flex-end;
      }
    }

    /* Estilos base del Web Component <message-pop> */
    message-pop {
      display: none;
      position: fixed;
      inset: 0;
      z-index: 10000;
      background-color: rgba(17, 24, 39, 0.6);
      backdrop-filter: blur(2px);
      align-items: center;
      justify-content: center;
      padding: 0;
    }
    message-pop.is-open {
      display: flex;
    }
    @media (min-width: 640px) {
      message-pop {
        padding: 1.5rem;
      }
    }

    message-pop .pop-panel {
      background-color: #ffffff;
      width: 100%;
      height: 100dvh;
      border-radius: 0;
      border: 1px solid #e5e7eb;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
      display: flex;
      flex-direction: column;
      overflow: hidden;
      animation: popIn 0.18s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    @media (min-width: 640px) {
      message-pop .pop-panel {
        height: auto;
        max-height: 85vh;
        max-width: 42rem;
        border-radius: 0.75rem;
      }
    }

    message-pop .pop-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 1rem 1.25rem;
      border-bottom: 1px solid #e5e7eb;
      background-color: #ffffff;
      flex-shrink: 0;
    }
    message-pop .pop-title {
      font-size: 1.125rem;
      font-weight: 600;
      color: #111827;
      margin: 0;
    }
    message-pop .pop-close {
      padding: 0.375rem;
      border-radius: 0.5rem;
      color: #9ca3af;
      background: transparent;
      border: 0;
      cursor: pointer;
      transition: background-color 0.15s, color 0.15s;
    }
    message-pop .pop-close:hover {
      color: #374151;
      background-color: #f3f4f6;
    }
  </style>

  <script>
    class MessagePop extends HTMLElement {
      static get observedAttributes() {
        return ['title'];
      }

      connectedCallback() {
        if (this._initialized) return;
        this._initialized = true;

        // Rescatar .body-pop y .footer-pop antes de reestructurar
        const bodyEl = this.querySelector('.body-pop');
        const footerEl = this.querySelector('.footer-pop');
        const titleText = this.getAttribute('title') || this.getAttribute('name') || '';

        const panel = document.createElement('div');
        panel.className = 'pop-panel';

        const header = document.createElement('header');
        header.className = 'pop-header';
        header.innerHTML = `
          <h2 class="pop-title">${this._escape(titleText)}</h2>
          <button type="button" class="pop-close" aria-label="Cerrar popup">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
          </button>
        `;

        panel.appendChild(header);

        if (bodyEl) {
          panel.appendChild(bodyEl);
        } else {
          // Si el usuario no puso .body-pop, envuelve el resto automáticamente
          const fallbackBody = document.createElement('div');
          fallbackBody.className = 'body-pop';
          while (this.firstChild) fallbackBody.appendChild(this.firstChild);
          panel.appendChild(fallbackBody);
        }

        if (footerEl) {
          panel.appendChild(footerEl);
        }

        this.innerHTML = '';
        this.appendChild(panel);
        this.setAttribute('aria-hidden', 'true');

        // Cerrar con la X
        header.querySelector('.pop-close').addEventListener('click', () => this.hide());

        // Cerrar al hacer clic en el fondo oscuro
        this.addEventListener('click', (e) => {
          if (e.target === this) this.hide();
        });

        // Delegación para botones con [data-popup-close]
        this.addEventListener('click', (e) => {
          if (e.target.closest('[data-popup-close]')) this.hide();
        });
      }

      attributeChangedCallback(name, oldValue, newValue) {
        if (!this._initialized || oldValue === newValue) return;
        if (name === 'title') {
          const titleEl = this.querySelector('.pop-title');
          if (titleEl) titleEl.textContent = newValue || '';
        }
      }

      show() {
        this.classList.add('is-open');
        this.setAttribute('aria-hidden', 'false');
        const panel = this.querySelector('.pop-panel');
        if (panel) {
          panel.style.animation = 'none';
          void panel.offsetWidth;
          panel.style.animation = '';
        }
        this.dispatchEvent(new CustomEvent('popup:open', { bubbles: true }));
      }

      hide() {
        this.classList.remove('is-open');
        this.setAttribute('aria-hidden', 'true');
        this.dispatchEvent(new CustomEvent('popup:close', { bubbles: true }));
      }

      toggle(force) {
        const shouldOpen = typeof force === 'boolean' ? force : !this.isOpen;
        if (shouldOpen) this.show();
        else this.hide();
      }

      get isOpen() {
        return this.classList.contains('is-open');
      }

      _escape(str) {
        return String(str)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;');
      }
    }

    if (!customElements.get('message-pop')) {
      customElements.define('message-pop', MessagePop);
    }

    window.openPopup = (id) => document.getElementById(id)?.show();
    window.closePopup = (id) => document.getElementById(id)?.hide();
    window.togglePopup = (id, force) => document.getElementById(id)?.toggle(force);

    document.addEventListener('keydown', (e) => {
      if (e.key !== 'Escape') return;
      const openPops = Array.from(document.querySelectorAll('message-pop.is-open'));
      if (openPops.length) openPops[openPops.length - 1].hide();
    });

    function guardarPopupEjemplo() {
      closePopup('popup-paciente');
      if (typeof showToast === 'function') {
        showToast('success', 'Guardado', 'Datos guardados desde <message-pop>.');
      }
    }
  </script>