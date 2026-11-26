# Documentación del Proyecto - StarPlatinumPoker

## Tecnologías
- **Framework:** Laravel 9
- **Base de datos:** MySQL
- **Frontend:** Blade + CSS propio
- **Autenticación:** Sesiones manuales (sin Laravel Auth)
- **Email:** SMTP via `Mail` facade

---

## Estructura de la Base de Datos

### Tabla `players`
| Columna | Tipo | Descripción |
|---|---|---|
| id | bigint PK | Identificador único |
| name | string | Nombre del jugador |
| surname | string | Apellido |
| email | string unique | Correo electrónico |
| email_verified_at | timestamp nullable | Fecha de verificación del correo |
| telephone | string | Teléfono |
| username | string unique | Nombre de usuario |
| password | string | Contraseña hasheada (bcrypt) |
| sex | string | Masculino / Femenino |
| chips | unsignedInteger | Fichas disponibles (default 0, se asignan 5000 al verificar) |
| profile_photo | string nullable | Ruta relativa a `storage/profile_photos/` |
| created_at / updated_at | timestamps | Fechas automáticas |

### Tabla `games`
| Columna | Tipo | Descripción |
|---|---|---|
| id | bigint PK | Identificador único |
| creador_id | FK → players.id | Jugador que creó la partida |
| total_jugadores | integer | Número total de jugadores de la partida |
| status | string | Estado: `Pendiente`, etc. (default `Pendiente`) |
| created_at / updated_at | timestamps | Fechas automáticas |

---

## Rutas (`routes/web.php`)

### Páginas públicas
| Método | URL | Vista | Descripción |
|---|---|---|---|
| GET | `/` | `inicio` | Página de inicio (redirige a `inicio`) |
| GET | `/inicio` | `inicio` | Página principal |
| GET | `/reglas` | `reglas` | Página de reglas del poker |
| GET | `/jugar` | `jugar` | Página con opciones de crear/unirse a partida |

### Autenticación
| Método | URL | Controlador | Descripción |
|---|---|---|---|
| GET | `/registro` | `RegistroController@index` | Muestra el formulario de registro |
| POST | `/` | `RegistroController@store` | Procesa el registro del jugador |
| GET | `/login` | — | Muestra el formulario de login |
| POST | `/login` | `LoginController@login` | Procesa el inicio de sesión |
| POST | `/logout` | `LoginController@logout` | Cierra la sesión |

### Verificación de email
| Método | URL | Descripción |
|---|---|---|
| GET | `/verificar/{id}` | Verifica el correo del jugador. Si no estaba verificado, asigna `email_verified_at` y 5000 fichas. Protegido contra doble verificación. |

### Perfil
| Método | URL | Controlador | Descripción |
|---|---|---|---|
| GET | `/perfil` | `PerfilController@show` | Muestra el perfil. Requiere sesión activa. Refresca los datos desde BD. |
| PUT | `/perfil` | `PerfilController@update` | Actualiza nombre, username, contraseña y foto de perfil |

### Páginas de usuario logueado
| Método | URL | Vista | Descripción |
|---|---|---|---|
| GET | `/inicioLogin` | `inicioLogin` | Inicio para usuarios autenticados |
| GET | `/homeLoged` | `homeLoged` | Layout base para usuarios logueados |

---

## Controladores

### `RegistroController` (`app/Http/Controllers/Auth/`)
- **`index()`** — Devuelve la vista del formulario de registro.
- **`store(Request $request)`** — Valida los datos del formulario, crea el jugador en BD con la contraseña hasheada, intenta enviar el email de verificación (si falla el correo el registro sigue adelante), guarda el jugador en sesión y redirige a `inicioLogin`.

### `LoginController` (`app/Http/Controllers/Auth/`)
- **`login(Request $request)`** — Valida credenciales, busca el jugador por `username`, comprueba la contraseña con `Hash::check`. Si es correcto guarda el jugador en sesión y redirige a `inicioLogin`. Si falla devuelve error.
- **`logout(Request $request)`** — Elimina la clave `player` de la sesión y redirige a `/inicio`.

