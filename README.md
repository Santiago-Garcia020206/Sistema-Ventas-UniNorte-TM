# Sistema de Ventas UniNorte (MVC) — Programación IV

PHP + MySQL (PDO) + JavaScript/AJAX con el template **Bracket**.

## Estructura (MVC)
```
config/       conexion.php (PDO), auth.php (sesión), config.example.php
model/        Producto.php, Usuario.php
controller/   producto.php, usuario.php, login.php
view/         login/, home/ (Dashboard), MntProducto/, MntUsuario/, partials/
public/       template Bracket (css, js, lib, img)
sql/          ventas.sql
```

## Instalación local (XAMPP)
1. Crear la base `ventas` e importar `sql/ventas.sql`.
2. Copiar `config/config.example.php` a `config/config.php` y ajustar los datos.
3. Abrir `http://localhost/<carpeta>/probar_conexion.php` para verificar la conexión y luego `http://localhost/<carpeta>/`. Si no hay usuarios, el login ofrece **Crear primer usuario**.

## Despliegue (InfinityFree)
1. Crear cuenta de hosting y la base MySQL desde el panel; anotar host (`sqlXXX.infinityfree.com`), nombre, usuario y clave.
2. En phpMyAdmin, seleccionar esa base e importar `sql/ventas.sql`.
3. Crear en el servidor `config/config.php` con esos datos (no se sube a GitHub).
4. Subir todo el contenido del proyecto a `htdocs/` por FTP o por el administrador de archivos.
5. Abrir `/probar_conexion.php` en la URL pública para verificar PDO y **eliminar ese archivo** al terminar.
6. Probar la URL pública: crear usuario, iniciar sesión, usuarios, productos y Dashboard.

## Seguridad
- Contraseñas con `password_hash()` / `password_verify()`.
- Consultas preparadas (PDO). Salida escapada en tablas.
- Eliminación lógica (`est = 0`, `fech_elim`); usuarios con `est = 0` no inician sesión.
- Páginas y controladores protegidos por sesión.
- `config/config.php` está en `.gitignore`.
