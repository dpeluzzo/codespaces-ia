---
applyTo: '**'
---

# Instrucciones del Proyecto - Desarrollo de Plugins WordPress

## 📌 Contexto del Proyecto

Este repositorio es un **entorno de desarrollo y demostración para plugins de WordPress** alojado en **GitHub Codespaces**, utilizando **Docker Compose** como infraestructura.

### Infraestructura

- **WordPress**: Instancia accesible en `http://localhost:8080` (puerto 8080)
- **MySQL 8.0**: Base de datos que almacena toda la información de WordPress (puerto 3306)
- **phpMyAdmin**: Herramienta de gestión de base de datos en `http://localhost:8081` (puerto 8081)
- **GitHub Codespaces**: Entorno de desarrollo en la nube con Docker preconfigurado

La configuración se levanta automáticamente mediante `docker-compose.yml` y `.devcontainer/devcontainer.json`, sin intervención manual adicional.

### Estructura de Plugins

Todos los plugins personalizados y de demostración **deben ubicarse en la carpeta `plugins-demo/`**. Esta carpeta está mapeada como volumen en el contenedor de WordPress, permitiendo desarrollo en tiempo real sin recompilaciones.

---

## 🛠️ Estándar de Desarrollo para Plugins

Cuando desarrolles un nuevo plugin en este repositorio, sigue estos cinco principios esenciales:

1. **Encabezado de Plugin Válido**: El archivo principal debe incluir un encabezado con metadatos requeridos por WordPress (nombre, descripción, autor, versión). Esto permite que WordPress detecte e identifique correctamente el plugin.

2. **Código Aislado con Prefijo Único**: Encapsula toda la lógica dentro de funciones o clases con un prefijo único (ej: `miempresa_`, `demo_`) para evitar conflictos de nombres en el espacio global y mejorar la mantenibilidad.

3. **Comentarios en Inglés**: Documenta el código con comentarios claros en inglés. Esto facilita la colaboración internacional y mantiene consistencia en proyectos de código abierto.

4. **Traducción de Textos Visibles**: Usa funciones de traducción `__()` o `_e()` en todos los strings destinados al usuario. Esto permite localizar el plugin a otros idiomas sin modificar el código fuente.

5. **Seguridad WordPress**: Implementa buenas prácticas de seguridad: sanitiza datos de entrada con `sanitize_text_field()`, `intval()`, etc.; escapa datos de salida con `esc_html()`, `esc_attr()`, `wp_kses_post()`; y verifica nonces antes de procesar acciones del usuario.

---

## 📝 Notas para Desarrollo de IA

Al generar código para plugins en este proyecto:
- Sigue siempre el estándar de los 5 principios anteriores
- Asegúrate de que el código sea compatible con WordPress 6.0+
- Utiliza constantes de WordPress como `ABSPATH`, `WP_CONTENT_DIR`, etc.
- Evita `require_once` sin verificar antes si `ABSPATH` está definido
- Proporciona ejemplos de uso o documentación en los comentarios del código