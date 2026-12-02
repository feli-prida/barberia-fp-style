# F.P STYLE — Agenda Web de Turnos para Barbería

Esta página está pensada para mi barbería, **F.P STYLE**. Básicamente, funciona como una agenda de turnos más profesional y controlada, diseñada para reemplazar la toma manual de citas.

En la pantalla principal cargué los servicios disponibles con su respectivo precio para que el cliente pueda elegir cuál quiere reservar. Al seleccionar un servicio, aparece un cartel estilo carrito en la parte inferior con dos opciones: **terminar de agendar turno** o **cancelar**.

Si el cliente confirma, pasa a la sección de reserva, donde elige el **día** y la **hora** en la que quiere asistir. Para poder finalizar, es obligatorio ingresar **nombre, apellido y número de teléfono**; si falta alguno de esos datos, el sistema no deja completar la reserva. Una vez confirmado todo, la página muestra en pantalla el día y el horario elegidos indicando que el turno ya quedó reservado, junto con un botón para volver al inicio.

Cuando se completa la reserva, los datos quedan registrados (día, hora, servicio, nombre, apellido y teléfono) para que el barbero —en este caso yo— pueda consultarlos y llevar el control de la agenda.

---

## Objetivos Principales

- **Organizar la agenda:** Centralizar todos los turnos en un solo lugar con día, horario, servicio y datos de contacto del cliente.
- **Evitar turnos duplicados:** Impedir que dos personas reserven el mismo día a la misma hora. ya que si otro cliente quiere agendar mismo dia y horario que otro, la pagina le avisara que el turno ya esta ocupado
- **Agilizar la atención:** Permitir que el cliente vea los precios y reserve solo, sin depender de mensajes o llamadas.
- **Validar los datos:** Asegurar que cada reserva tenga nombre, apellido y teléfono antes de confirmarse.

---

## ¿Cómo funciona el código?

El proyecto divide la parte visual (lo que ve el cliente) de la lógica que guarda y controla los datos:

- **`index.html`:** Es la página de inicio. Muestra la marca, los servicios (`#servicios`), los precios y el carrito inferior para iniciar la reserva.
- **`reserva.html`:** Contiene el formulario donde el cliente elige fecha, horario y carga su nombre, apellido y teléfono.
- **`style.css`:** Define toda la estética de la página (colores, tipografías, botones, carrito y diseño general).
- **`app.js`:** Maneja la interactividad en el navegador: detecta qué servicio eligió el cliente, muestra u oculta el carrito y controla las acciones antes de enviar el formulario.
- **`procesar_venta.php`:** Es el archivo de servidor (backend). Recibe los datos del formulario, se conecta a la base de datos **MySQL** en XAMPP y guarda el turno. Gracias a la restricción `UNIQUE KEY` en la base de datos, si ese día y horario ya están ocupados, bloquea el registro y avisa al cliente.
- **`turnos.json`:** Archivo JSON auxiliar de referencia dentro del proyecto.

---

## Cómo ejecutarlo localmente

1. Ubicar la carpeta del proyecto en `C:\xampp\htdocs\BARBERIA`.
2. Abrir **XAMPP Control Panel** e iniciar **Apache** y **MySQL**.
3. Ingresar desde el navegador a:
   `http://localhost/barberia/index.html`