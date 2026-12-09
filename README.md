# Sistema de Ventas UniNorte (MVC) — Programación IV

PHP + MySQL (PDO) + JavaScript/AJAX con el template **Bracket**.

## Módulos
- **Login / Logout** con sesiones. Solo ingresan usuarios activos (`est = 1`).
- **Dashboard** con productos activos, inactivos y totales (consultas SQL).
- **Productos**: registrar, editar, eliminar (lógico), restaurar y filtrar por estado.
- **Usuarios**: registrar, editar, buscar y eliminar (lógico), con contraseñas protegidas por hash.

## Estructura (MVC)
```
config/       conexion.php (PDO), auth.php (sesión), config.example.php
model/        Producto.php, Usuario.php
controller/   producto.php, usuario.php, login.php
view/         login/, home/ (Dashboard), MntProducto/, MntUsuario/, partials/
public/       template Bracket (css, js, lib)
sql/          ventas.sql
```

## Instalación local (XAMPP)
1. Crear la base `ventas` e importar `sql/ventas.sql`.
2. Copiar `config/config.example.php` a `config/config.php` y ajustar los datos.
3. Abrir `http://localhost/<carpeta>/probar_conexion.php` para verificar la conexión y luego `http://localhost/<carpeta>/`. Si no hay usuarios, el login ofrece **Crear primer usuario**.

## Despliegue en un hosting gratuito (PHP + MySQL)

### Opción recomendada: TinkerHost
Es la más práctica para este proyecto: incluye PHP 8, una base MySQL con phpMyAdmin y un administrador de archivos donde se puede **subir el proyecto en un `.zip` y extraerlo**, sin depender de un cliente FTP.
1. Crear la cuenta de hosting y un subdominio gratuito.
2. Crear la base de datos MySQL desde el panel; anotar host, nombre completo, usuario y contraseña.
3. En phpMyAdmin, seleccionar esa base e importar `sql/ventas.sql`.
4. Comprimir el proyecto en un `.zip` **sin la carpeta `.git`** ni el `config/config.php` local, subirlo a la carpeta pública del sitio y extraerlo. `index.php` debe quedar directamente en esa carpeta.
5. Crear `config/config.php` en el servidor con los datos reales de la base (no se sube a GitHub).
6. Abrir `/probar_conexion.php` en la URL pública para verificar PDO y **eliminar ese archivo** al terminar.
7. Probar: crear el primer usuario, iniciar sesión, usuarios, productos y Dashboard.

### Alternativa: InfinityFree
Mismos pasos, con estas diferencias:
- Los datos FTP están en *FTP Details* de la cuenta (host `ftpupload.net`, puerto 21). Se sube el contenido a `htdocs/` con FileZilla (1 o 2 transferencias simultáneas) o con su administrador de archivos.
- El host de MySQL tiene la forma `sqlXXX.infinityfree.com` y el nombre de la base lleva el prefijo de la cuenta (`if0_XXXXXXXX_ventas`).
- En cuentas nuevas el FTP a veces rechaza las credenciales (`530 Login authentication failed`); si ocurre y no se resuelve, conviene usar la opción recomendada.

## Seguridad
- Contraseñas con `password_hash()` / `password_verify()`.
- Consultas preparadas (PDO). Salida escapada en tablas.
- Eliminación lógica (`est = 0`, `fech_elim`); usuarios con `est = 0` no inician sesión.
- Páginas y controladores protegidos por sesión, con tokens CSRF en los POST.
- `config/config.php` está en `.gitignore`.
