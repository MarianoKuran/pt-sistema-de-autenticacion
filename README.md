## 🧩 Sistema de Autenticación — Prueba Técnica
Este proyecto implementa un sistema completo de autenticación de usuarios utilizando Laravel 11, Livewire 3 y Alpine.js, cumpliendo los requisitos solicitados en la prueba técnica.

#### Características principales
- Registro e inicio de sesión sin scaffolding automático.
- Validaciones con Form Requests.
- Manejo de mensajes reactivos y loaders.
- Recuperación de contraseña con código de verificación.
- Rutas protegidas con middleware de autenticación.
- Pruebas unitarias y funcionales básicas con PHPUnit.

#### Tecnologías principales
Laravel 11
Livewire 3
Alpine.js
Bootstrap 5
PHPUnit
MySQL

### Requisitos previos
PHP >= 8.2
Composer
Node.js y NPM
MySQL
Git

### Instalación y configuración

1. Clonar el repositorio
```
git clone https://github.com/MarianoKuran/pt-sistema-de-autenticacion.git
cd pt-sistema-de-autenticacion
```


2. Instalar dependencias
```
composer install
npm install
```

3. Configurar el entorno
```
cp .env.example .env
php artisan key:generate
```

4. Luego configurar la base de datos y keys para recaptcha en .env:
```
DB_DATABASE=nombre_base
DB_USERNAME=usuario
DB_PASSWORD=contraseña
```

5. Ejecutar migraciones
```
php artisan migrate

```
6. Levantar el servidor
```
php artisan serve
```