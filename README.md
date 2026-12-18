# 🏋️ Gym

Sistema web para la gestión de un gimnasio, desarrollado con Laravel y Livewire. Proyecto personal en desarrollo.

## Características

- Interfaz de estilo oscuro con acento de color configurable según el gimnasio
- [Módulo que ya funciona, ej. gestión de socios]
- [Módulo que ya funciona, ej. membresías]
- [Módulo que ya funciona, ej. control de asistencias]

## Tecnologías

- Laravel
- Livewire
- MySQL
- Git

## Instalación

1. Clona el repositorio:
   `git clone https://github.com/ls-dev-beep/gym.git`
2. Instala las dependencias:
   `composer install` y `npm install`
3. Copia el archivo de entorno y genera la llave:
   `cp .env.example .env` y `php artisan key:generate`
4. Configura la conexión a MySQL en `.env`.
5. Ejecuta las migraciones:
   `php artisan migrate`
6. Inicia el proyecto:
   `php artisan serve`

## Próximamente

- Pasarela de pagos: transferencia, tarjeta en línea y cobro con terminal física

## Autor

Luis Santiago Fabián Tejocote
Estudiante de Informática Administrativa · UAEMEX
