# Intranet The Victoria School (TVS)

Sistema de gestión institucional desarrollado en Laravel para centralizar los procesos administrativos, académicos y de apoyo de The Victoria School.

## Descripción

La Intranet TVS es una plataforma web con autenticación local y acceso con Google OAuth, diseñada con una interfaz sobria basada en la paleta institucional (`#364E76`), control de acceso mediante roles organizados por módulos y despliegue contenerizado con Docker y MySQL.

## Módulos principales

- Inicio / Dashboard
- Seguimiento de Estudiantes
- Help-Desk Sistemas
- Solicitudes y documentos de RRHH
- Préstamo de Equipos
- Reserva de Espacios
- Gestión Académica: salidas pedagógicas y eventos institucionales
- Evaluación de Desempeño
- Compras: solicitudes, cotizaciones, aprobaciones y órdenes de compra
- Almacén, inventario y proveedores
- Fotocopias
- Contabilidad y Presupuesto
- Gestión Documental
- KPIs e indicadores
- Previsitas
- Portería
- Enfermería
- Encuestas
- Informes y reportes
- Administración de usuarios, roles y configuración

## Roles por módulos

Los roles se asignan por módulo y no por controladores o rutas. Por ejemplo, el rol Profesor puede tener acceso a módulos como Compras - Solicitudes, Préstamo de Equipos o Reserva de Espacios. El catálogo de módulos se define en `config/modules.php`.

## Tecnologías

- Laravel / PHP 8.4
- MySQL 8.0
- AdminLTE y Bootstrap
- Vite, Tailwind CSS y SCSS
- Docker y Docker Compose

## Despliegue

El proyecto se ejecuta mediante Docker Compose con los contenedores `intranet-tvs` (aplicación) y `base-datos-tvs` (MySQL). Las variables de entorno se configuran en un archivo `.env`, el cual no se incluye en el repositorio.
