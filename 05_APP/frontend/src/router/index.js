import { defineRouter } from '#q-app'
import { createRouter, createMemoryHistory, createWebHistory, createWebHashHistory } from 'vue-router'
import routes from './routes.js'
import { useAuthStore } from '@/stores/auth.js'
import { onSesionExpirada } from '@/services/api.js'

/*
 * If not building with SSR mode, you can
 * directly export the Router instantiation;
 *
 * The function below can be async too; either use
 * async/await or return a Promise which resolves
 * with the Router instance.
 */

export default defineRouter(function ({ store }) {
  const createHistory = import.meta.env.QUASAR_SERVER
    ? createMemoryHistory
    : (import.meta.env.QUASAR_VUE_ROUTER_MODE === 'history' ? createWebHistory : createWebHashHistory)

  const Router = createRouter({
    scrollBehavior: () => ({ left: 0, top: 0 }),
    routes,

    // Leave this as is and make changes in quasar.conf.js instead!
    // quasar.conf.js -> build -> vueRouterMode
    // quasar.conf.js -> build -> publicPath
    history: createHistory(import.meta.env.QUASAR_VUE_ROUTER_BASE)
  })

  // Si el backend cierra la sesión (cuenta desactivada, contraseña cambiada),
  // se vuelve al inicio de sesión.
  onSesionExpirada(() => {
    useAuthStore(store).sesionExpirada()
    if (Router.currentRoute.value.name !== 'login') {
      Router.replace({ name: 'login' })
    }
  })

  /*
   * HU-001 CA-09 / HU-002 CA-12: sin sesión, toda página protegida
   * redirige al inicio de sesión.
   */
  Router.beforeEach(async (to) => {
    const auth = useAuthStore(store)
    await auth.cargarSesion()

    const requiereSesion = to.matched.some(r => r.meta.requiresAuth)
    if (requiereSesion && !auth.autenticado) {
      return { name: 'login', query: { redirect: to.fullPath } }
    }
    if (to.meta.guestOnly && auth.autenticado) {
      return { path: '/' }
    }

    // HU-002: la ruta exige uno de sus roles (meta.roles).
    const roles = to.meta.roles
    if (Array.isArray(roles) && !roles.includes(auth.rol)) {
      return { name: 'acceso-denegado', query: { desde: to.fullPath } }
    }
  })

  Router.afterEach((to) => {
    document.title = to.meta.titulo ? `${to.meta.titulo} · MediCita` : 'MediCita'
  })

  return Router
})
