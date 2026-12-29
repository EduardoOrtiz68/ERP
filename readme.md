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
-Wallpaper 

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


=============CRM=============
Cliente
-id
-probabilidad de cierre 5 estrellas. 
-Nombre contacto
-Nombre de la clinica
-Whatsapp de la clinica
-email 
-direccion
-cordenadas (para google maps)
-ingresos esperados 
-paquete seleccionado.
-pais (extension del pais)
-user_id (el encargado de hacer su venta)
-fecha de creacion 

-instagram 
-facebook 
-whatsapp 2:

-Notas (esto sera un json para poder editarlo agregandole un editor de texto e informacion)
-Es una sucursal? verdadero o false
-Licencias (1,2,3,4,etc.)

-estatus de visita (pendiente, no interesado, visitado, interesado) por defecto pendiente. 

ETAPAS
-Nombre etapa
-descripcion / objetivo 
-tiempo de etapa (dias. Esto sera para saber cuanto tiempo puede quedarse en esta etapa el cliente) 
-color 

-email a enviar (opcional): contenido html a enviar. 
-mensaje whatsapp (opcional): mensaje personalizado para enviar al cliente 

NOTA: DEPENDIENDO SI EL TIEMPO DE LA ETAPA ESTA APUNTO DE TERMINAR CAMBIA DE COLOR PARA MOISTRAR LA ALETA. ESTO SERA EN EL FRONTEND. 
NOTA: Aqui automaticamente cuando un cliente se registra en mi web quiero que automaticamente aparezca en "Registrados" ya que quiero que estos esten en su propia y siempre quiero que los primeros 2 seas estas tablas que no se puedan eliminar "Leads, Registrados" para que siempre por defecto existan estas 2 en mi CRM y no se puedan eliminar y se pueda caer en Registrados. Por seguridad una etapa solo se elimina si no es una de esas 2 y solamente si esta vacia sin clientes. 

NOTA: Cuando se cambia de etapa al cliente veras si tiene un email, si tiene un email no solo un espacio vacio o null vas a enviarle ese email al cliente y solamente si el cliente tiene email tambien. 

ETAPA CLIENTE:
-Cliente id
-Etapa id
-tiempo de inicio (esto se actualizara siempre que se cambie de etapa el cliente, servira para saber cuanto tiempo mas tiene disponible en esta etapa)

=============CALENDARIO=============
EVENTO
-id 
-Nombre evento
-descripcion
-link reunion 
-cliente id
-user id 


