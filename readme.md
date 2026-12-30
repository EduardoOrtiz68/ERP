================================================================================================================================================================================================================================================================================================================================================================================
=========================================BASE DE DATOS====================================
=============USUARIOS=============
DEPARTAMENTO 
-id
-nombre 
-color 
-gerente (sera el id de un usuario)

USUSARIOS
-id
-url foto perfil
-username
-nombre completo
-departamento (puede ser null)

=============TABLERO=============
ETIQUETAS:
-id 
-Nombre 
-Color 

TABLERO
-id
-Nombre del proyecto
-Wallpaper (url puede ser null)

MIEMBROS
-id
-user id
-tablero id

ETAPA:
-id
-id tablero
-orden (ej. 1,2,3,4 etc)
-Nombre 
-color SW

TARREAS:
-id
-Nombre
-contendio (sera contendio json con una libreria de editor de texto)
-encargado (user_id)
-etiqueta (puede ser null)


=============CLIENTE=============
ETIQUETA CLIENTE
-id
-Nombre 
-Color 

Cliente
-id
-probabilidad de cierre 0-5 estrellas. 
-Nombre contacto
-Nombre de la clinica
-Whatsapp de la clinica
-email 
-ingresos esperados 
-paquete seleccionado.


-user_id (el encargado de hacer su venta puede ser null)
-fecha de creacion 

-instagram link
-facebook link
-whatsapp 2

-Notas (esto sera un json para poder editarlo agregandole un editor de texto e informacion)

-Es una sucursal? verdadero o false
-Licencias a vender (1,2,3,4,etc.)


-direccion
-cordenadas (para google maps)
-pais (extension del pais)
-estatus de visita (pendiente, no interesado, visitado, interesado) por defecto pendiente. 

-es cliente sera true o false (esto se cambiara despues en el CRM ya que si esta en la etapa de Ganados automaticamente esta sera true y en cualquier otro estara en false)
-fecha de inicio en el sistema (esto sera cuando compro su licencia)
-tiempo de repeticion (1 mes, 2 meses, 3 meses, 6 meses, 12 meses. Esto me ayudara para crear los eventos en el calendario tiempo despues)

Relacion Etiqueta
-id
-etiqueta id
-cliente id
Nota: Un cliente puede tener mas de 1 etiqueta.

=============CALENDARIO=============
TIPO EVENTO
-id
-Nombre 
-Color 

EVENTO
-id 
-Nombre evento 
-descripcion
-link reunion 
-cliente id
-user id 

NOTA: Algo muy importante aqui es que me aparezca en el calendario cuando sera la proxima 
renovacion de licencias de ciertos clientes para yo saber cuando recordarles. 

=========VENTAS==================
VENTAS
-id
-folio venta
-expediente id
-cliente id
-user id (esto se guardara autoamticamente en la base de datos)
-total
-fecha 

-ya fue facturada true o false
-link de facturacion 

ITEMS
-nombre
-cantidad
-precio 
-total
-descuento 


ENTRADAS Y SALIDAS DE DINERO 
-id
-cuanto dinero entro o salio 
-motivo (obligatorio)
-user id (el usuario que hizo este movimiento)
-fecha

NOTA: En esta vista quiero diferenciar cuales fueron ingresos y cuales fueron gastos con una etoqieta roja si son gastos y verde si son entradas. Cuando se hace una venta automaticamente esto cuenta como ingresos y pondras el folio de la venta. 

NOTA: para buscar clientes en ventas, solo podran ser clientes que estan en la etapa de Ganados. 
=============CRM=============
ETAPAS
-Nombre etapa
-descripcion / objetivo 
-tiempo de etapa (dias. Esto sera para saber cuanto tiempo puede quedarse en esta etapa el cliente) 
-color 

-email a enviar (opcional): contenido html a enviar. 
-mensaje whatsapp (opcional): mensaje personalizado para enviar al cliente 

