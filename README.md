# Laboratorio: Sistema de Registro e Inicio de Sesión con 2FA (PHP)

**Universidad Tecnológica de Panamá**  
**Facultad de Ingeniería de Sistemas Computacionales**  
**Materia:** Desarrollo Web VII  
**Tema:** Autenticción con 2FA

---

## Integrantes

- Kelly Beitia
- Lionel Cordoba
 
-------
Proyecto de login que implementa registro e inicio de sesión en PHP con buenas prácticas de seguridad: sanitización de entradas, validaciones, manejo de permisos limitados para usuarios y autenticación de dos factores (2FA) mediante Google Authenticator (TOTP).

Características principales
-------------------------
- Registro de usuarios con validaciones y almacenamiento seguro de contraseñas (`password_hash`).
- Inicio de sesión con manejo de sesiones y regeneración de ID de sesión.
- Autenticación de dos factores (2FA) usando TOTP (Google Authenticator): activación, verificación y manejo de códigos.
- Usuarios con permisos limitados (roles) y comprobaciones de acceso en páginas sensibles.
- Sanitización de todas las entradas del usuario para mitigar XSS e inyección.

Archivos y rutas clave
---------------------
- `index.php` — Página principal.
- `registro_form.php` — Formulario de registro.
- `procesar_registro.php` — Lógica para procesar y validar registros.
- `login_form.php` — Formulario de inicio de sesión.
- `login.php` — Lógica de autenticación principal.
- `activar_2fa.php` — Flujo para activar 2FA y mostrar QR.
- `verificar_2fa.php` — Verificación del código TOTP al iniciar sesión.
- `salir.php` — Cierre de sesión.
- `clases/SanitizarEntrada.php` — Funciones de sanitización de inputs.
- `clases/objLoginAdmin.php` y `comunes/loginfunciones.php` — Lógica de login y permisos.

Requisitos e instalación
------------------------
- PHP 7.4 o superior (recomendado PHP 8.x).
- Servidor web (Apache o Nginx) con soporte PHP.
- Extensiones PHP: `openssl` (si se usa cifrado), `mbstring`.
- Configurar la base de datos y credenciales en `clases/setting.inc.php`.
- Si usas librerías externas para 2FA, instalar vía Composer y documentarlo en `composer.json`.

Flujo de uso
------------
1. Registrar un nuevo usuario en `registro_form.php` — `procesar_registro.php` valida y sanitiza los datos antes de guardarlos.
2. Iniciar sesión en `login_form.php` — `login.php` valida credenciales. Si el usuario tiene 2FA activado, redirige a `verificar_2fa.php`.
3. Activar 2FA desde `activar_2fa.php`, escanear el QR con Google Authenticator y guardar la clave TOTP en la base de datos (protegida).
4. Al verificar 2FA, aceptar el TOTP válido y crear la sesión de usuario.
5. Comprobar permisos (rol) en páginas con acceso restringido; usuarios recién registrados tienen permisos limitados por defecto.

Buenas prácticas de seguridad implementadas
-----------------------------------------
- Sanitización centralizada: uso de `SanitizarEntrada` para limpiar y escapar datos.
- Hash de contraseñas: `password_hash()` y `password_verify()`.
- Regenerar la sesión al autenticar para evitar fijación de sesión.
- Validaciones servidor/cliente para formato de email, longitud y fortaleza de contraseña.
- Almacenamiento y manejo de la clave 2FA con cuidado; considerar cifrado y códigos de recuperación.

Cómo probar rápidamente
-----------------------
1. Configura la conexión a la base de datos en `clases/setting.inc.php`.
2. Abre `registro_form.php`, crea un usuario de prueba.
3. Inicia sesión en `login_form.php`.
4. Activa 2FA en `activar_2fa.php` y verifica usando Google Authenticator.
5. Intenta acceder a una página restringida con un usuario limitado para validar permisos.

---

Este laboratorio ha sido desarrollado por el estudiante de la Universidad Tecnológica de Panamá:

Nombres: Kelly Beitia
         ,Lionel Cordoba

Correo: kellysteffany10@gmail.com , ucordoba08@gmail.com

Curso: Desarrollo de Software VII

Instructor del Laboratorio: Ing. Irina Fong