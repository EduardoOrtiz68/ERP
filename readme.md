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
TABLERO
-Nombre del proyecto
-Wallpaper (url puede ser null)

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


=============CLIENTE=============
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