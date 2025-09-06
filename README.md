# Sistema de Gestión de Proyectos

Este proyecto fue desarrollado para la evaluación de Desarrollo de Software Web. Es una aplicación que permite administrar proyectos de una empresa usando Laravel como framework principal.

## ¿Qué hace esta aplicación?

Básicamente es un sistema donde puedes crear, ver, editar y eliminar proyectos. Cada proyecto tiene información como:
- Nombre del proyecto
- Descripción de lo que se va a hacer
- Cliente que lo solicita
- Fechas de inicio y fin
- Presupuesto estimado
- Quien lo va a manejar
- En qué estado está (planificación, en progreso, completado, etc.)

## Cómo usar el sistema

1. Abre una terminal en la carpeta del proyecto
2. Ejecuta: `php artisan serve`
3. Ve a: http://127.0.0.1:8000/demo.html
4. Usa este usuario para entrar:
   - Email: admin@gestionproyectos.com
   - Contraseña: password

### Funciones disponibles:
- **Ver todos los proyectos** que ya están registrados
- **Agregar nuevos proyectos** llenando un formulario
- **Editar proyectos existentes** si necesitas cambiar algo
- **Eliminar proyectos** que ya no necesites

## Tecnología usada

- **PHP 8.2** - El lenguaje de programación
- **Laravel 11** - El framework que hace que todo funcione
- **SQLite** - La base de datos 
- **Laravel Sanctum** - Para que solo usuarios autorizados puedan usar el sistema

## Estructura del proyecto

Lo más importante está en:
- `app/Models/Project.php` - Define cómo es un proyecto
- `app/Http/Controllers/ProjectController.php` - Maneja todas las operaciones con proyectos
- `database/migrations/` - Crea las tablas en la base de datos
- `routes/api.php` - Define las URLs de la API
- `public/demo.html` - La interfaz web para probar todo

## Datos de prueba

El sistema viene con algunos proyectos de ejemplo ya creados para que puedas probar todas las funciones sin tener que crear todo desde cero.

## Uso directo de la API

También se puede usar Postman o cualquier cliente HTTP para probar las funciones. Hay que hacer login primero en `/api/login` y luego usar el token para acceder a `/api/projects`.

---

*Desarrollado para el ramo de Desarrollo de Software Web - Instituto San Sebastián - Septiembre 2025*
