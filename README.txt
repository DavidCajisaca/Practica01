# Cafetería New Start — Sitio Web y Formulario de Contacto

Aplicación web desarrollada en HTML5, CSS3, PHP y MySQL para la temática Cafeteria New Start, que integra un catalogo navegable de bebidas de temporada, contenido multimedia y un modulo de contacto con validación en servidor, almacenamiento mediante consultas preparadas y consulta de registros.

## Estructura del proyecto

```text
Proyecto 1/
─ index.html                  # Pagina principal con navegación, catálogo, listas, tablas y video
─ contacto.php                # Formulario de contacto con mensajes de validación
─ procesar.php                # Validación en servidor e inserción en MySQL (consultas preparadas)
─ consultar_mensajes.php      # Consulta y listado tabular de mensajes almacenados
─ css/
   estilos.css             # Hoja de estilos externa (tipografía, Flexbox, formularios, tablas)
─ paginas/
  ─ pagina 1.html           # Detalle: Toffe Nut
  ─ pagina 2.html           # Detalle: Cranberry Mocha
  ─ pagina 3.html           # Detalle: Hazelnut Caramel
  ─ pagina 4.html           # Detalle: Red Velvet
  ─ pagina 5.html           # Detalle: Caramel Macchiato
─ img/, img 2/, img 3/, img 4/, img 5/   # Imágenes de productos
─ video/
  ─ cafeteria.mp4           # Video demostrativo de la cafetería
─ sql/
  ─ cafeteria_db.sql        # Script de creación de base de datos y tabla mensajes