NOTA: DEPENDIENDO SI EL TIEMPO DE LA ETAPA ESTA APUNTO DE TERMINAR CAMBIA DE COLOR PARA MOISTRAR LA ALETA. ESTO SERA EN EL FRONTEND. 
NOTA: Aqui automaticamente cuando un cliente se registra en mi web quiero que automaticamente aparezca en "Registrados" ya que quiero que estos esten en su propia y siempre quiero que los primeros 3 seas estas tablas que no se puedan eliminar "Leads, Registrados y Ganados" para que siempre por defecto existan estas 3 en mi CRM y no se puedan eliminar y se pueda caer en Registrados. Por seguridad una etapa solo se elimina si no es una de esas 3 y solamente si esta vacia sin clientes. Ganados siempre sera la ultima por defecto. Cuando un cliente pasa a "Ganado" quiero que ahora se cree un expediente y se genere una venta para poder cobrar ese dinero generando una venta que se puede aceptar y pagar.  

NOTA: Cuando se cambia de etapa al cliente veras si tiene un email, si tiene un email no solo un espacio vacio o null vas a enviarle ese email al cliente y solamente si el cliente tiene email tambien. 

NOTA: Si la etapa tiene un whatsapp personalizado podras enviarle este mensaje cuando el usuario le de click a su boton de whatsapp solamente si existe un mensaje personalizado, sino solo abriras su whatsapp y solo abriras su whatsapp si tiene un numero de whatsapp. 

NOTA:
En el CRM quiero que muestres a los clientes en sus respectivas etapas y con la informacion de:
Nombre contacto 
Nombre clinica 
prioridad
ingreso esperado
numero de whatsapp y que esto sea un boton para poder darle clic y aparecer directamente en el whatsapp web. 
propabilidad de cierre en forma de estrellas. 

ETAPA CLIENTE:
-Cliente id
-Etapa id
-tiempo de inicio (esto se actualizara siempre que se cambie de etapa el cliente, servira para saber cuanto tiempo mas tiene disponible en esta etapa)

===Blogs
-id
-img (link)
-title
-nombre
-descripcion
-sluk
-contendio
-video (link)
-likes
-fecha de creacion

================================================================================================================================================================================================================================================================================================================================================================================
=========================================DESAROLLO====================================
La estructura de los modulos es 
[NOMBRE MODULO]
-assets (contenido adicional como css, js que se requiera en la web)
-partials (aqui estan fragmentos de codigos que se podran usar en las vistas)
-views (aqui estan las diferentes vistas que puede tener)
-api (donde ira todos los scripts de las apis)

el proytecto esta estructurado asi:
-config
-modules
-partials
-public 

Me gustaria que uses una libreria de js para mostrar notificaciones cuando una accion sea existosa o fallo. 

