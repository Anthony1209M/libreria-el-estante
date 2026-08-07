# Librería El Estante — Proyecto Final Programación Web 3

Portal web que permite consultar el listado de libros y autores de una
librería online, y enviar mensajes a través de un formulario de contacto.

Tecnologías: **HTML, CSS, JavaScript, PHP (PDO) y MySQL**, con **Bootstrap 5**.

---

## 1. Estructura del proyecto

```
libreria-online/
├── config/
│   └── conexion.php        Conexión PDO a la base de datos
├── includes/
│   ├── header.php          Menú de navegación (se incluye en cada página)
│   └── footer.php          Pie de página
├── css/
│   └── estilos.css         Estilos propios del portal
├── js/
│   └── script.js           Validaciones y filtros en el navegador
├── sql/
│   └── dblibreria.sql      Base de datos original + tabla "contacto"
├── index.php                Página de inicio (estadísticas y destacados)
├── libros.php                Listado de libros (con filtro por GET)
├── autores.php               Listado de autores (con búsqueda por GET)
└── contacto.php               Formulario de contacto (POST + PDO)
```

## 2. Requisitos técnicos cubiertos

| Requisito del proyecto | Dónde se implementa |
|---|---|
| Conexión y consultas con PDO | `config/conexion.php` y todas las páginas |
| `GET` | Filtros de `libros.php` (`?buscar=`, `?tipo=`) y `autores.php` (`?buscar=`) |
| `POST` | Envío del formulario en `contacto.php` |
| `foreach` | Recorrido de libros, autores y destacados en las 3 páginas |
| `COUNT()` (SQL) | Estadísticas de `index.php` (total de libros, autores, editoriales) |
| `count()` (PHP) | Total de resultados en `libros.php` y `autores.php` |
| Tabla `contacto` | Creada en `sql/dblibreria.sql`, se llena desde `contacto.php` |
| Todo en español | Textos, etiquetas y mensajes de validación |

> **Nota sobre la tabla `contacto`:** la consigna original lista los campos
> como `(id, fecha, correo, correo, nombre, asunto, comentario)`, con
> "correo" repetido dos veces (probable error de tipeo). Se implementó como
> `(id, fecha, nombre, correo, asunto, comentario)`, que es lo que
> corresponde a un formulario de contacto real. Si tu profesor exige el
> nombre exacto de los campos, avísame y lo ajusto.

## 3. Instalación local (para probarlo en tu PC)

1. Instala un entorno con PHP + MySQL: **XAMPP**, **Laragon** o **WampServer**.
2. Copia la carpeta `libreria-online` dentro de `htdocs` (XAMPP) o `www` (Laragon).
3. Abre phpMyAdmin y crea la base importando el archivo `sql/dblibreria.sql`
   (ya incluye `CREATE DATABASE` y la tabla `contacto`).
4. Revisa `config/conexion.php`: por defecto usa usuario `root` sin
   contraseña, que es lo típico en XAMPP/Laragon. Ajusta si tu instalación
   es distinta.
5. Abre en el navegador: `http://localhost/libreria-online/index.php`