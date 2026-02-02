# AgroNova S.A.C. - Sistema de Control y Seguimiento de Inventario

## Descripción del Proyecto
AgroNova S.A.C. es una solución web integral diseñada para optimizar la gestión de inventarios y procesos logísticos de la empresa. El sistema permite un control preciso del stock, gestión de ventas, autenticación de usuarios y generación de reportes detallados, resolviendo problemas de pérdida de información y desabastecimiento.

## Arquitectura
El proyecto sigue el patrón de diseño **MVC (Modelo-Vista-Controlador)** para garantizar la escalabilidad, mantenibilidad y una clara separación de responsabilidades.

- **Modelo**: Gestiona la lógica de negocio y la interacción con la base de datos (MySQL).
- **Vista**: Interfaz de usuario desarrollada con HTML, CSS y JavaScript.
- **Controlador**: Actúa como intermediario, procesando las solicitudes del usuario y coordinando los modelos y las vistas.

## Stack Tecnológico
- **Lenguaje**: PHP / Node.js
- **Base de Datos**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Arquitectura**: MVC

## Estructura de Directorios
```text
/
├── docs/               # Documentación detallada (Arquitectura, Flujos)
├── src/                # Código fuente del sistema
│   ├── Config/         # Configuraciones (Base de datos, constantes)
│   ├── Controllers/    # Controladores de la aplicación
│   ├── Models/         # Modelos de datos y lógica de negocio
│   ├── Views/          # Plantillas de la interfaz de usuario
│   └── Public/         # Archivos públicos (CSS, JS, imágenes)
│       ├── css/
│       └── js/
├── tests/              # Pruebas unitarias y de integración
└── index.html          # Presentación del proyecto
```

## Flujos Principales
Los flujos detallados se encuentran en `docs/SEQUENCE_FLOWS.md`, cubriendo:
1. Autenticación de Usuarios.
2. Gestión de Inventario (CRUD).
3. Procesamiento de Ventas.

## Instalación y Configuración
*(Instrucciones futuras para el despliegue)*
