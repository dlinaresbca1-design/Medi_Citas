import { FUNCIONES, INICIO } from '@/config/funciones.js'

/*
 * Rutas de MediCita. Cada función de config/funciones.js es una ruta hija del
 * layout principal con `meta.roles`; el guard de router/index.js deniega el
 * acceso a un rol no autorizado aunque escriba la dirección a mano
 * (HU-002 CA-03).
 */

const rutasDeFunciones = FUNCIONES.map(f => ({
  path: f.path,
  name: f.id,
  component: f.pagina ?? (() => import('@/pages/EnConstruccion.vue')),
  meta: { roles: f.roles, titulo: f.label }
}))

const routes = [
  // --- Públicas ----------------------------------------------------------
  {
    path: '/login',
    name: 'login',
    component: () => import('@/pages/Login.vue'),
    meta: { guestOnly: true }
  },
  {
    // HU-004 Autorregistro del paciente
    path: '/registro',
    name: 'registro',
    component: () => import('@/pages/RegistroPaciente.vue'),
    meta: { guestOnly: true, titulo: 'Registro de paciente' }
  },
  {
    path: '/recuperar-contrasena',
    name: 'recuperar-contrasena',
    component: () => import('@/pages/RecuperarContrasena.vue'),
    meta: { guestOnly: true }
  },
  {
    // Enlace del correo (HU-024). Accesible con o sin sesión.
    path: '/restablecer-contrasena',
    name: 'restablecer-contrasena',
    component: () => import('@/pages/RestablecerContrasena.vue')
  },

  // --- Con sesión ---------------------------------------------------------
  {
    path: '/',
    component: () => import('@/layouts/MainLayout.vue'),
    meta: { requiresAuth: true },
    children: [
      { path: '', name: INICIO.id, component: () => import('@/pages/Inicio.vue'), meta: { titulo: INICIO.label } },
      ...rutasDeFunciones,
      {
        path: '/acceso-denegado',
        name: 'acceso-denegado',
        component: () => import('@/pages/AccesoDenegado.vue')
      }
    ]
  },

  // Siempre al final
  {
    path: '/:catchAll(.*)*',
    component: () => import('@/pages/Error404.vue')
  }
]

export default routes
