<style>
/* Animaciones suaves para Toasts y Modales */
@keyframes slideInRight {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}
@keyframes fadeOutRight {
    from { transform: translateX(0); opacity: 1; }
    to { transform: translateX(100%); opacity: 0; }
}
@keyframes popIn {
    from { transform: scale(0.95); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}
.toast-enter { animation: slideInRight 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
.toast-exit { animation: fadeOutRight 0.25s ease-in forwards; }
.modal-enter { animation: popIn 0.2s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
</style>


<!-- ========================================== -->
<!-- CONTENEDOR DE TOASTS (Superior Derecho)    -->
<!-- ========================================== -->
<div id="toast-container" class="fixed top-5 right-5 z-[9999] flex flex-col gap-3 w-full max-w-sm pointer-events-none px-4 sm:px-0"></div>

<!-- ========================================== -->
<!-- SISTEMA DE NOTIFICACIONES (JS)             -->
<!-- (Puedes mover este bloque a tu footer.php) -->
<!-- ========================================== -->
<script>
const NotifyConfig = {
    success: {
    border: 'border-emerald-500',
    bgIcon: 'bg-emerald-100',
    textIcon: 'text-emerald-600',
    btn: 'bg-emerald-600 hover:bg-emerald-700 focus:ring-emerald-500',
    icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>`
    },
    error: {
    border: 'border-red-500',
    bgIcon: 'bg-red-100',
    textIcon: 'text-red-600',
    btn: 'bg-red-600 hover:bg-red-700 focus:ring-red-500',
    icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>`
    },
    alert: {
    border: 'border-amber-500',
    bgIcon: 'bg-amber-100',
    textIcon: 'text-amber-600',
    btn: 'bg-amber-500 hover:bg-amber-600 focus:ring-amber-500',
    icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>`
    },
    info: {
    border: 'border-brand-500',
    bgIcon: 'bg-brand-100',
    textIcon: 'text-brand-600',
    btn: 'bg-brand-500 hover:bg-brand-600 focus:ring-brand-500',
    icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`
    },
    question: {
    border: 'border-brand-500',
    bgIcon: 'bg-brand-50',
    textIcon: 'text-brand-500',
    btn: 'bg-brand-500 hover:bg-brand-600 focus:ring-brand-500',
    icon: `<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`
    }
};

/**
 * 1. Toast (Esquina superior derecha)
 * @param {'success'|'error'|'alert'|'info'} type
 * @param {string} title
 * @param {string} message
 * @param {number} duration - milisegundos (default: 4000)
 */
function showToast(type = 'info', title = '', message = '', duration = 4000) {
    let container = document.getElementById('toast-container');
    if (!container) {
    container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'fixed top-5 right-5 z-[9999] flex flex-col gap-3 w-full max-w-sm pointer-events-none px-4 sm:px-0';
    document.body.appendChild(container);
    }

    const cfg = NotifyConfig[type] || NotifyConfig.info;
    const toast = document.createElement('div');
    toast.className = `pointer-events-auto flex items-start gap-3 bg-white border-l-4 ${cfg.border} rounded-lg shadow-lg p-4 ring-1 ring-black/5 toast-enter`;

    toast.innerHTML = `
    <div class="flex-shrink-0 w-8 h-8 rounded-full ${cfg.bgIcon} ${cfg.textIcon} flex items-center justify-center">
        ${cfg.icon}
    </div>
    <div class="flex-1 pt-0.5">
        ${title ? `<h4 class="text-sm font-semibold text-gray-900">${title}</h4>` : ''}
        <p class="text-sm text-gray-600 leading-snug ${title ? 'mt-0.5' : ''}">${message}</p>
    </div>
    <button type="button" class="text-gray-400 hover:text-gray-600 transition p-0.5 rounded-md focus:outline-none">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
    `;

    const closeToast = () => {
    if (toast.classList.contains('toast-exit')) return;
    toast.classList.remove('toast-enter');
    toast.classList.add('toast-exit');
    toast.addEventListener('animationend', () => toast.remove(), { once: true });
    };

    toast.querySelector('button').addEventListener('click', closeToast);
    container.appendChild(toast);

    if (duration > 0) {
    setTimeout(closeToast, duration);
    }
}

/**
 * 2. Modal Centrado (Solo botón Aceptar)
 * @param {'success'|'error'|'alert'|'info'} type
 * @param {string} title
 * @param {string} message
 * @param {string} btnText
 * @returns {Promise<void>}
 */
function showAlert(type = 'info', title = '', message = '', btnText = 'Aceptar') {
    return new Promise((resolve) => {
    const cfg = NotifyConfig[type] || NotifyConfig.info;
    const overlay = document.createElement('div');
    overlay.className = 'fixed inset-0 z-[10000] flex items-center justify-center bg-gray-900/50 backdrop-blur-[2px] p-4';

    overlay.innerHTML = `
        <div class="bg-white rounded-xl shadow-2xl border border-gray-100 w-full max-w-md p-6 text-center modal-enter">
        <div class="mx-auto w-12 h-12 rounded-full ${cfg.bgIcon} ${cfg.textIcon} flex items-center justify-center mb-4">
            ${cfg.icon}
        </div>
        <h3 class="text-lg font-bold text-gray-900">${title}</h3>
        <p class="text-sm text-gray-600 mt-2 leading-relaxed">${message}</p>
        <div class="mt-6">
            <button type="button" id="modal-accept-btn" class="w-full sm:w-auto px-6 py-2.5 text-sm font-semibold text-white rounded-lg ${cfg.btn} focus:outline-none focus:ring-2 focus:ring-offset-2 transition shadow-sm">
            ${btnText}
            </button>
        </div>
        </div>
    `;

    document.body.appendChild(overlay);
    const btn = overlay.querySelector('#modal-accept-btn');
    btn.focus();

    btn.addEventListener('click', () => {
        overlay.remove();
        resolve();
    });
    });
}

/**
 * 3. Modal Question / Confirmación (Espera respuesta del usuario)
 * @param {string} title
 * @param {string} message
 * @param {string} confirmText
 * @param {string} cancelText
 * @returns {Promise<boolean>}
 */
function showConfirm(title = '¿Estás seguro?', message = '', confirmText = 'Aceptar', cancelText = 'Cancelar') {
    return new Promise((resolve) => {
    const cfg = NotifyConfig.question;
    const overlay = document.createElement('div');
    overlay.className = 'fixed inset-0 z-[10000] flex items-center justify-center bg-gray-900/50 backdrop-blur-[2px] p-4';

    overlay.innerHTML = `
        <div class="bg-white rounded-xl shadow-2xl border border-gray-100 w-full max-w-md p-6 text-center modal-enter">
        <div class="mx-auto w-12 h-12 rounded-full ${cfg.bgIcon} ${cfg.textIcon} flex items-center justify-center mb-4">
            ${cfg.icon}
        </div>
        <h3 class="text-lg font-bold text-gray-900">${title}</h3>
        <p class="text-sm text-gray-600 mt-2 leading-relaxed">${message}</p>
        <div class="mt-6 flex flex-col-reverse sm:flex-row justify-center gap-3">
            <button type="button" id="modal-cancel-btn" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-200 transition">
            ${cancelText}
            </button>
            <button type="button" id="modal-confirm-btn" class="px-5 py-2.5 text-sm font-semibold text-white rounded-lg ${cfg.btn} focus:outline-none focus:ring-2 focus:ring-offset-2 transition shadow-sm">
            ${confirmText}
            </button>
        </div>
        </div>
    `;

    document.body.appendChild(overlay);
    const btnConfirm = overlay.querySelector('#modal-confirm-btn');
    const btnCancel = overlay.querySelector('#modal-cancel-btn');
    btnConfirm.focus();

    btnConfirm.addEventListener('click', () => {
        overlay.remove();
        resolve(true);
    });

    btnCancel.addEventListener('click', () => {
        overlay.remove();
        resolve(false);
    });
    });
}

// Ejemplo de uso para showConfirm con async/await
async function probarConfirmacion() {
    const confirmado = await showConfirm(
    '¿Eliminar tarea?',
    'Esta acción no se puede deshacer y la tarjeta se borrará permanentemente.',
    'Sí, eliminar',
    'Cancelar'
    );

    if (confirmado) {
    showToast('success', 'Eliminado', 'El registro fue eliminado correctamente.');
    } else {
    showToast('info', 'Cancelado', 'No se realizó ningún cambio.');
    }
}
</script>
