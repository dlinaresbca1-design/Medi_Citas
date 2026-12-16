/*
 * Funciones de MediCita y roles que pueden usarlas (RF-02, BR-005, BR-006,
 * BR-007, BR-010, BR-012). Es la única fuente para:
 *   - el menú de cada rol (config/navigation.js), y
 *   - las rutas protegidas (router/routes.js -> meta.roles).
 *
 * El backend vuelve a verificar el rol en cada petición (middleware "rol"),
 * así que ocultar una opción aquí no es la única barrera.
 *
 * `pagina: null` = módulo aún no implementado (muestra "En construcción").
 */

export const ROLES = Object.freeze({
  ADMINISTRADOR: 'Administrador',
  PERSONAL: 'Personal administrativo',
  MEDICO: 'Médico',
  CONTABILIDAD: 'Contabilidad',
  PACIENTE: 'Paciente'
})

const { ADMINISTRADOR, PERSONAL, MEDICO, CONTABILIDAD, PACIENTE } = ROLES
const TODOS = Object.values(ROLES)

export const SECCIONES = [
  'Administración',
  'Pacientes',
  'Citas',
  'Atención médica',
  'Reportes'
]

export const FUNCIONES = [
  // Acceso y usuarios (HU-003)
  {
    id: 'usuarios', label: 'Gestión de usuarios', short: 'Usuarios', icon: 'manage_accounts',
    path: '/usuarios', seccion: 'Administración', roles: [ADMINISTRADOR], primary: true,
    pagina: () => import('@/pages/usuarios/UsuariosPage.vue')
  },

  // Catálogos y disponibilidad (HU-006 a HU-010)
  { id: 'centros', label: 'Gestión de centros médicos', short: 'Centros', icon: 'domain', path: '/centros', seccion: 'Administración', roles: [ADMINISTRADOR], pagina: () => import('@/pages/catalogos/CentrosPage.vue') },
  { id: 'especialidades', label: 'Gestión de especialidades', short: 'Especialidades', icon: 'category', path: '/especialidades', seccion: 'Administración', roles: [ADMINISTRADOR], pagina: () => import('@/pages/catalogos/EspecialidadesPage.vue') },
  { id: 'medicos', label: 'Gestión de médicos', short: 'Médicos', icon: 'medical_services', path: '/medicos', seccion: 'Administración', roles: [ADMINISTRADOR], pagina: () => import('@/pages/catalogos/MedicosPage.vue') },
  // RF-29: feriados de Bolivia (HU-029)
  { id: 'feriados', label: 'Feriados de Bolivia', short: 'Feriados', icon: 'event_busy', path: '/feriados', seccion: 'Administración', roles: [ADMINISTRADOR], pagina: () => import('@/pages/catalogos/FeriadosPage.vue') },
  { id: 'horarios', label: 'Gestión de horarios', short: 'Horarios', icon: 'schedule', path: '/horarios', seccion: 'Administración', roles: [ADMINISTRADOR], pagina: () => import('@/pages/catalogos/HorariosPage.vue') },

  // Pacientes (HU-004, HU-005)
  {
    id: 'pacientes', label: 'Registrar y buscar pacientes', short: 'Pacientes', icon: 'group_add',
    path: '/pacientes', seccion: 'Pacientes', roles: [PERSONAL], primary: true,
    pagina: () => import('@/pages/pacientes/PacientesPage.vue')
  },
  {
    id: 'mis-datos', label: 'Mis datos', icon: 'badge', path: '/mis-datos', seccion: 'Pacientes', roles: [PACIENTE],
    pagina: () => import('@/pages/pacientes/MisDatosPage.vue')
  },

  // Citas (HU-010 a HU-016)
  { id: 'disponibilidad', label: 'Consultar disponibilidad', short: 'Disponibilidad', icon: 'event_available', path: '/disponibilidad', seccion: 'Citas', roles: [PACIENTE, PERSONAL], pagina: () => import('@/pages/catalogos/DisponibilidadPage.vue') },
  { id: 'reservar', label: 'Reservar cita', short: 'Reservar', icon: 'add_circle', path: '/reservar', seccion: 'Citas', roles: [PACIENTE], primary: true, pagina: () => import('@/pages/citas/ReservarCitaPage.vue') },
  { id: 'reserva-asistida', label: 'Reserva asistida', short: 'Reservar', icon: 'support_agent', path: '/reserva-asistida', seccion: 'Citas', roles: [PERSONAL], primary: true, pagina: () => import('@/pages/citas/ReservaAsistidaPage.vue') },
  { id: 'mis-citas', label: 'Mis citas', icon: 'event_note', path: '/mis-citas', seccion: 'Citas', roles: [PACIENTE], primary: true, pagina: () => import('@/pages/citas/MisCitasPage.vue') },
  // Mejora RF-27: lista de espera del paciente (HU-027)
  { id: 'lista-espera', label: 'Lista de espera', short: 'Espera', icon: 'hourglass_top', path: '/lista-espera', seccion: 'Citas', roles: [PACIENTE], pagina: () => import('@/pages/citas/ListaEsperaPage.vue') },
  { id: 'buscar-citas', label: 'Buscar citas', short: 'Citas', icon: 'manage_search', path: '/citas', seccion: 'Citas', roles: [PERSONAL, ADMINISTRADOR], primary: true, pagina: () => import('@/pages/citas/BuscarCitasPage.vue') },

  // Atención médica e historial (HU-017 a HU-020)
  { id: 'agenda', label: 'Agenda del médico', short: 'Agenda', icon: 'calendar_month', path: '/agenda', seccion: 'Atención médica', roles: [MEDICO], primary: true, pagina: () => import('@/pages/atencion/AgendaPage.vue') },
  { id: 'historial', label: 'Historial de citas', short: 'Historial', icon: 'history', path: '/historial', seccion: 'Atención médica', roles: [PACIENTE, MEDICO, ADMINISTRADOR], pagina: () => import('@/pages/atencion/HistorialPage.vue') },

  // Reportes (HU-021 a HU-023)
  { id: 'reporte-citas', label: 'Reporte de citas', short: 'Rep. citas', icon: 'insert_chart', path: '/reportes/citas', seccion: 'Reportes', roles: [ADMINISTRADOR, CONTABILIDAD], primary: true, pagina: () => import('@/pages/reportes/ReporteCitasPage.vue') },
  { id: 'reporte-atendidos', label: 'Reporte de pacientes atendidos', short: 'Atendidos', icon: 'query_stats', path: '/reportes/pacientes-atendidos', seccion: 'Reportes', roles: [ADMINISTRADOR, CONTABILIDAD], pagina: () => import('@/pages/reportes/ReporteAtendidosPage.vue') },
  // Mejora RF-28: indicador de inasistencias por especialidad y médico (HU-028)
  { id: 'reporte-inasistencias', label: 'Indicador de inasistencias', short: 'Inasistencias', icon: 'person_off', path: '/reportes/inasistencias', seccion: 'Reportes', roles: [ADMINISTRADOR, CONTABILIDAD], pagina: () => import('@/pages/reportes/ReporteInasistenciasPage.vue') }
]

export const INICIO = { id: 'inicio', label: 'Inicio', icon: 'home', path: '/', roles: TODOS, primary: true }

export function puedeUsar (rol, funcion) {
  return rol != null && funcion.roles.includes(rol)
}

export function funcionesDe (rol) {
  return FUNCIONES.filter(f => puedeUsar(rol, f))
}
