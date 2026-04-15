# Prueba Técnica PHP - Duacode

Aplicación de gestión de equipos y jugadores desarrollada en PHP plano con arquitectura MVC.

## 📋 Requisitos

- **PHP 8.1** o superior
- **MariaDB 10.1** o superior (o MySQL equivalente)
- **Git** para control de versiones
- Servidor web (Apache, Nginx, etc.)

## 🚀 Instalación

### 1. Clonar el repositorio

```bash
git clone git@github.com:Nijirod/prueba_tecnica.git
cd prueba_tecnica
```

### 2. Configurar la base de datos

#### Opción A: Importar el archivo SQL

```bash
mysql -u root -p < database.sql
```

#### Opción B: Crear manualmente

1. Abre tu cliente MySQL/MariaDB (phpMyAdmin, MySQL Workbench, etc.)
2. Ejecuta el contenido del archivo `database.sql`

### 3. Configurar credenciales de BD

Edita `config/database.php` con tus credenciales:

```php
return [
    'host' => '127.0.0.1',      // Tu host
    'dbname' => 'prueba_tecnica', // Nombre de la BD
    'user' => 'root',             // Tu usuario
    'password' => '',             // Tu contraseña
];
```

### 4. Ejecutar en servidor local

```bash
php -S localhost:8000 -t public/
```

Accede a: `http://localhost:8000`

## 📂 Estructura del Proyecto

```
prueba_tecnica/
├── config/
│   └── database.php           # Configuración de BD
├── public/
│   └── index.php              # Punto de entrada
├── src/
│   ├── Controller/
│   │   ├── TeamController.php
│   │   └── PlayerController.php
│   ├── Model/
│   │   ├── Team.php
│   │   └── Player.php
│   ├── Repository/
│   │   ├── TeamRepository.php
│   │   └── PlayerRepository.php
│   ├── Infrastructure/
│   │   ├── Database.php
│   │   └── Router.php
│   └── View/
│       ├── team/
│       │   ├── list.php
│       │   ├── create.php
│       │   └── detail.php
│       └── player/
│           └── edit.php
├── database.sql               # Estructura de la BD
└── README.md                  # Este archivo
```

## 🎯 Funcionalidades

### Ejercicio 1: Gestión de Equipos

- ✅ Crear equipos con formulario validado (cliente y servidor)
- ✅ Campos: nombre, ciudad, deporte (desplegable), fecha
- ✅ Listar todos los equipos
- ✅ Ver información detallada de cada equipo
- ✅ Visualización del capitán actual del equipo

### Ejercicio 2: Gestión de Jugadores

- ✅ Crear jugadores asociados a un equipo
- ✅ Campos: nombre, número, equipo, capitán (opcional)
- ✅ Números únicos por equipo
- ✅ Solo un capitán por equipo
- ✅ Editar datos de jugadores
- ✅ Eliminar jugadores
- ✅ Tabla de jugadores en la página del equipo

## 🏗️ Arquitectura

El proyecto sigue el patrón **Model-View-Controller (MVC)**:

- **Models**: `Team` y `Player` - Representan las entidades del negocio
- **Controllers**: `TeamController` y `PlayerController` - Manejan la lógica de solicitudes
- **Repositories**: Acceso a datos mediante PDO
- **Views**: Templates PHP para la presentación
- **Infrastructure**: Router y configuración de BD

## 🔐 Control de Versiones

El proyecto utiliza Git con las siguientes ramas:

- `main` - Rama principal con el Ejercicio 1 completado
- `feature/players` - Rama de desarrollo para el Ejercicio 2 (ya fusionada)

## 💾 Base de Datos

### Tabla: teams

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT | Identificador único (Auto-increment) |
| name | VARCHAR(255) | Nombre del equipo |
| city | VARCHAR(255) | Ciudad (opcional) |
| sport | VARCHAR(100) | Deporte (opcional) |
| created_at | DATE | Fecha de creación |

### Tabla: players

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT | Identificador único (Auto-increment) |
| name | VARCHAR(255) | Nombre del jugador |
| number | INT | Número de jugador (opcional, único por equipo) |
| team_id | INT | ID del equipo (FK) |
| is_captain | TINYINT(1) | ¿Es capitán? (0=No, 1=Sí) |

## 🛠️ Tecnologías Utilizadas

- **PHP 8.1+** - Lenguaje de servidor
- **PDO** - Acceso a base de datos
- **HTML5** - Estructura web
- **CSS3** - Estilos
- **Git** - Control de versiones
- **MariaDB/MySQL** - Base de datos

## 📝 Validaciones

### Lado del cliente (HTML5)
- Campos obligatorios marcados con `required`
- Validación de tipos de entrada

### Lado del servidor (PHP)
- Validación de campos vacíos
- Validación de números únicos por equipo
- Validación de un único capitán por equipo
- Números no negativos
- Prevención de SQL Injection (uso de prepared statements)

## 📄 Licencia

Este proyecto es una prueba técnica para Duacode.

## 👤 Autor

Nicolás Jiménez Rodríguez

---

**Última actualización**: Abril 2026
