# Sistema Web de Gestión de Clientes y Proyectos - TecnoSoluciones S.A.

Proyecto final del curso **Backend Developer Web**. El sistema permite administrar clientes y proyectos mediante una aplicación web desarrollada con **PHP, MySQL, PDO, POO y MVC**.

## Funcionalidades

- Login seguro con `password_hash()` y `password_verify()`.
- Registro de usuarios.
- CRUD completo de clientes.
- CRUD completo de proyectos.
- Relación cliente-proyecto en MySQL.
- Conexión segura con base de datos usando PDO y consultas preparadas.
- Arquitectura MVC separando modelos, controladores y vistas.
- Reportes PDF de clientes y proyectos.
- Diseño responsive para escritorio y móvil.
- Mensajes de confirmación y error.

## Estructura del proyecto

```text
tecnosoluciones-proyectos/
├── config/
│   └── Database.php
├── controllers/
│   ├── AuthController.php
│   ├── ClienteController.php
│   ├── DashboardController.php
│   ├── ProyectoController.php
│   └── ReporteController.php
├── database/
│   └── schema.sql
├── lib/
│   ├── Controller.php
│   └── SimplePDF.php
├── models/
│   ├── Cliente.php
│   ├── Proyecto.php
│   └── User.php
├── public/
│   ├── index.php
│   └── assets/
│       ├── css/styles.css
│       └── js/app.js
├── views/
│   ├── auth/
│   ├── clientes/
│   ├── dashboard/
│   ├── layout/
│   └── proyectos/
├── .htaccess
├── composer.json
└── README.md
```

## Instalación

1. Copiar la carpeta del proyecto dentro de `htdocs` si se usa XAMPP, o abrirla desde VS Code.
2. Crear la base de datos importando el archivo:

```text
database/schema.sql
```

3. Revisar los datos de conexión en:

```text
config/Database.php
```

Por defecto está configurado así:

```php
host: localhost
base de datos: tecnosoluciones_db
usuario: root
contraseña: vacía
```

4. Ejecutar el servidor local desde la raíz del proyecto:

```bash
php -S localhost:8000 -t public
```

5. Abrir en el navegador:

```text
http://localhost:8000
```

## Credenciales de prueba

```text
Correo: admin@tecnosoluciones.com
Contraseña: admin123
```

## Módulos implementados

### Autenticación
Permite iniciar sesión y registrar usuarios. Las contraseñas se guardan cifradas usando funciones nativas de PHP.

### Clientes
Permite agregar, visualizar, editar y eliminar clientes. Los datos se almacenan en MySQL usando PDO.

### Proyectos
Permite registrar proyectos asociados a un cliente, con fechas, estado, presupuesto y descripción.

### Reportes PDF
El sistema genera reportes PDF de clientes y proyectos desde el menú superior.

## Caso práctico resuelto

La empresa TecnoSoluciones S.A. necesitaba un sistema web para gestionar clientes y proyectos de manera remota, segura y organizada. Esta propuesta resuelve el problema mediante una plataforma web con autenticación, gestión de datos, conexión segura a MySQL y generación de reportes PDF para gerencia.

## Autor

JOSE EDWIN INFANTE ARCE
