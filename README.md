# Sistema Web de la Posta de Salud Comunitaria

**Proyecto académico:** Desarrollo de un sistema web para la gestión de atención médica.

## Datos del estudiante

- **Estudiante:** Germán Chillihuani Gonzalo
- **Institución:** Instituto de Educación Superior Público Túpac Amaru
- **Programa de estudios:** Desarrollo de Sistemas de Información
- **Docente:** Ing. Timoteo Calderón Letona
- **Curso:** Tecnología Backend
- **Año:** 2026

## Descripción del proyecto

El Sistema Web de la Posta de Salud Comunitaria permitirá gestionar la información de los pacientes, el personal médico, las citas y las atenciones médicas, facilitando la organización de los servicios de salud.

## Tecnologías utilizadas

- Laravel 13
- PHP 8.3
- PostgreSQL 17
- HTML5
- CSS3
- Git y GitHub

## Módulos del sistema

- Gestión de pacientes.
- Gestión del personal médico.
- Registro de citas médicas.
- Registro de atenciones médicas.

## Base de datos

- **Motor:** PostgreSQL
- **Nombre:** posta_salud

## Instalación del proyecto

1. Clonar el repositorio:

   `git clone https://github.com/GER-man21/posta-salud.git`

2. Ingresar a la carpeta:

   `cd posta-salud`

3. Instalar las dependencias:

   `composer install`

4. Copiar el archivo de configuración:

   `copy .env.example .env`

5. Generar la clave de la aplicación:

   `php artisan key:generate`

6. Configurar las credenciales de PostgreSQL en el archivo `.env`.

7. Ejecutar las migraciones:

   `php artisan migrate`

8. Iniciar el servidor:

   `php artisan serve`

## Autor

Germán Chillihuani Gonzalo – Cusco, Perú – 2026
 
 ## Datos de prueba

Para generar la base de datos con registros de prueba, ejecutar:

```bash
php artisan migrate:fresh --seed
```

### Usuarios de prueba

| Usuario | Rol | Contraseña |
|---|---|---|
| admin@posta.test | administrador | password |
| medico@posta.test | personal_medico | password |
| recepcion@posta.test | recepcion | password |

**Nota:** Estos usuarios son únicamente para el entorno de desarrollo y pruebas.