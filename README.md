# Flujo de Caja - Backend
<p align="left">
    <a href="https://www.php.net/" target="_blank">
        <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
    </a>
    <a href="https://laravel.com/" target="_blank">
        <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel" />
    </a>
    <a href="https://www.postgresql.org/" target="_blank">
        <img src="https://img.shields.io/badge/PostgreSQL-336791?style=for-the-badge&logo=postgresql&logoColor=white" alt="PostgreSQL" />
    </a>
    <a href="https://tailflow.github.io/laravel-orion-docs/" target="_blank">
        <img src="https://img.shields.io/badge/Orion-0F6FFF?style=for-the-badge" alt="Laravel Orion" />
    </a>
    <a href="https://spatie.be/docs/laravel-permission/v6/introduction" target="_blank">
        <img src="https://img.shields.io/badge/Spatie%20Permission-4E44CE?style=for-the-badge" alt="Spatie Permission" />
    </a>
</p>


## Despliegue del proyecto

- Instalar dependencias

```bash
    composer install
```
- (Configurar la conexion de la base de datos)
Ejecutar migraciones y registros por defectos

```bash
    php artisan migrate --seed
```
- Iniciar servidor de desarrollo
``` bash
    php artisan serve
```


## Environment Variables

Para ejecutar este proyecto, deberá añadir las siguientes variables de entorno a su archivo .env

Esta variables se genera a traves del siguiente comando
`API_KEY`

```bash
    php artisan key:generate
```

Debe de modificar la conexion a la base de datos a utilizar con las siguientes variables
- `DB_CONNECTION` - Tipo de conexion
- `DB_HOST` - Direccion donde esta alojada la DB
- `DB_PORT` - Puerto asignado para conexion a la DB
- `DB_DATABASE` - Nombre de la base de datos
- `DB_USERNAME` - Usuario asignado para conectarse a la DB
- `DB_PASSWORD` - Contraseña correspondiente al Usuario
