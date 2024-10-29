# Laravel Backend - Flujo de Caja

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


## Documentacion
- [Laravel Oficial](https://laravel.com/)
- [Laravel Orion](https://tailflow.github.io/laravel-orion-docs/)
- [Laravel Permission](https://spatie.be/docs/laravel-permission/v6/introduction)

## Environment Variables

Para ejecutar este proyecto, deberá añadir las siguientes variables de entorno a su archivo .env

Esta variables se genera a traves del siguiente comando
`API_KEY`

```bash
    php artisan key:generate
```

Debe de modificar la conexion a la base de datos a utilizar con las siguientes variables
`DB_CONNECTION` - Tipo de conexion
`DB_HOST` - Direccion donde esta alojada la DB
`DB_PORT` - Puerto asignado para conexion a la DB
`DB_DATABASE` - Nombre de la base de datos
`DB_USERNAME` - Usuario asignado para conectarse a la DB
`DB_PASSWORD` - Contraseña correspondiente al Usuario