Las reglas de diseño son las siguientes:
<!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- Fuente Inter -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Inter', sans-serif; }
.kanban-scroll::-webkit-scrollbar { height: 8px; width: 6px; }
.kanban-scroll::-webkit-scrollbar-track { background: #f1f5f9; }
.kanban-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
.kanban-scroll::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
.drag-over { background-color: #eff6ff !important; border: 1.5px dashed #007ACC !important; }
</style>
<script>
tailwind.config = {
    theme: {
    extend: {
        colors: {
        brand: {
            50: '#eff6ff',
            100: '#dbeafe',
            500: '#007ACC', // Azul principal estilo VS Code / Word
            600: '#0062A3',
            700: '#004B7C',
            accent: '#0EA5E9', // Azul cian para ".Online"
        }
        }
    }
    }
}
</script>

quiero que tomes esto en cuenta para todo lo que se haga dentro del desarollo del ERP. 
Tambien quiero que sepas que el logo en version blanco esta en
public/img/logo-white.png y a color esta en public/img/logo.png


Estas son clases que puedes usar:
<label class="block text-sm font-medium text-gray-700 mb-1.5">Número de WhatsApp del paciente</label>
<whatsapp-input
id="wa-paciente"
name="whatsapp"
default-country="MX"
placeholder="444 123 4567"
required>
</whatsapp-input>

Esta es una clase que me renderiza un input para los numeros de whatsapp. 

Estas siguientes son las funciones que tengo para mosytrar notificaciones de eventos dentro del sistema:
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



Tengo estas otras clases que sirven para tal vez hacer formualrios cortos o mostrar informacion rempentina:
  <slide-panel id="panel-derecho" title="Detalle del paciente" size="50" direction="right">
    <div class="body-panel space-y-3">
      <p class="text-sm text-gray-600">
        Contenido con scroll vertical dentro de <code>.body-panel</code>.
      </p>
      <div class="p-3.5 rounded-lg bg-gray-50 border border-gray-200 text-sm">Historial 1</div>
      <div class="p-3.5 rounded-lg bg-gray-50 border border-gray-200 text-sm">Historial 2</div>
      <div class="p-3.5 rounded-lg bg-gray-50 border border-gray-200 text-sm">Historial 3</div>
      <div class="p-3.5 rounded-lg bg-gray-50 border border-gray-200 text-sm">Historial 4</div>
      <div class="p-3.5 rounded-lg bg-gray-50 border border-gray-200 text-sm">Historial 5</div>
      <div class="p-3.5 rounded-lg bg-gray-50 border border-gray-200 text-sm">Historial 6</div>
    </div>

    <div class="footer-panel">
      <button type="button" data-panel-close
              class="w-full sm:w-auto px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition">
        Cancelar
      </button>
      <button type="button" onclick="guardarPanelEjemplo('panel-derecho')"
              class="w-full sm:w-auto px-4 py-2 text-sm font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition shadow-sm">
        Guardar
      </button>
    </div>
  </slide-panel>

<button type="button"  onclick="openPanel('panel-derecho')"
    class="px-4 py-2 bg-brand-500 hover:bg-brand-600 text-white text-sm font-medium rounded-lg transition shadow-sm">
Abrir Derecha (50%)
</button>

o usar 

<button type="button" onclick="document.getElementById('panel-izquierdo').show()"
    class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium rounded-lg transition shadow-sm">
Abrir Izquierda (35%) con getElementById()
</button>



y tambien para mostrar pops:
<message-pop id="popup-paciente" title="Detalle del paciente">
<div class="body-pop">
<!-- Todo tu contenido con scroll automático -->
</div>

<div class="footer-pop">
<button type="button"
        data-popup-close
        class="w-full sm:w-auto px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition">
    Cancelar
</button>
<button type="button"
        onclick="guardarPopupEjemplo()"
        class="w-full sm:w-auto px-4 py-2 text-sm font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition shadow-sm">
    Guardar cambios
</button>
</div>
</message-pop>

<button type="button" onclick="openPopup('popup-paciente')"
        class="px-4 py-2 bg-brand-500 hover:bg-brand-600 text-white text-sm font-medium rounded-lg transition shadow-sm">
    Abrir por ID (openPopup)
</button>

<button type="button" onclick="document.getElementById('popup-paciente').show()"
        class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium rounded-lg transition shadow-sm">
    Abrir por elemento (.show())
</button>





















esta es la estructura de una vista en un modulo:
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TITULO DE LA VISTA</title>
    <?php
    include '../../../partials/head.php';
    ?>
</head>
<body class="bg-gray-100 text-gray-800 antialiased h-screen flex flex-col overflow-hidden">
<?php
include '../../../partials/navbar.php';
?>
<!-- Sub-barra de acciones -->
<div class="bg-white border-b border-gray-200 px-4 sm:px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 shrink-0">
    <div class="flex items-center gap-3">
        <h1 class="text-sm font-semibold text-gray-900">Pipeline Comercial</h1>
        <button type="button" onclick="openNewLeadModal()"
        class="py-1.5 px-3 inline-flex items-center gap-x-1.5 text-xs font-semibold rounded-md bg-brand-500 text-white hover:bg-brand-600 transition shadow-sm">
        <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
        Nuevo Lead
        </button>
    </div>

    <div class="flex items-center gap-4 text-xs text-gray-500">
        <span>Arrastra las tarjetas entre columnas para cambiar de etapa</span>
        <span class="hidden sm:inline-block h-4 w-px bg-gray-200"></span>
        <span class="font-medium text-gray-700" id="total-pipeline">Pipeline total: $0</span>
    </div>
</div>


<?php
include '../../../partials/js.php';
?>
</body>
</html>

necesito una api tambien que usare para registrar los nuevos lead que se registran en mi 
formulario de mi web. La api recibira:
Nombre de tu Clínica (name_clinic)
Nombre Completo encargado (name_contact)
Correo Electrónico (email)
WhatsApp (whatsapp)

y quiero que devuelvas esto si se registro correctamente o no:

Tambien quiero que si se registra envies un email donde digas que un asesor de "denty.cloud" se pondra en contacto con ellos lo mas pronto posibles y quiero que tambien muestres otra opcion que es para mandarle un mensaje directo al whatsapp de la empresa "5214446316677" 