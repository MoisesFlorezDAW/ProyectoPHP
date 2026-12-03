# CYBEX — Panel de Administración y Gestión de Auditorías

Aplicación web full-stack desarrollada en **PHP puro** y **MariaDB**, contenedorizada mediante **Docker** y **Docker Compose** para el módulo **PIDAWE** (2º DAW).

La plataforma permite gestionar empresas, auditorías de ciberseguridad, vulnerabilidades detectadas, planes de mitigación y usuarios del sistema con control de acceso basado en roles y permisos.

---

## Arquitectura del Proyecto

El entorno está compuesto por tres servicios orquestados en `docker-compose.yml`:

- **`web` (`php` + Apache):** Servidor web construido a partir del `Dockerfile` propio con la extensión `pdo_mysql` y el código fuente de la aplicación. Accesible en `http://localhost:8080`.
- **`db` (`mariadb:11.4`):** Base de datos relacional con persistencia mediante el volumen administrado `db_data` e inicialización automática de tablas y datos de prueba a través de `./sql`.
- **`phpmyadmin`:** Interfaz web de administración de base de datos accesible en `http://localhost:8081`.

---

## Requisitos Previos

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (o Docker Engine + Docker Compose) instalado y en ejecución.
- Puertos `8080` y `8081` disponibles en el equipo local.

---

## Despliegue Rápido

1. Descomprimir el proyecto o clonar el repositorio y situarse en la carpeta raíz (donde se encuentra `docker-compose.yml`).
2. Comprobar que existe el archivo `.env` con las variables de entorno de la base de datos (`DB_ROOT_PASSWORD`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`).
3. Construir las imágenes y levantar los contenedores en segundo plano:

```bash
docker-compose up -d --build
```

4. Esperar unos segundos a que el servicio `db` supere el `healthcheck` e importe automáticamente los scripts de la carpeta `./sql`.
5. Acceder desde el navegador a:
   - **Aplicación Web:** [http://localhost:8080](http://localhost:8080)
   - **phpMyAdmin:** [http://localhost:8081](http://localhost:8081)

### Detener el entorno

- Para detener los contenedores conservando los datos:
  ```bash
  docker-compose down
  ```
- Para detener los contenedores y eliminar también el volumen de datos (reinicio limpio de la BD):
  ```bash
  docker-compose down -v
  ```

---

## Credenciales de Prueba (Login)

La base de datos se inicializa automáticamente con los siguientes usuarios de prueba *(las contraseñas se almacenan cifradas mediante `password_hash`)*:

| Rol | Correo electrónico | Contraseña | Permisos |
| :--- | :--- | :--- | :--- |
| **Administrador** | `admin@cybex.local` *(sustituir por el email de tu .sql)* | `admin123` *(sustituir por tu clave)* | Acceso completo al panel y gestión de usuarios, empresas, auditorías, vulnerabilidades y planes. |
| **Usuario** | `usuario@cybex.local` *(sustituir por el email de tu .sql)* | `usuario123` *(sustituir por tu clave)* | Acceso al panel y gestión operativa (sin acceso a la gestión de usuarios). |

---

## Funcionalidades Principales

- **Autenticación y Seguridad:** Inicio y cierre de sesión con variables de sesión, regeneración de ID de sesión tras el login, protección de rutas privadas en el front controller (`index.php`), control de permisos por rol (`ACL`), consultas preparadas con `PDO` y escape de salida HTML (`htmlspecialchars`).
- **Operaciones CRUD:** Creación, lectura, edición y borrado sobre las entidades de **Usuarios**, **Empresas**, **Auditorías**, **Vulnerabilidades** y **Planes de Mitigación**.