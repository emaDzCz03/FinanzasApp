# Finanzas Personales

Aplicación web de control de finanzas personales desarrollada con **Laravel** bajo el patrón **MVC**. Permite registrar ingresos y gastos, definir presupuestos mensuales por categoría, crear metas de ahorro y consultar reportes con gráficas.

## Módulos

- **Autenticación y perfil:** registro, inicio de sesión, cambio de contraseña y preferencia de moneda (MXN, USD, EUR).
- **Categorías y transacciones:** CRUD completo con filtros por fecha, categoría y tipo, y paginación.
- **Presupuestos:** límite mensual por categoría con indicador de porcentaje consumido.
- **Metas de ahorro:** objetivos con fecha límite y abonos con progreso porcentual.
- **Reportes:** resumen mensual (ingresos vs. gastos vs. ahorro neto) y gráficas estadísticas.

Cada usuario solo puede ver y modificar su propia información (aislamiento mediante Policies).

## Tecnologías

- PHP 8.2 o superior
- Laravel 11 (o la versión indicada en `composer.json`)
- MariaDB / MySQL
- Blade + Tailwind CSS (Laravel Breeze) + Vite
- Chart.js para las gráficas

## Requisitos previos

Instala lo siguiente antes de comenzar:

| Herramienta | Versión recomendada | Verificar con |
|---|---|---|
| PHP | 8.2 o superior | `php -v` |
| Composer | 2.x | `composer -V` |
| Node.js y npm | 18 o superior | `node -v` y `npm -v` |
| MariaDB o MySQL | MariaDB 10.6+ / MySQL 8+ | `mysql --version` |
| Git | cualquiera | `git --version` |

Extensiones de PHP necesarias: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`. Puedes revisar las activas con `php -m`.

> En Windows, una opción sencilla para tener PHP, MariaDB y Apache/Nginx juntos es XAMPP o Laragon. Asegúrate de que `php` y `composer` estén en el PATH.

## Instalación

### 1. Clonar el repositorio

```bash
git clone <URL_DEL_REPOSITORIO>
cd <NOMBRE_DE_LA_CARPETA>
```

### 2. Instalar dependencias

```bash
composer install
npm install
```

### 3. Configurar el entorno

Copia el archivo de ejemplo y genera la clave de la aplicación:

```bash
# Linux / macOS
cp .env.example .env

# Windows (CMD o PowerShell)
copy .env.example .env

php artisan key:generate
```

### 4. Crear la base de datos

Entra a MariaDB/MySQL:

```bash
mysql -u root -p
```

Y ejecuta:

```sql
CREATE DATABASE FinanzasApp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Configurar la conexión en `.env`

Edita el archivo `.env` con tus datos:

```env
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=FinanzasApp
DB_USERNAME=root
DB_PASSWORD=tu_password
```

> Si tu versión de Laravel no reconoce `mariadb`, usa `DB_CONNECTION=mysql`.

### 6. Ejecutar las migraciones

```bash
php artisan migrate
```

Esto crea todas las tablas: `users`, `categorias`, `transacciones`, `presupuestos`, `metas_ahorro`, `abonos_meta` y las tablas internas de Laravel.

Para reconstruir la base de datos desde cero (borra todos los datos):

```bash
php artisan migrate:fresh
```

## Ejecutar el sistema en desarrollo

Necesitas **MariaDB activo** y dos procesos, cada uno en su propia terminal:

```bash
# Terminal 1: servidor de Laravel
php artisan serve

# Terminal 2: compilación de estilos y JS (Vite)
npm run dev
```

Alternativa con un solo comando (si el proyecto incluye el script):

```bash
composer run dev
```

Abre el navegador en <http://localhost:8000>, crea una cuenta desde **Register** y comienza a usar la aplicación.

## Compilar para producción o demostración

```bash
npm run build
```

Genera los archivos finales en `public/build`, por lo que ya no necesitas `npm run dev`.

## Solución de problemas

| Problema | Solución |
|---|---|
| La página se ve sin estilos o aparece `Vite manifest not found` | Ejecuta `npm run dev` o `npm run build`. |
| `SQLSTATE[HY000] [1049] Unknown database` | La base de datos no existe. Revisa el paso 4 y el nombre en `DB_DATABASE`. |
| `SQLSTATE[HY000] [1045] Access denied` | Usuario o contraseña incorrectos en `.env`. |
| `SQLSTATE[HY000] [2002] Connection refused` | MariaDB no está corriendo o el puerto es distinto. |
| `No application encryption key has been specified` | Ejecuta `php artisan key:generate`. |
| Cambios en `.env` que no se reflejan | Ejecuta `php artisan config:clear`. |
| Error de permisos en `storage` o `bootstrap/cache` (Linux/macOS) | `chmod -R 775 storage bootstrap/cache` |

## Estructura principal

```
app/
├── Http/
│   ├── Controllers/     # Controladores de recursos (lógica de negocio)
│   └── Requests/        # Form Requests (validación)
├── Models/              # Modelos Eloquent y relaciones
└── Policies/            # Autorización: aislamiento de datos por usuario
database/
└── migrations/          # Esquema de la base de datos
resources/
└── views/               # Plantillas Blade
routes/
└── web.php              # Rutas de la aplicación
```

## Autor

<Tu nombre> — <Materia / Grupo> — <Año>