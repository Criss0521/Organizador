# Organizador

Aplicación web para organizar tareas, pagos, servicios y eventos. Permite
registrar ítems con fecha de vencimiento y categoría, ver avisos de
vencimiento, seguir el progreso por categoría, consultar un calendario y un
historial de cambios, y hacer crecer una planta virtual al completar tareas.

## Autor y contexto académico
- **Autor:** Cristian Risoglio
- **Asignatura:** Programación III
- **Carrera:** Tecnicatura Superior en Analisis y Desarrollo de Software 
- **Institución:** Instituto superior Gaspar L. Benavento
- **Instancia:** Coloquio final integrador

## Tecnologías
- **Frontend:** HTML, CSS y JavaScript con jQuery (AJAX). Calendario con FullCalendar.
- **Backend:** PHP 8 con el framework CodeIgniter 4
- **Base de datos:** MySQL / MariaDB

**Por qué CodeIgniter:** es el framework trabajado durante el cursado. Aporta
arquitectura MVC, validación, sesiones y soft delete integrados.

## Funcionalidades
- Registro e inicio de sesión (contraseñas con `password_hash`).
- CRUD de ítems (tareas, pagos, servicios y eventos) con categoría, fecha de
  vencimiento y monto opcional.
- **Soft delete:** los ítems eliminados no se borran, se marcan con `deleted_at`.
- **Trazabilidad:** cada alta, edición, completado y baja queda registrado en
  la tabla `historial_items` y se consulta en la pantalla **Historial**.
- **Avisos de vencimiento:** ítems vencidos y próximos a vencer (3 días).
- **Progreso por categoría:** barras de avance y mensaje de felicitación al
  completar una categoría o todos los ítems.
- **Calendario mensual** con los ítems coloreados por categoría; al hacer clic
  en un día se precarga la fecha en el formulario.
- **Planta virtual:** al completar un ítem suma agua y, cada 15 tareas
  completadas, la planta pasa a la etapa siguiente (semilla, brote, planta
  joven, planta grande, árbol).
- Cada usuario ve únicamente sus propios datos.

## Requisitos
- PHP 8.1 o superior, con las extensiones `intl`, `mbstring` y `mysqli`
- Composer
- MySQL o MariaDB (por ejemplo, con XAMPP)
- Conexión a internet (jQuery y FullCalendar se cargan desde CDN)

## Instalación
1. Clonar el repositorio y entrar a la carpeta del proyecto:
   ```
   git clone https://github.com/[tu-usuario]/[tu-repositorio].git
   cd [tu-repositorio]
   ```
2. Instalar las dependencias:
   ```
   composer install
   ```
3. Crear el archivo de configuración a partir de la plantilla:
   ```
   copy env .env        (en Linux/Mac: cp env .env)
   ```
   Editar `.env` y completar (sin el `#` inicial):
   ```
   CI_ENVIRONMENT = development
   database.default.hostname = localhost
   database.default.database = organizador
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   ```
4. Iniciar MySQL e importar el archivo `database/schema.sql` (por ejemplo,
   desde phpMyAdmin, pestaña Importar). Crea la base `organizador`, las
   tablas y las categorías iniciales.
5. Iniciar el servidor:
   ```
   php spark serve
   ```
6. Abrir http://localhost:8080

## Uso
1. Entrar a `/registro` y crear una cuenta (queda la sesión iniciada).
2. En **Mis ítems**, completar el formulario: título, categoría, fecha de
   vencimiento y, opcionalmente, monto y descripción.
3. En la lista, cada ítem permite **Completar** (suma agua a la planta),
   **Editar** y **Eliminar** (soft delete).
4. Los ítems se marcan como "Vencido" o "Vence pronto" según su fecha, y el
   panel derecho muestra la planta y el progreso por categoría.
5. En **Calendario** se ven los vencimientos del mes; un clic en un día abre
   el formulario con esa fecha.
6. En **Historial** se consultan todas las acciones realizadas, incluidos los
   ítems eliminados.
7. Cerrar sesión desde la barra lateral.

## Estructura del proyecto
- `app/Controllers`: Auth, Home, Items, Calendario e Historial.
- `app/Models`: acceso a las tablas (ItemModel con soft delete, etc.).
- `app/Views`: pantallas (login, registro, principal, calendario, historial).
- `app/Filters`: filtro de autenticación.
- `public/assets`: CSS y JavaScript del frontend.
- `database/schema.sql`: esquema de la base de datos.

## Seguridad
- Contraseñas con `password_hash` / `password_verify`.
- Sesión regenerada al iniciar sesión y rutas protegidas con un filtro.
- El identificador de usuario siempre sale de la sesión, nunca de la petición.
- Consultas mediante Query Builder y consultas con parámetros.
- Salida escapada con `esc()` para prevenir XSS.

## Mejoras futuras
- Papelera con restauración de ítems eliminados.
- Filtros y búsqueda en la lista de ítems.
- Protección CSRF y recordatorios por correo electrónico.

## Licencia
MIT. Ver el archivo [LICENSE](LICENSE).