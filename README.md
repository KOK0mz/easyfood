# 🍽️ EasyFood - Sistema de Pedidos de Restaurantes

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql" alt="MySQL">
  <img src="https://img.shields.io/badge/TailwindCSS-4.0-06B6D4?style=for-the-badge&logo=tailwindcss" alt="TailwindCSS">
</p>

## 📖 Acerca del Proyecto

EasyFood es una aplicación web moderna desarrollada con Laravel 12 que permite a los usuarios navegar por restaurantes, seleccionar platos y realizar pedidos de manera intuitiva. El sistema incluye funcionalidades avanzadas como facturación electrónica con SUNAT y procesamiento automático de órdenes.

### ✨ Características Principales

- 🏪 **Gestión de Restaurantes**: Visualización de restaurantes con sus platos disponibles
- 🛒 **Sistema de Pedidos**: Carrito interactivo con cálculo automático de totales
- 📄 **Facturación Electrónica**: Generación de boletas electrónicas compatibles con SUNAT
- ⚡ **Procesamiento Automático**: Cambio automático de estado de pedidos usando Events & Listeners
- 🎨 **Interfaz Moderna**: Diseño responsivo con TailwindCSS
- 🔐 **Autenticación**: Sistema de usuarios con Laravel Fortify
- 📊 **Estados de Pedido**: Seguimiento completo del estado de las órdenes

## 🛠️ Tecnologías Utilizadas

- **Backend**: Laravel 12, PHP 8.2+
- **Base de Datos**: MySQL 8.0
- **Frontend**: Blade Templates, TailwindCSS, JavaScript
- **Autenticación**: Laravel Fortify
- **Facturación**: Greenter (SUNAT)
- **PDF**: DomPDF
- **Queue System**: Laravel Queues para procesamiento asíncrono

## 🚀 Instalación y Configuración

### Prerrequisitos

- PHP 8.2 o superior
- Composer
- MySQL 8.0
- Node.js y NPM

### Pasos de Instalación

1. **Clonar el repositorio**
```bash
git clone <url-del-repositorio>
cd easyfood
```

2. **Instalar dependencias de PHP**
```bash
composer install
```

3. **Instalar dependencias de Node.js**
```bash
npm install
npm run build
```

4. **Configurar el archivo de entorno**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Configurar la base de datos en `.env`**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=easyfood
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña

QUEUE_CONNECTION=database
```

6. **Ejecutar migraciones y seeders**
```bash
php artisan migrate --seed
```

7. **Iniciar el servidor de desarrollo**
```bash
composer run dev
```

## 🗂️ Estructura del Proyecto

```
app/
├── Events/
│   └── OrderCreated.php           # Evento disparado al crear orden
├── Http/Controllers/
│   ├── OrderController.php        # Controlador de pedidos
│   └── RestaurantController.php   # Controlador de restaurantes
├── Listeners/
│   └── ProcessOrderAfterCreation.php # Listener para procesar órdenes
├── Models/
│   ├── Dish.php                   # Modelo de platos
│   ├── Order.php                  # Modelo de pedidos
│   ├── OrderDetail.php            # Modelo de detalles de pedido
│   ├── Restaurant.php             # Modelo de restaurantes
│   └── User.php                   # Modelo de usuarios
├── Services/
│   └── SunatService.php           # Servicio de facturación SUNAT
└── OrderStatus.php               # Enum de estados de pedido
```

## 🔄 Flujo de la Aplicación

1. **Navegación**: El usuario navega por los restaurantes disponibles
2. **Selección**: Selecciona platos y calcula el total automáticamente
3. **Pedido**: Crea el pedido con estado `pending`
4. **Procesamiento Automático**: 
   - Se dispara el evento `OrderCreated`
   - Después de 5 segundos, cambia a estado `preparing`
   - Se genera y envía la boleta a SUNAT (simulado)
5. **Seguimiento**: Usuario puede ver el estado y descargar la boleta

## 📋 Funcionalidades Detalladas

### Sistema de Pedidos
- Selección múltiple de platos con checkboxes
- Cálculo automático de totales con JavaScript
- Validación de formularios antes del envío
- Botón deshabilitado hasta seleccionar platos

### Facturación Electrónica
- Generación de XML compatible con SUNAT
- Cálculo correcto de IGV (18%)
- Numeración correlativa por restaurante
- Descarga de boletas en PDF y XML

### Estados de Pedido
- `pending`: Pedido recién creado
- `preparing`: En preparación (automático después de 5s)
- `delivering`: En camino
- `completed`: Completado
- `canceled`: Cancelado

## 📝 Comandos Útiles

```bash
# Limpiar caches
php artisan optimize:clear

# Reejecutar migraciones
php artisan migrate:fresh --seed

# Ver logs en tiempo real
tail -f storage/logs/laravel.log

# Verificar estado de las colas
php artisan queue:work --verbose
```

## 🤝 Contribución

Este proyecto fue desarrollado como parte de una prueba técnica demostrando:

- ✅ Arquitectura MVC bien estructurada
- ✅ Uso de Events & Listeners para desacoplamiento
- ✅ Integración con servicios externos (SUNAT)
- ✅ Manejo de colas para procesamiento asíncrono
- ✅ Interfaz de usuario moderna e intuitiva
- ✅ Buenas prácticas de Laravel


---

**Desarrollado con ❤️ usando Laravel 12**
