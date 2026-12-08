import { ref } from 'vue'
import { useQuasar } from 'quasar'
import { api, mensajeDeError } from '@/services/api.js'

/*
 * Cancelar (HU-013) y reprogramar (HU-014) desde una lista de citas.
 * La reprogramación abre ReprogramarDialog con `citaAReprogramar`.
 */
export function useAccionesCita (alTerminar) {
  const $q = useQuasar()
  const dialogoReprogramar = ref(false)
  const citaAReprogramar = ref(null)

  function cancelar (cita) {
    $q.dialog({
      title: 'Cancelar cita',
      message: `¿Cancelar la cita del ${cita.fecha} a las ${cita.hora_inicio} con ${cita.medico}? La franja quedará libre para otra persona.`,
      cancel: { label: 'Volver', flat: true, noCaps: true },
      ok: { label: 'Cancelar cita', unelevated: true, noCaps: true, color: 'negative' },
      persistent: true
    }).onOk(async () => {
      try {
        const resp = await api(`/citas/${cita.id}/cancelar`, { method: 'POST' })
        $q.notify({ type: 'positive', message: resp.message })
        alTerminar?.()
      } catch (e) {
        $q.notify({ type: 'negative', message: mensajeDeError(e) })
        alTerminar?.()
      }
    })
  }

  function reprogramar (cita) {
    citaAReprogramar.value = cita
    dialogoReprogramar.value = true
  }

  function alReprogramar (resp) {
    $q.notify({ type: 'positive', message: `${resp.message} Nueva cita: ${resp.data.fecha} a las ${resp.data.hora_inicio}.` })
    alTerminar?.()
  }

  return { dialogoReprogramar, citaAReprogramar, cancelar, reprogramar, alReprogramar }
}
