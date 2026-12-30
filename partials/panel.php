<style>
@keyframes popIn {
    from { transform: scale(0.96); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}
.popup-panel-enter {
    animation: popIn 0.18s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

/* Clases globales para cuerpo y footer del panel */
.body-panel {
    flex: 1 1 0%;
    min-height: 0;
    overflow-y: auto;
    padding: 1rem 1.25rem;
}
.body-panel::-webkit-scrollbar { height: 8px; width: 6px; }
.body-panel::-webkit-scrollbar-track { background: #f1f5f9; }
.body-panel::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
.body-panel::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

.footer-panel {
    display: flex;
    flex-direction: column-reverse;
    gap: 0.625rem;
    padding: 0.875rem 1.25rem;
    border-top: 1px solid #e5e7eb;
    background-color: #f9fafb;
    flex-shrink: 0;
}
@media (min-width: 640px) {
    .footer-panel {
    flex-direction: row;
    justify-content: flex-end;
    }
}

/* Overlay oscuro opaco */
slide-panel {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 10000;
    background-color: rgba(17, 24, 39, 0.6);
    backdrop-filter: blur(2px);
    justify-content: flex-end;
}
slide-panel[direction="left"] {
    justify-content: flex-start;
}
slide-panel.is-open {
    display: flex;
}

/* Contenedor deslizante */
slide-panel .panel-drawer {
    --panel-size: 50%;
    width: 100%;
    max-width: 100vw;
    height: 100dvh;
    background-color: #ffffff;
    border-left: 1px solid #e5e7eb;
    box-shadow: -20px 0 40px -15px rgba(0, 0, 0, 0.25);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    transform: translateX(100%);
    transition: transform 0.26s cubic-bezier(0.16, 1, 0.3, 1);
}

slide-panel[direction="left"] .panel-drawer {
    border-left: 0;
    border-right: 1px solid #e5e7eb;
    box-shadow: 20px 0 40px -15px rgba(0, 0, 0, 0.25);
    transform: translateX(-100%);
}

/* En pantallas medianas/grandes respeta el % configurado (por defecto 100% en móvil) */
@media (min-width: 768px) {
    slide-panel .panel-drawer {
    width: var(--panel-size);
    }
}

slide-panel.is-open .panel-drawer {
    transform: translateX(0);
}

slide-panel .panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid #e5e7eb;
    background-color: #ffffff;
    flex-shrink: 0;
}
slide-panel .panel-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: #111827;
    margin: 0;
}
slide-panel .panel-close {
    padding: 0.375rem;
    border-radius: 0.5rem;
    color: #9ca3af;
    background: transparent;
    border: 0;
    cursor: pointer;
    transition: background-color 0.15s, color 0.15s;
}
slide-panel .panel-close:hover {
    color: #374151;
    background-color: #f3f4f6;
}
</style>

<script>
class SlidePanel extends HTMLElement {
    static get observedAttributes() {
    return ['title', 'size', 'direction'];
    }

    connectedCallback() {
    if (this._initialized) return;
    this._initialized = true;

    const bodyEl = this.querySelector('.body-panel');
    const footerEl = this.querySelector('.footer-panel');
    const titleText = this.getAttribute('title') || '';

    const drawer = document.createElement('div');
    drawer.className = 'panel-drawer';

    const header = document.createElement('header');
    header.className = 'panel-header';
    header.innerHTML = `
        <h2 class="panel-title">${this._escape(titleText)}</h2>
        <button type="button" class="panel-close" aria-label="Cerrar panel">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        </button>
    `;

    drawer.appendChild(header);

    if (bodyEl) {
        drawer.appendChild(bodyEl);
    } else {
        const fallbackBody = document.createElement('div');
        fallbackBody.className = 'body-panel';
        while (this.firstChild) fallbackBody.appendChild(this.firstChild);
        drawer.appendChild(fallbackBody);
    }

    if (footerEl) {
        drawer.appendChild(footerEl);
    }

    this.innerHTML = '';
    this.appendChild(drawer);
    this.drawer = drawer;

    this._applyDirection();
    this._applySize();
    this.setAttribute('aria-hidden', 'true');

    header.querySelector('.panel-close').addEventListener('click', () => this.hide());

    this.addEventListener('click', (e) => {
        if (e.target === this) this.hide();
    });

    this.addEventListener('click', (e) => {
        if (e.target.closest('[data-panel-close]')) this.hide();
    });
    }

    attributeChangedCallback(name, oldValue, newValue) {
    if (!this._initialized || oldValue === newValue) return;
    if (name === 'title') {
        const el = this.querySelector('.panel-title');
        if (el) el.textContent = newValue || '';
    }
    if (name === 'size') this._applySize();
    if (name === 'direction') this._applyDirection();
    }

    _applyDirection() {
    const dir = (this.getAttribute('direction') || 'right').toLowerCase() === 'left' ? 'left' : 'right';
    this.setAttribute('direction', dir);
    }

    _applySize() {
    const raw = parseFloat(this.getAttribute('size'));
    const pct = Number.isFinite(raw) ? Math.min(100, Math.max(15, raw)) : 50;
    if (this.drawer) {
        this.drawer.style.setProperty('--panel-size', `${pct}%`);
    }
    }

    show() {
    this._applyDirection();
    this._applySize();
    this.classList.add('is-open');
    this.setAttribute('aria-hidden', 'false');
    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
        this.classList.add('is-visible');
        });
    });
    this.dispatchEvent(new CustomEvent('panel:open', { bubbles: true }));
    }

    hide() {
    this.classList.remove('is-visible');
    this.setAttribute('aria-hidden', 'true');
    const drawer = this.drawer;
    const finish = () => {
        if (!this.classList.contains('is-visible')) {
        this.classList.remove('is-open');
        }
    };
    if (drawer) {
        drawer.addEventListener('transitionend', finish, { once: true });
        setTimeout(finish, 320);
    } else {
        finish();
    }
    this.dispatchEvent(new CustomEvent('panel:close', { bubbles: true }));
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

// Ajuste del CSS para disparar la transición de entrada limpiamente
const panelAnimStyle = document.createElement('style');
panelAnimStyle.textContent = `
    slide-panel.is-open .panel-drawer { transform: translateX(100%); }
    slide-panel[direction="left"].is-open .panel-drawer { transform: translateX(-100%); }
    slide-panel.is-open.is-visible .panel-drawer,
    slide-panel[direction="left"].is-open.is-visible .panel-drawer { transform: translateX(0); }
`;
document.head.appendChild(panelAnimStyle);

if (!customElements.get('slide-panel')) {
    customElements.define('slide-panel', SlidePanel);
}

window.openPanel = (id) => document.getElementById(id)?.show();
window.closePanel = (id) => document.getElementById(id)?.hide();
window.togglePanel = (id, force) => document.getElementById(id)?.toggle(force);

document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    const openPanels = Array.from(document.querySelectorAll('slide-panel.is-open'));
    if (openPanels.length) openPanels[openPanels.length - 1].hide();
});


</script>