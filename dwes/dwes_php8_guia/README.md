# DWES · PHP 8 — Guía Interactiva y Ejercicios Resueltos

Proyecto web organizado por responsabilidades separando **HTML**, **CSS**, **JavaScript** y **PHP**.

## Estructura de carpetas

```text
dwes_php8_guia/
├── index.html                        # Versión estática (doble clic, sin servidor)
├── index.php                         # Versión modular PHP (php -S localhost:8000)
├── README.md                         # Esta guía de uso
├── css/
│   ├── variables.css                 # Tokens de color (modo oscuro por defecto + modo claro)
│   ├── layout.css                    # Sidebar, topbar, hero y diseño responsive
│   ├── components.css                # Tarjetas, mapa mental, simulador y acordeones
│   └── syntax.css                    # Paleta de resaltado de sintaxis
├── js/
│   ├── highlighter.js                # Resaltador de sintaxis single-pass (PHP, HTML, Bash)
│   ├── mindmap.js                    # Mapa mental interactivo plegable
│   ├── simulator.js                  # Simulador educativo de Cookies, Sesiones y HTTP
│   └── app.js                        # Tema, buscador, filtros, copiar código y progreso
└── php/
    ├── config.php                    # Constantes globales y rutas
    ├── includes/helpers.php          # Funciones h(), renderCode(), renderFileCode()
    ├── data/
    │   ├── temario.php               # Estructura de unidades para sidebar y mapa mental
    │   └── ejercicios.php            # Metadatos de todos los ejercicios prácticos
    ├── layout/
    │   ├── header.php                # Cabecera HTML, barra superior y sidebar
    │   └── footer.php                # Pie de página y carga de scripts
    ├── secciones/                    # Vistas PHP por unidad (U1, U2, U3, U4, mapa mental, práctica)
    ├── ejemplos/                     # Scripts PHP independientes de teoría (cookies, sesiones, autoload, excepciones)
    └── ejercicios/
        ├── u2_fundamentos/           # 206, 207, 226–228, 237–238
        ├── u3_poo/                   # 301–314 (Empleado → Trabajador → Empresa → JSerializable)
        ├── videoclub/                # Proyecto Videoclub completo PSR-4 (334–337)
        └── u4_sesiones_cookies/      # Prácticas comentadas 401–404
```

## Cómo ejecutarlo

### Opción 1: Sin servidor (solo ver la guía)
Abre `index.html` directamente haciendo doble clic en tu navegador. Los estilos (`css/`) y la interactividad (`js/`) siguen completamente separados.

### Opción 2: Con el servidor embebido de PHP 8
En una terminal dentro de `dwes_php8_guia/`:
```bash
php -S localhost:8000
```
Luego abre:
- Guía modular PHP: `http://localhost:8000/index.php`
- Ejemplos independientes: `http://localhost:8000/php/ejemplos/cookies_basico.php`
- Sesiones login/logout: `http://localhost:8000/php/ejemplos/sesiones_login_logout.php`
- Proyecto Videoclub (CLI o navegador): `http://localhost:8000/php/ejercicios/videoclub/inicio.php`
- Ejercicios U2/U4: `http://localhost:8000/php/ejercicios/u2_fundamentos/206anyos.php?edad=33`

### Ejecutar scripts por consola (CLI)
```bash
php php/ejercicios/videoclub/inicio.php
php php/ejemplos/excepciones_spl.php
```
