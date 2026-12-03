# Instalar Healteeth Dental Center en un subdominio

El sitio principal de este repositorio usa CodeIgniter 3.1.4 con PHP y MySQL. El paquete está preparado para instalarse en la raíz de un subdominio separado. El nombre de ejemplo es `antiguo.dentalcentercuernavaca.com`.

1. Crea el subdominio y activa el certificado HTTPS. Asígnale una carpeta propia como raíz pública, distinta de la de WordPress.
2. Descarga el ZIP de la rama `despliegue-php80` y extráelo. Sube el **contenido** de la carpeta extraída a la raíz pública del subdominio. Incluye los archivos ocultos `.htaccess`. Al terminar, `index.php`, `application/`, `system/` y `theme/` deben estar directamente dentro de esa raíz.
3. En el panel del hosting, crea una base MySQL y un usuario exclusivo. Asigna el usuario a esa base. Importa el respaldo SQL de la versión antigua. El código se conecta por `mysqli` a `localhost`. Si el panel agrega un prefijo a la base o al usuario, usa los nombres completos que muestra.
4. En el servidor, edita `application/config/deploy.php`. Pon la URL HTTPS del subdominio en `base_url` y los valores del panel en `db_name`, `db_user` y `db_password`. La contraseña debe escaparse como una cadena PHP entre comillas simples, usando `\\` para una barra inversa y `\'` para un apóstrofo. Si tienes la clave de cifrado original y necesitas leer datos cifrados de esa instalación, ponla en `encryption_key`. Guarda las credenciales únicamente en el hosting.
5. En el selector de PHP del subdominio, activa `mysqli`, `mbstring`, `ctype`, `session` y `openssl`. Para el gestor de archivos comprueba también `gd`, `fileinfo` y `exif`. En Apache habilita `mod_rewrite` y permite las directivas de los `.htaccess`. Si usas Nginx, pide al proveedor las reglas equivalentes, incluida la prohibición de acceso directo a `application/` y `system/`.
6. PHP debe poder escribir en `application/cache/` para las sesiones. Si vas a usar el CMS para subir medios, dale escritura a PHP en los directorios de carga que utilice. En una ventana privada, comprueba portada, `/tratamientos`, `/blog` y el acceso a `/cms/login`. Actualiza las URL de `sitemap.xml` al subdominio si vas a enviar ese sitemap para indexación.

## Base de datos y servicios

- `application/config/deploy.php` es el archivo que editas para el sitio principal. `application/config/database.php` lee esos valores. Puedes dejar `localhost` tal como está.
- Los archivos del repositorio no contienen una exportación SQL localizada. La configuración de conexión no incluye las tablas ni sus registros. El respaldo original sigue siendo necesario para recuperar las entradas, comentarios y cuentas.
- La solicitud de cita usa el formulario externo de Wufoo que venía en el código. Valida el flujo con acceso a la cuenta correspondiente. El método interno de alertas antispam usa `DENTAL_SMTP_USER` y `DENTAL_SMTP_PASSWORD` si se habilita.
- `at/` es otra copia, con CodeIgniter 2.2.6 y configuración separada. Mantén esa carpeta fuera de la raíz pública si solo quieres usar el sitio principal. El gestor de archivos, las tarjetas digitales, el envío externo y esa copia requieren pruebas propias antes de usarlos.

## Qué se probó

Con PHP 8.0.8 y MariaDB local de prueba cargaron la portada, Nosotros, Tratamientos, Promociones, Cosmética, Radiología, la portada del blog con tablas de prueba vacías y la pantalla de acceso al CMS. La prueba no usó las tablas ni los registros originales, y queda pendiente repetirla con el respaldo y la configuración de tu hosting.
