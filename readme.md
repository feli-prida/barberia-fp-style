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






asi se ve el inicio de la pagina, en este caso ya con la confirmacion del servicio abajo, porque elegi el servicio de corte de pelo


   <img width="1594" height="752" alt="Captura" src="https://github.com/user-attachments/assets/5fe38d4d-9f0e-4b6a-903d-fdcc47a325d0" />



asi se ve la parte de la reserva una vez que presionas terminar de agendar turno
   <img width="1599" height="735" alt="fp style reserva" src="https://github.com/user-attachments/assets/e0c0734e-4e46-4be0-bbb2-a1254989242d" />

asi se ve el turno una vez ya se agenda, luego de completar dia, hora, nombre y apellido, y numero de telefono
   <img width="1572" height="654" alt="Captura turno ya agendado" src="https://github.com/user-attachments/assets/cad5fff1-6176-492f-b60f-908fca9ce54b" />


asi se ve si queres agendar un turno ya ocupado
<img width="1600" height="572" alt="Captura turno ocupado" src="https://github.com/user-attachments/assets/e1ba1864-cfaf-46df-b8dc-53f13e98d5db" />


