# Sistema de Gestión de Máquinas y Producción

Este sistema permite gestionar máquinas, tareas y calcular automáticamente la producción de periodos de inactividad, siguiendo reglas específicas del negocio.

## Requisitos del Sistema

- PHP 8.2.12
- Laravel 12.2.0
- Composer 2.7.4
- Node.js 20.19.0
- npm 10.8.2
- MySQL

## Instrucciones de Instalación

### 1. Clonar Repositorio

```bash
git clone https://github.com/Maika26/app-maquinas.git
cd app-maquinas
```

### 2. Instalar Dependencias

```bash
composer install
npm install
```

### 3. Configurar `.env`

Copiar el archivo `.env.example` a `.env` y configurar la conexión a la base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=app_maquinas
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Ejecutar Migraciones y Seeders

```bash
php artisan migrate --seed
```

Esto creará las tablas necesarias y poblará con datos usando factories.

### 5. Levantar Servidores

```bash
php artisan serve
npm run dev
```

### 6. Ejecutar Rutina de Cálculo de Producción

Para ejecutar la rutina, una máquina debe tener al menos 5 tareas pendientes asociadas.

```bash
php artisan app:calcular-produccion
```

Este comando:
- Calcula `tiempo_empleado` y `tiempo_produccion` para las tareas.
- Cambia el estado de las tareas a `COMPLETADA`.
- Genera un registro en la tabla `produccion`.
- Calcula automáticamente el período de inactividad según las reglas de negocio.

### 7. Ejemplos de Uso de Endpoints

- `GET api/maquinas` — Listar todas las máquinas
- `POST api/maquinas` — Crear una nueva máquina
- `PUT api/maquinas/{id}` — Actualizar una máquina
- `DELETE api/maquinas/{id}` — Eliminar una máquina

Todos los endpoints retornan respuestas en formato JSON y validan los campos necesarios.

## Uso de asistentes IA

Durante el desarrollo del sistema se utilizaron herramientas de inteligencia artificial para facilitar tareas específicas de codificación, revisión y diseño de lógica de negocio.

| Asistente | Prompt / Acción | Aplicación práctica |
|-----------|------------------|---------------------|
| ChatGPT-4 (OpenAI) | “Regla de negocio: penalizar día miércoles en 2.5 horas y otros días 1.5 horas teniendo en cuenta una inactividad menor a 5 horas; ¿cómo expresarlo en un loop utilizando Carbon?” | Ayuda para estructurar la lógica condicional dentro del método `calcularInactividad()` con fechas en Laravel |
| GitHub Copilot | Comentarios en archivos clave para solicitar sugerencias de código, refactorización y revisión | Apoyo para revisar y completar métodos repetitivos como `update`, `foreach` de tareas, y sugerencias de nombres de variables coherentes |

Todas las recomendaciones generadas por IA fueron revisadas, adaptadas y validadas antes de su integración en el proyecto final.
