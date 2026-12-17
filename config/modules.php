<?php

/*
|--------------------------------------------------------------------------
| Catálogo de módulos del sistema
|--------------------------------------------------------------------------
| Los roles se asignan por módulo y no por permisos granulares. Cada módulo
| agrupa los permisos internos existentes para mantener compatibilidad con
| rutas, middlewares y vistas de la aplicación.
*/

return [

    'modules' => [

        'inicio' => [
            'name' => 'Inicio',
            'description' => 'Acceso al panel principal y dashboard.',
            'permissions' => ['view.dashboard', 'dashboard'],
        ],

        'seguimiento' => [
            'name' => 'Seguimiento de Estudiantes',
            'description' => 'Acceso al sistema de seguimiento de estudiantes.',
            'permissions' => ['seguimiento.access'],
        ],

        'helpdesk_sistemas' => [
            'name' => 'Help-Desk Sistemas',
            'description' => 'Gestión de tickets y soporte técnico.',
            'permissions' => ['ticket.view', 'ticket.show', 'ticket.edit', 'ticket.delete', 'tickets'],
        ],

        'solicitudes_rrhh' => [
            'name' => 'Solicitudes y Mantenimiento (RRHH)',
            'description' => 'Solicitudes de documentos, préstamos y mantenimiento.',
            'permissions' => [
                'documents-new', 'documents', 'document-requests',
                'view-all-document-requests', 'view-own-document-requests',
                'create-document-requests',
                'view-loan-requests', 'create-loan-requests', 'approve-loan-requests',
                'editar-solicitud', 'view.maintenance', 'acciones-mantenimiento',
            ],
        ],

        'prestamo_equipos' => [
            'name' => 'Préstamo de Equipos',
            'description' => 'Solicitar y consultar préstamos de equipos.',
            'permissions' => ['equipment.reserva'],
        ],

        'administracion_equipos' => [
            'name' => 'Préstamo de Equipos - Administración',
            'description' => 'Entrega, devolución, bloqueos y gestión del inventario de equipos.',
            'permissions' => [
                'equipment.loans.manage', 'equipment.blocks.manage',
                'equipment.manage', 'equipment.reset', 'equipment.inventory',
            ],
        ],

        'gestion_academica' => [
            'name' => 'Gestión Académica (Eventos y Salidas)',
            'description' => 'Salidas pedagógicas, eventos institucionales y calendario.',
            'permissions' => [
                'view.salidas', 'view.events', 'view.calendar', 'view.reservas',
                'view.reservations', 'confirm.events',
            ],
        ],

        'administracion_eventos' => [
            'name' => 'Gestión Académica - Administración de Eventos',
            'description' => 'Crear, editar, eliminar eventos y novedades.',
            'permissions' => [
                'add-event-novelties', 'delete-events', 'edit-events',
                'delete-event-novelties', 'edit-event-novelties',
            ],
        ],

        'reserva_espacios' => [
            'name' => 'Reserva de Espacios',
            'description' => 'Crear y consultar reservas de espacios.',
            'permissions' => ['view.space-reservations', 'create.space-reservations'],
        ],

        'administracion_espacios' => [
            'name' => 'Reserva de Espacios - Administración',
            'description' => 'Aprobar reservas, gestionar espacios, ciclos escolares, festivos y bloqueos.',
            'permissions' => [
                'edit.space-reservations', 'delete.space-reservations',
                'view.all-space-reservations', 'approve-space-reservations',
                'approve.space-reservations', 'reject.space-reservations',
                'cancel.space-reservations', 'admin.spaces',
                'spaces.view', 'spaces.create', 'spaces.edit', 'spaces.delete',
                'space-blocks.view', 'space-blocks.create', 'space-blocks.edit', 'space-blocks.delete',
                'school-cycles.view', 'school-cycles.create', 'school-cycles.edit', 'school-cycles.delete',
                'holidays.view', 'holidays.create', 'holidays.edit', 'holidays.delete',
            ],
        ],

        'evaluacion_desempeno' => [
            'name' => 'Evaluación de Desempeño',
            'description' => 'Ver y completar las evaluaciones propias.',
            'permissions' => [
                'view-own-performance-evaluations',
                'complete-own-performance-evaluations',
            ],
        ],

        'administracion_evaluaciones' => [
            'name' => 'Evaluación de Desempeño - Administración',
            'description' => 'Crear, editar, exportar y evaluar como supervisor.',
            'permissions' => [
                'create-performance-evaluations', 'delete-performance-evaluations',
                'edit-performance-evaluations', 'view-all-performance-evaluations',
                'export-performance-evaluations', 'evaluate-as-supervisor',
            ],
        ],

        'compras_solicitudes' => [
            'name' => 'Compras - Solicitudes',
            'description' => 'Solicitudes de compra y de materiales.',
            'permissions' => [
                'solicitudes_compra', 'purchases.requests.index',
                'view-purchase-requests', 'create-purchase-requests',
                'edit-purchase-requests', 'purchase-orders.no-quotation',
            ],
        ],

        'compras_aprobaciones' => [
            'name' => 'Compras - Cotizaciones y Aprobaciones',
            'description' => 'Cotizaciones, preaprobaciones, aprobaciones y rechazos.',
            'permissions' => [
                'approve-purchase-requests', 'approve-material-requests',
                'cotizaciones', 'preaprobaciones', 'aprobaciones',
                'manage.quotations', 'pre-approve.quotations',
                'approve.requests', 'approve.orders', 'reject.orders', 'force-approve',
            ],
        ],

        'compras_ordenes' => [
            'name' => 'Compras - Órdenes de Compra',
            'description' => 'Órdenes de compra y su seguimiento.',
            'permissions' => [
                'ordenes_compra', 'odenes_compra', 'view-purchase-orders',
                'create-purchase-orders', 'edit-purchase-orders',
                'approve-purchase-orders', 'view.purchases',
            ],
        ],

        'almacen' => [
            'name' => 'Almacén',
            'description' => 'Acceso al módulo de almacén.',
            'permissions' => ['almacen', 'ver almacen'],
        ],

        'inventario' => [
            'name' => 'Inventario',
            'description' => 'Ver, crear, editar, eliminar e importar inventario.',
            'permissions' => [
                'inventario.view', 'inventario.create', 'inventario.edit',
                'inventario.delete', 'inventario.import',
            ],
        ],

        'fotocopias' => [
            'name' => 'Fotocopias',
            'description' => 'Solicitudes y entrega de fotocopias.',
            'permissions' => [
                'fotocopias_list', 'approve-copy-requests',
                'marcar_entrega_fotocopias', 'cambiar_estado_entrega_fotocopias',
                'ver_solicitudes_compra', 'view_requests',
            ],
        ],

        'proveedores' => [
            'name' => 'Proveedores',
            'description' => 'Listado y evaluación de proveedores.',
            'permissions' => ['listado-proveedores', 'evaluacion-proveedores'],
        ],

        'kpis_enfermeria' => [
            'name' => 'KPIs - Enfermería',
            'description' => 'KPIs, umbrales e indicadores de enfermería.',
            'permissions' => [
                'kpis.enfermeria.create', 'kpis.enfermeria.index',
                'umbral.enfermeria.create', 'umbral.enfermeria.show',
            ],
        ],

        'kpis_compras' => [
            'name' => 'KPIs - Compras',
            'description' => 'KPIs, umbrales e indicadores de compras.',
            'permissions' => [
                'kpis.compras.create', 'kpis.compras.index',
                'umbral.compras.create', 'umbral.compras.show',
            ],
        ],

        'kpis_rrhh' => [
            'name' => 'KPIs - Recursos Humanos',
            'description' => 'KPIs, umbrales e indicadores de recursos humanos.',
            'permissions' => [
                'kpis.recursoshumanos.create', 'kpis.recursoshumanos.index',
                'umbral.recursoshumanos.create', 'umbral.recursoshumanos.show',
            ],
        ],

        'kpis_sistemas' => [
            'name' => 'KPIs - Sistemas',
            'description' => 'KPIs, umbrales e indicadores de sistemas.',
            'permissions' => [
                'kpis.sistemas.create', 'kpis.sistemas.index',
                'umbral.sistemas.create', 'umbral.sistemas.index',
            ],
        ],

        'kpis_contabilidad' => [
            'name' => 'KPIs - Contabilidad',
            'description' => 'KPIs, umbrales e indicadores de contabilidad.',
            'permissions' => [
                'kpis.contabilidad.create', 'kpis.contabilidad.edit',
                'kpis.contabilidad.index', 'kpis.contabilidad.show',
                'umbral.contabilidad.create', 'umbral.contabilidad.show',
            ],
        ],

        'contabilidad' => [
            'name' => 'Contabilidad y Presupuesto',
            'description' => 'Ejecución presupuestal, recaudo de cartera y proceso contable.',
            'permissions' => [
                'view.budget', 'view.process.admin',
                'contabilidad.gestion.documental', 'contabilidad.proceso.admin',
                'Ejecución Presupuestal', 'Registrar Presupuesto', 'Recaudo Cartera',
                'documents-contabilidad',
            ],
        ],

        'documentos_enfermeria' => [
            'name' => 'Documentos - Enfermería',
            'description' => 'Gestión documental de enfermería.',
            'permissions' => ['documents-enfermeria'],
        ],

        'documentos_compras' => [
            'name' => 'Documentos - Compras',
            'description' => 'Gestión documental de compras.',
            'permissions' => ['documents-compras'],
        ],

        'documentos_rrhh' => [
            'name' => 'Documentos - RRHH',
            'description' => 'Gestión documental de recursos humanos.',
            'permissions' => ['documents-rrhh'],
        ],

        'documentos_sistemas' => [
            'name' => 'Documentos - Sistemas',
            'description' => 'Gestión documental de sistemas.',
            'permissions' => ['documents-sistemas'],
        ],

        'documentos_institucional' => [
            'name' => 'Documentos - Institucional',
            'description' => 'Gestión documental institucional.',
            'permissions' => ['documents-institucional', 'institucional-access'],
        ],

        'documentos_sst' => [
            'name' => 'Documentos - SST',
            'description' => 'Gestión documental de seguridad y salud en el trabajo.',
            'permissions' => ['documents-sst'],
        ],

        'documentos_general' => [
            'name' => 'Gestión Documental General',
            'description' => 'Acceso general a la gestión documental y documentos institucionales.',
            'permissions' => ['documents-general-access'],
        ],

        'previsitas' => [
            'name' => 'Previsitas',
            'description' => 'Consolidado y gestión de previsitas.',
            'permissions' => [
                'previsitas.view', 'previsitas.create', 'previsitas.edit',
                'previsitas.delete', 'previsitas.show', 'previsitas.download',
                'previsitas.dashboard',
            ],
        ],

        'presupuesto' => [
            'name' => 'Presupuesto',
            'description' => 'Acceso al sistema de presupuesto.',
            'permissions' => ['presupuesto.access'],
        ],

        'porteria' => [
            'name' => 'Portería',
            'description' => 'Registro de entrada/salida y gestión de personas.',
            'permissions' => [
                'view.porteria', 'porteria.registro', 'porteria.registro.create',
                'porteria.registro.edit', 'porteria.registro.delete',
                'porteria.registro.view', 'admin.personas',
            ],
        ],

        'enfermeria' => [
            'name' => 'Enfermería',
            'description' => 'Ingreso de estudiantes y gestión de enfermería.',
            'permissions' => ['view.enfermeria', 'enfermeria.ingreso_estudiantes'],
        ],

        'reportes' => [
            'name' => 'Informes y Reportes',
            'description' => 'Dashboards e informes del sistema.',
            'permissions' => ['view.reports'],
        ],

        'usuarios' => [
            'name' => 'Usuarios',
            'description' => 'Ver, crear, editar y eliminar usuarios.',
            'permissions' => ['view.users', 'view users', 'create users', 'edit users', 'delete users'],
        ],

        'roles' => [
            'name' => 'Roles y Permisos',
            'description' => 'Ver, crear, editar y eliminar roles.',
            'permissions' => ['view.roles', 'view roles', 'create roles', 'edit roles', 'delete roles'],
        ],

        'configuracion' => [
            'name' => 'Configuración General',
            'description' => 'Configuración, avisos, carga de información e impersonación.',
            'permissions' => [
                'manage.configuration', 'view.settings', 'view.upload',
                'view.announcements', 'impersonate', 'inpersonate',
                'view-admin-dashboard', 'special.access',
            ],
        ],

    ],

    'marker_prefix' => 'module.',

];