### `PerfilController` (`app/Http/Controllers/`)
- **`show()`** — Comprueba que hay sesión activa, carga el jugador fresco desde BD (para tener datos actualizados como fichas), actualiza la sesión y devuelve la vista `perfil`.
- **`update(Request $request)`** — Valida nombre, username (único excepto el propio), contraseña opcional (mínimo 8, confirmada) y foto (imagen, máx 2MB). Actualiza los campos modificados, guarda la foto en `storage/public/profile_photos/` si se sube una nueva, actualiza la sesión y redirige al perfil con mensaje de éxito.

---

## Modelos

### `Player` (`app/Models/Player.php`)
- Extiende `Authenticatable` (aunque la autenticación es manual por sesión).
- **`$fillable`:** `name`, `surname`, `email`, `telephone`, `username`, `password`, `sex`, `profile_photo`, `chips`
- **`$hidden`:** `password` (no se expone en arrays/JSON)
- **`$casts`:** `email_verified_at` → `datetime`

---

## Sistema de Email (`app/Mail/VerificacionEmail.php`)
- Clase Mailable que recibe un objeto `Player`.
- Envía un email con asunto *"Verifica tu cuenta en StarPlatinumPoker"*.
- Usa la plantilla Markdown `emails/verificacion.blade.php`.
- La plantilla incluye un botón que apunta a `/verificar/{id}`.

---

## Vistas (`resources/views/`)

| Archivo | Layout | Descripción |
|---|---|---|
| `home.blade.php` | — | Layout base con navbar, footer y modo oscuro. Detecta sesión para mostrar botones de login/logout |
| `homeLoged.blade.php` | — | Layout alternativo simplificado para usuario logueado |
| `inicio.blade.php` | `home` | Página de inicio pública |
| `inicioLogin.blade.php` | `home` | Página de inicio para usuarios autenticados con carrusel de imágenes |
| `jugar.blade.php` | `home` | Dos botones: Crear Partida y Unirse a Partida |
| `reglas.blade.php` | `home` | Listado de combinaciones del poker |
| `login.blade.php` | `home` | Formulario de inicio de sesión |
| `registro.blade.php` | `home` | Formulario de registro con validación de contraseñas en JS |
| `perfil.blade.php` | `home` | Perfil con 3 pestañas: Saldo, Datos personales (edición inline), Historial de partidas |
| `emails/verificacion.blade.php` | mail Markdown | Plantilla del email de verificación |

---

## CSS (`public/css/inicio.css`)
Hoja de estilos global compartida por todas las vistas. Clases principales:

| Clase | Uso |
|---|---|
| `.navbar` | Barra de navegación superior |
| `.nav-btn` | Botones del menú de navegación |
| `.auth-btn` | Botones de login/logout/perfil en el navbar |
| `.btn` | Botón estándar reutilizable en todas las páginas |
| `.container` | Contenedor de contenido centrado con sombra |
| `body.dark` | Activa el modo oscuro (guardado en `localStorage`) |

---

## Flujo principal de un jugador nuevo

```
1. Visita /registro → rellena el formulario
2. POST / → RegistroController@store crea el Player en BD
3. Se envía email con enlace /verificar/{id}
4. Jugador hace clic en el enlace → se asigna email_verified_at y 5000 fichas
5. Redirige a /inicioLogin con mensaje de confirmación
6. Jugador va a /login → LoginController@login guarda sesión
7. Puede acceder a /perfil, /jugar, etc.
```

---

## Notas importantes
- La autenticación es **manual por sesión** (`session('player')`), no usa el guard de Laravel.
- Las fotos de perfil se almacenan en `storage/app/public/profile_photos/` y se sirven via el enlace simbólico `public/storage`.
- El modo oscuro se gestiona íntegramente en el cliente con `localStorage`.
- La verificación de email está protegida: si el jugador pulsa el enlace dos veces, las fichas solo se asignan una vez.
