<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WhatsApp Input</title>
  <?php
    include '../../../partials/head.php';
  ?>
</head>
<body class="bg-gray-100 text-gray-800 antialiased h-screen flex flex-col overflow-hidden">
  <?php
    include '../../../partials/navbar.php';
  ?>

  <main class="flex-1 overflow-y-auto kanban-scroll p-6 md:p-10">
    <div class="max-w-lg mx-auto bg-white p-6 rounded-xl shadow-sm border border-gray-200 space-y-6">
      <div>
        <h1 class="text-xl font-bold text-gray-900">Etiqueta personalizada &lt;whatsapp-input&gt;</h1>
        <p class="text-sm text-gray-500 mt-1">Selecciona un país para ver su bandera en SVG y su extensión.</p>
      </div>

      <form id="demo-form" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Número de WhatsApp del paciente</label>
          <whatsapp-input
            id="wa-paciente"
            name="whatsapp"
            default-country="MX"
            placeholder="444 123 4567"
            required>
          </whatsapp-input>
        </div>

        <button type="submit"
                class="w-full px-4 py-2.5 bg-brand-500 hover:bg-brand-600 text-white text-sm font-semibold rounded-lg transition shadow-sm">
          Obtener valor completo
        </button>
      </form>

      <div id="resultado" class="hidden p-3 rounded-lg bg-brand-50 border border-brand-100 text-sm text-brand-700 font-mono"></div>
    </div>
  </main>

  <?php
    include '../../../partials/footer.php';
  ?>

  <!-- ======================================================== -->
  <!-- COMPONENTE <whatsapp-input> (Puedes moverlo a tu JS/footer) -->
  <!-- ======================================================== -->
  <script>
    const WA_COUNTRIES = [
      { code: 'MX', name: 'México', dial: '+52', flag: `<svg viewBox="0 0 3 2" class="w-5 h-3.5 rounded-[2px] shadow-xs flex-shrink-0"><rect width="1" height="2" fill="#006847"/><rect width="1" height="2" x="1" fill="#fff"/><rect width="1" height="2" x="2" fill="#CE1126"/><circle cx="1.5" cy="1" r="0.22" fill="#8D5A2B"/></svg>` },
      { code: 'US', name: 'Estados Unidos', dial: '+1', flag: `<svg viewBox="0 0 19 10" class="w-5 h-3.5 rounded-[2px] shadow-xs flex-shrink-0"><rect width="19" height="10" fill="#B22234"/><path d="M0 1.54h19M0 3.08h19M0 4.62h19M0 6.15h19M0 7.69h19M0 9.23h19" stroke="#fff" stroke-width=".77"/><rect width="7.6" height="5.38" fill="#3C3B6E"/></svg>` },
      { code: 'PL', name: 'Polonia', dial: '+48', flag: `<svg viewBox="0 0 8 5" class="w-5 h-3.5 rounded-[2px] shadow-xs border border-gray-200 flex-shrink-0"><rect width="8" height="2.5" fill="#fff"/><rect width="8" height="2.5" y="2.5" fill="#DC143C"/></svg>` },
      { code: 'AR', name: 'Argentina', dial: '+54', flag: `<svg viewBox="0 0 3 2" class="w-5 h-3.5 rounded-[2px] shadow-xs flex-shrink-0"><rect width="3" height="2" fill="#74ACDF"/><rect width="3" height="0.67" y="0.67" fill="#fff"/><circle cx="1.5" cy="1" r="0.2" fill="#F6B40E"/></svg>` },
      { code: 'BO', name: 'Bolivia', dial: '+591', flag: `<svg viewBox="0 0 3 2" class="w-5 h-3.5 rounded-[2px] shadow-xs flex-shrink-0"><rect width="3" height="0.67" fill="#D52B1E"/><rect width="3" height="0.67" y="0.67" fill="#F9E300"/><rect width="3" height="0.67" y="1.33" fill="#007934"/></svg>` },
      { code: 'BR', name: 'Brasil', dial: '+55', flag: `<svg viewBox="0 0 14 10" class="w-5 h-3.5 rounded-[2px] shadow-xs flex-shrink-0"><rect width="14" height="10" fill="#009B3A"/><polygon points="7,1.2 12.6,5 7,8.8 1.4,5" fill="#FEDF00"/><circle cx="7" cy="5" r="2.1" fill="#002776"/></svg>` },
      { code: 'CL', name: 'Chile', dial: '+56', flag: `<svg viewBox="0 0 3 2" class="w-5 h-3.5 rounded-[2px] shadow-xs flex-shrink-0"><rect width="3" height="1" fill="#fff"/><rect width="3" height="1" y="1" fill="#D52B1E"/><rect width="1" height="1" fill="#0039A6"/><circle cx="0.5" cy="0.5" r="0.18" fill="#fff"/></svg>` },
      { code: 'CO', name: 'Colombia', dial: '+57', flag: `<svg viewBox="0 0 3 2" class="w-5 h-3.5 rounded-[2px] shadow-xs flex-shrink-0"><rect width="3" height="1" fill="#FCD116"/><rect width="3" height="0.5" y="1" fill="#003893"/><rect width="3" height="0.5" y="1.5" fill="#CE1126"/></svg>` },
      { code: 'CR', name: 'Costa Rica', dial: '+506', flag: `<svg viewBox="0 0 10 6" class="w-5 h-3.5 rounded-[2px] shadow-xs flex-shrink-0"><rect width="10" height="6" fill="#002B7F"/><rect width="10" height="4" y="1" fill="#fff"/><rect width="10" height="2" y="2" fill="#CE1126"/></svg>` },
      { code: 'CU', name: 'Cuba', dial: '+53', flag: `<svg viewBox="0 0 10 5" class="w-5 h-3.5 rounded-[2px] shadow-xs flex-shrink-0"><rect width="10" height="5" fill="#002A8F"/><rect width="10" height="1" y="1" fill="#fff"/><rect width="10" height="1" y="3" fill="#fff"/><polygon points="0,0 4.3,2.5 0,5" fill="#CF142B"/><circle cx="1.4" cy="2.5" r="0.45" fill="#fff"/></svg>` },
      { code: 'EC', name: 'Ecuador', dial: '+593', flag: `<svg viewBox="0 0 3 2" class="w-5 h-3.5 rounded-[2px] shadow-xs flex-shrink-0"><rect width="3" height="1" fill="#FFD100"/><rect width="3" height="0.5" y="1" fill="#0072CE"/><rect width="3" height="0.5" y="1.5" fill="#EF3340"/><circle cx="1.5" cy="1" r="0.2" fill="#B68A2D"/></svg>` },
      { code: 'SV', name: 'El Salvador', dial: '+503', flag: `<svg viewBox="0 0 3 2" class="w-5 h-3.5 rounded-[2px] shadow-xs flex-shrink-0"><rect width="3" height="2" fill="#0F47AF"/><rect width="3" height="0.67" y="0.67" fill="#fff"/><circle cx="1.5" cy="1" r="0.16" fill="#E3B505"/></svg>` },
      { code: 'GT', name: 'Guatemala', dial: '+502', flag: `<svg viewBox="0 0 3 2" class="w-5 h-3.5 rounded-[2px] shadow-xs flex-shrink-0"><rect width="3" height="2" fill="#4997D0"/><rect width="1" height="2" x="1" fill="#fff"/><circle cx="1.5" cy="1" r="0.18" fill="#6AA84F"/></svg>` },
      { code: 'HN', name: 'Honduras', dial: '+504', flag: `<svg viewBox="0 0 3 2" class="w-5 h-3.5 rounded-[2px] shadow-xs flex-shrink-0"><rect width="3" height="2" fill="#18C3E6"/><rect width="3" height="0.67" y="0.67" fill="#fff"/><circle cx="1.5" cy="1" r="0.08" fill="#18C3E6"/></svg>` },
      { code: 'NI', name: 'Nicaragua', dial: '+505', flag: `<svg viewBox="0 0 3 2" class="w-5 h-3.5 rounded-[2px] shadow-xs flex-shrink-0"><rect width="3" height="2" fill="#0067C6"/><rect width="3" height="0.67" y="0.67" fill="#fff"/><polygon points="1.5,0.84 1.66,1.12 1.34,1.12" fill="#F2C94C"/></svg>` },
      { code: 'PA', name: 'Panamá', dial: '+507', flag: `<svg viewBox="0 0 3 2" class="w-5 h-3.5 rounded-[2px] shadow-xs border border-gray-200 flex-shrink-0"><rect width="3" height="2" fill="#fff"/><rect width="1.5" height="1" x="1.5" fill="#D21034"/><rect width="1.5" height="1" y="1" fill="#005293"/><circle cx="0.75" cy="0.5" r="0.16" fill="#005293"/><circle cx="2.25" cy="1.5" r="0.16" fill="#D21034"/></svg>` },
      { code: 'PY', name: 'Paraguay', dial: '+595', flag: `<svg viewBox="0 0 3 2" class="w-5 h-3.5 rounded-[2px] shadow-xs flex-shrink-0"><rect width="3" height="0.67" fill="#D52B1E"/><rect width="3" height="0.67" y="0.67" fill="#fff"/><rect width="3" height="0.67" y="1.33" fill="#0038A8"/><circle cx="1.5" cy="1" r="0.14" fill="#F9E300"/></svg>` },
      { code: 'PE', name: 'Perú', dial: '+51', flag: `<svg viewBox="0 0 3 2" class="w-5 h-3.5 rounded-[2px] shadow-xs flex-shrink-0"><rect width="1" height="2" fill="#D91023"/><rect width="1" height="2" x="1" fill="#fff"/><rect width="1" height="2" x="2" fill="#D91023"/></svg>` },
      { code: 'PR', name: 'Puerto Rico', dial: '+1', flag: `<svg viewBox="0 0 10 5" class="w-5 h-3.5 rounded-[2px] shadow-xs flex-shrink-0"><rect width="10" height="5" fill="#ED0000"/><rect width="10" height="1" y="1" fill="#fff"/><rect width="10" height="1" y="3" fill="#fff"/><polygon points="0,0 4.3,2.5 0,5" fill="#0050F0"/><circle cx="1.4" cy="2.5" r="0.45" fill="#fff"/></svg>` },
      { code: 'DO', name: 'República Dominicana', dial: '+1', flag: `<svg viewBox="0 0 3 2" class="w-5 h-3.5 rounded-[2px] shadow-xs flex-shrink-0"><rect width="3" height="2" fill="#fff"/><rect width="1.25" height="0.78" fill="#002D62"/><rect width="1.25" height="0.78" x="1.75" fill="#CE1126"/><rect width="1.25" height="0.78" y="1.22" fill="#CE1126"/><rect width="1.25" height="0.78" x="1.75" y="1.22" fill="#002D62"/></svg>` },
      { code: 'UY', name: 'Uruguay', dial: '+598', flag: `<svg viewBox="0 0 9 6" class="w-5 h-3.5 rounded-[2px] shadow-xs border border-gray-200 flex-shrink-0"><rect width="9" height="6" fill="#fff"/><rect width="9" height="0.67" y="0.67" fill="#0038A8"/><rect width="9" height="0.67" y="2" fill="#0038A8"/><rect width="9" height="0.67" y="3.33" fill="#0038A8"/><rect width="9" height="0.67" y="4.67" fill="#0038A8"/><rect width="3" height="3" fill="#fff"/><circle cx="1.5" cy="1.5" r="0.7" fill="#FCD116"/></svg>` },
      { code: 'VE', name: 'Venezuela', dial: '+58', flag: `<svg viewBox="0 0 3 2" class="w-5 h-3.5 rounded-[2px] shadow-xs flex-shrink-0"><rect width="3" height="0.67" fill="#FCE300"/><rect width="3" height="0.67" y="0.67" fill="#0033A0"/><rect width="3" height="0.67" y="1.33" fill="#CF142B"/><path d="M1 1.12 Q1.5 0.78 2 1.12" fill="none" stroke="#fff" stroke-width="0.08" stroke-dasharray="0.08,0.1"/></svg>` },
    ];

    class WhatsAppInput extends HTMLElement {
      connectedCallback() {
        const name = this.getAttribute('name') || 'whatsapp';
        const placeholder = this.getAttribute('placeholder') || 'Número de WhatsApp';
        const defaultCode = (this.getAttribute('default-country') || 'MX').toUpperCase();
        const isRequired = this.hasAttribute('required');

        this.selected = WA_COUNTRIES.find(c => c.code === defaultCode) || WA_COUNTRIES[0];
        this.isOpen = false;

        this.innerHTML = `
          <div class="relative w-full">
            <div class="flex items-stretch rounded-lg border border-gray-300 bg-white focus-within:border-brand-500 focus-within:ring-2 focus-within:ring-brand-500/20 transition shadow-xs">
              <!-- Botón Selector de País -->
              <button type="button" data-role="toggle"
                class="flex items-center gap-2 px-3 py-2.5 border-r border-gray-200 bg-gray-50 hover:bg-gray-100 rounded-l-lg text-sm font-medium text-gray-700 transition focus:outline-none">
                <span data-role="flag">${this.selected.flag}</span>
                <span data-role="dial" class="text-gray-700 tabular-nums">${this.selected.dial}</span>
                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
              </button>

              <!-- Input del teléfono -->
              <input type="tel" data-role="phone" placeholder="${placeholder}" ${isRequired ? 'required' : ''}
                class="flex-1 min-w-0 px-3 py-2.5 text-sm text-gray-900 placeholder-gray-400 bg-transparent rounded-r-lg focus:outline-none" />
            </div>

            <!-- Input oculto para formularios PHP (envía el número con extensión) -->
            <input type="hidden" name="${name}" data-role="hidden" value="${this.selected.dial}" />

            <!-- Menú desplegable -->
            <div data-role="dropdown"
              class="hidden absolute left-0 mt-1.5 w-72 bg-white border border-gray-200 rounded-lg shadow-xl z-50 overflow-hidden">
              <div class="p-2 border-b border-gray-100 bg-gray-50">
                <input type="text" data-role="search" placeholder="Buscar país o lada..."
                  class="w-full px-2.5 py-1.5 text-xs bg-white border border-gray-200 rounded-md focus:outline-none focus:border-brand-500" />
              </div>
              <ul data-role="list" class="max-h-56 overflow-y-auto kanban-scroll py-1"></ul>
            </div>
          </div>
        `;

        this.btnToggle = this.querySelector('[data-role="toggle"]');
        this.flagEl = this.querySelector('[data-role="flag"]');
        this.dialEl = this.querySelector('[data-role="dial"]');
        this.phoneInput = this.querySelector('[data-role="phone"]');
        this.hiddenInput = this.querySelector('[data-role="hidden"]');
        this.dropdown = this.querySelector('[data-role="dropdown"]');
        this.searchInput = this.querySelector('[data-role="search"]');
        this.listEl = this.querySelector('[data-role="list"]');

        this.renderList(WA_COUNTRIES);

        this.btnToggle.addEventListener('click', (e) => {
          e.stopPropagation();
          this.toggle();
        });

        this.searchInput.addEventListener('input', () => {
          const q = this.searchInput.value.toLowerCase().trim();
          const filtered = WA_COUNTRIES.filter(c =>
            c.name.toLowerCase().includes(q) || c.dial.includes(q) || c.code.toLowerCase().includes(q)
          );
          this.renderList(filtered);
        });

        this.phoneInput.addEventListener('input', () => {
          // Solo números y espacios en la vista; solo dígitos en el hidden
          this.phoneInput.value = this.phoneInput.value.replace(/[^\d\s-]/g, '');
          this.syncValue();
        });

        document.addEventListener('click', (e) => {
          if (!this.contains(e.target) && this.isOpen) this.toggle(false);
        });
      }

      renderList(items) {
        this.listEl.innerHTML = items.length
          ? items.map(c => `
              <li>
                <button type="button" data-code="${c.code}"
                  class="w-full flex items-center justify-between px-3 py-2 text-sm hover:bg-brand-50 transition text-left ${c.code === this.selected.code ? 'bg-brand-50 text-brand-700 font-medium' : 'text-gray-700'}">
                  <span class="flex items-center gap-2.5 truncate">
                    ${c.flag}
                    <span class="truncate">${c.name}</span>
                  </span>
                  <span class="text-xs text-gray-500 tabular-nums ml-2">${c.dial}</span>
                </button>
              </li>
            `).join('')
          : `<li class="px-3 py-3 text-xs text-gray-400 text-center">Sin resultados</li>`;

        this.listEl.querySelectorAll('button[data-code]').forEach(btn => {
          btn.addEventListener('click', () => {
            const country = WA_COUNTRIES.find(c => c.code === btn.dataset.code);
            if (country) {
              this.selected = country;
              this.flagEl.innerHTML = country.flag;
              this.dialEl.textContent = country.dial;
              this.syncValue();
              this.toggle(false);
              this.phoneInput.focus();
            }
          });
        });
      }

      toggle(force) {
        this.isOpen = typeof force === 'boolean' ? force : !this.isOpen;
        this.dropdown.classList.toggle('hidden', !this.isOpen);
        if (this.isOpen) {
          this.searchInput.value = '';
          this.renderList(WA_COUNTRIES);
          setTimeout(() => this.searchInput.focus(), 20);
        }
      }

      syncValue() {
        const cleanDigits = this.phoneInput.value.replace(/\D/g, '');
        this.hiddenInput.value = cleanDigits ? `${this.selected.dial}${cleanDigits}` : '';
      }

      get value() {
        return this.hiddenInput.value;
      }

      get countryCode() {
        return this.selected.code;
      }
    }

    if (!customElements.get('whatsapp-input')) {
      customElements.define('whatsapp-input', WhatsAppInput);
    }

    // Demo del formulario
    document.getElementById('demo-form').addEventListener('submit', (e) => {
      e.preventDefault();
      const wa = document.getElementById('wa-paciente');
      const res = document.getElementById('resultado');
      res.classList.remove('hidden');
      res.textContent = `Valor listo para PHP/WhatsApp: ${wa.value} (País: ${wa.countryCode})`;
    });
  </script>
</body>
</html>
