import { ref } from 'vue'
import { api, ApiError, mensajeDeError } from '@/services/api.js'

/* Lógica común de la reserva directa (HU-011) y asistida (HU-012). */
export function useReserva () {
  const formulario = ref(null)
  const seleccion = ref(null)
  const motivo = ref('')
  const guardando = ref(false)
  const error = ref('')
  const confirmada = ref(null)

  async function reservar (extra) {
    error.value = ''
    if (!seleccion.value) {
      error.value = 'Elija una franja horaria.'
      return
    }
    if (!(await formulario.value.validate())) return

    guardando.value = true
    try {
      const resp = await api('/citas', {
        method: 'POST',
        body: {
          ...extra,
          medico_id: seleccion.value.medico_id,
          fecha: seleccion.value.fecha,
          hora_inicio: seleccion.value.hora_inicio,
          // El motivo es opcional: la reserva del paciente no lo pide.
          motivo: motivo.value.trim() || null
        }
      })
      confirmada.value = resp.data
    } catch (e) {
      error.value = mensajeDeError(e)
      // BDD-CIT-011-06: si la franja ya no está libre, se ofrece elegir otra.
      if (e instanceof ApiError && (e.errors.hora_inicio || e.errors.medico_id)) seleccion.value = null
    } finally {
      guardando.value = false
    }
  }

  function reiniciar () {
    confirmada.value = null
    seleccion.value = null
    motivo.value = ''
    error.value = ''
  }

  return { formulario, seleccion, motivo, guardando, error, confirmada, reservar, reiniciar }
}
