import { useQuasar } from 'quasar'
import { api, mensajeDeError } from '@/services/api.js'

/*
 * Activar o desactivar un registro (BR-008: nada se elimina), con
 * confirmación y aviso de citas confirmadas futuras que se conservan (H-15).
 */
export function useCambioEstado () {
  const $q = useQuasar()

  /**
   * @param {object} o
   * @param {string} o.url        p. ej. `/centros/3/estado`
   * @param {boolean} o.activar
   * @param {string} o.nombre     texto que identifica el registro
   * @param {string} o.efecto     qué pasa al desactivar
   * @param {Function} o.alTerminar
   */
  function cambiarEstado ({ url, activar, nombre, efecto, alTerminar }) {
    $q.dialog({
      title: activar ? 'Activar' : 'Desactivar',
      message: activar
        ? `¿Activar ${nombre}?`
        : `¿Desactivar ${nombre}? ${efecto} Los registros y citas existentes se conservan.`,
      cancel: { label: 'Cancelar', flat: true, noCaps: true },
      ok: { label: activar ? 'Activar' : 'Desactivar', unelevated: true, noCaps: true },
      persistent: true
    }).onOk(async () => {
      try {
        const resp = await api(url, { method: 'PATCH', body: { estado: activar } })
        $q.notify({ type: 'positive', message: resp.message })
        if (resp.citas_confirmadas_futuras > 0) {
          $q.notify({
            type: 'warning',
            timeout: 8000,
            message: `Quedan ${resp.citas_confirmadas_futuras} cita(s) confirmada(s) futura(s). Se conservan; revise si deben cancelarse o reprogramarse.`
          })
        }
        alTerminar?.()
      } catch (e) {
        $q.notify({ type: 'negative', message: mensajeDeError(e) })
      }
    })
  }

  return { cambiarEstado }
}
