import { defineStore } from 'pinia'
import { api, ApiError } from '@/services/api.js'
import { funcionesDe } from '@/config/funciones.js'

/*
 * Sesión del usuario (HU-001). El backend es la fuente de verdad: al
 * entrar a la app se consulta /api/me una vez.
 */
export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    cargado: false
  }),

  getters: {
    autenticado: (state) => state.user !== null,
    rol: (state) => state.user?.rol ?? null,
    nombreCompleto: (state) => state.user
      ? `${state.user.nombres} ${state.user.apellidos}`.trim()
      : '',
    funciones: (state) => funcionesDe(state.user?.rol)
  },

  actions: {
    async cargarSesion (forzar = false) {
      if (this.cargado && !forzar) return
      try {
        const data = await api('/me')
        this.user = data.user
      } catch (e) {
        if (!(e instanceof ApiError) || e.status !== 401) console.error(e)
        this.user = null
      } finally {
        this.cargado = true
      }
    },

    /**
     * @param {'interno'|'paciente'} tipo  acceso elegido en la pantalla
     * @param {string|null} captcha       respuesta (solo pacientes)
     */
    async login (username, password, tipo = 'interno', captcha = null) {
      const body = { username, password, tipo }
      if (tipo === 'paciente') body.captcha = captcha
      const data = await api('/login', { method: 'POST', body })
      this.user = data.user
      this.cargado = true
      return data.user
    },

    async logout () {
      try {
        await api('/logout', { method: 'POST' })
      } finally {
        this.user = null
      }
    },

    /** El backend respondió 401: la sesión terminó (p. ej. cuenta desactivada). */
    sesionExpirada () {
      this.user = null
      this.cargado = true
    }
  }
})
