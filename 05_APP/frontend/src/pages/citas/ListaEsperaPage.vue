<template>
  <q-page class="q-pa-lg">
    <!--
      HU-027 Lista de espera (Paciente). Se anota desde "Reservar cita" cuando un médico no tiene
      franjas libres en una fecha. Si alguien cancela o reprograma, se le avisa por correo y aquí.
      La franja no se reserva sola: es de quien la reserve primero.
    -->
    <div class="row items-center q-mb-md q-gutter-sm">
      <h1 class="md-headline-small q-my-none col">Lista de espera</h1>
      <q-btn unelevated no-caps icon="add_circle" class="md-filled-button" label="Reservar cita" to="/reservar" />
    </div>

    <p class="md-body-medium md-le__sub q-mb-md">
      Para anotarse, busque un médico y una fecha en <router-link to="/reservar">Reservar cita</router-link>.
      Si no quedan franjas libres, aparecerá la opción «Anotarme en la lista de espera».
    </p>

    <q-banner v-if="error" rounded dense class="md-le__error q-mb-md" role="alert">{{ error }}</q-banner>
    <q-inner-loading :showing="cargando" />

    <p v-if="!cargando && !error && items.length === 0" class="md-body-large" role="status">
      {{ mensaje || 'No está anotado en ninguna lista de espera.' }}
    </p>

    <div class="row q-col-gutter-md">
      <div v-for="l in items" :key="l.id" class="col-12 col-md-6 col-lg-4">
        <q-card flat :class="['md-le__card', 'full-height', { 'md-le__card--avisada': l.estado === 'avisada' }]">
          <q-card-section>
            <div class="row items-center justify-between q-mb-xs">
              <div class="md-title-medium">{{ fechaLarga(l.fecha) }}</div>
              <q-chip dense :icon="ICONOS[l.estado]" :label="l.estado_texto" />
            </div>
            <div class="md-body-medium">{{ l.medico }} · {{ l.especialidad }}</div>
            <div class="md-body-small md-le__sub">{{ l.centro_medico }}</div>
            <div v-if="l.avisado_en" class="md-body-small q-mt-xs">Aviso enviado el {{ l.avisado_en }}</div>
          </q-card-section>
          <q-card-actions v-if="l.vigente" align="right">
            <q-btn v-if="l.estado === 'avisada'" unelevated no-caps icon="event_available" class="md-filled-button"
              label="Reservar ahora" to="/reservar" />
            <q-btn flat no-caps icon="notifications_off" label="Salir de la lista" @click="retirar(l)" />
          </q-card-actions>
        </q-card>
      </div>
    </div>
  </q-page>
</template>

<script>
import { defineComponent, onMounted, ref } from 'vue'
import { useQuasar } from 'quasar'
import { api, mensajeDeError } from '@/services/api.js'

const ICONOS = {
  activa: 'hourglass_top',
  avisada: 'notifications_active',
  reservada: 'task_alt',
  retirada: 'notifications_off'
}

export default defineComponent({
  name: 'ListaEsperaPage',

  setup () {
    const $q = useQuasar()
    const items = ref([])
    const mensaje = ref('')
    const cargando = ref(false)
    const error = ref('')

    const fechaLarga = iso => new Date(`${iso}T12:00:00`)
      .toLocaleDateString('es-BO', { weekday: 'long', day: 'numeric', month: 'long' })

    async function cargar () {
      cargando.value = true
      error.value = ''
      try {
        const resp = await api('/lista-espera')
        items.value = resp.data
        mensaje.value = resp.mensaje
      } catch (e) {
        items.value = []
        error.value = mensajeDeError(e)
      } finally {
        cargando.value = false
      }
    }

    function retirar (l) {
      $q.dialog({
        title: 'Salir de la lista de espera',
        message: `¿Dejar de esperar una franja con ${l.medico} el ${fechaLarga(l.fecha)}? Ya no recibirá avisos.`,
        cancel: { label: 'Volver', flat: true, noCaps: true },
        ok: { label: 'Salir de la lista', unelevated: true, noCaps: true },
        persistent: true
      }).onOk(async () => {
        try {
          const resp = await api(`/lista-espera/${l.id}/retirar`, { method: 'POST' })
          $q.notify({ type: 'positive', message: resp.message })
        } catch (e) {
          $q.notify({ type: 'negative', message: mensajeDeError(e) })
        }
        cargar()
      })
    }

    onMounted(cargar)

    return { ICONOS, items, mensaje, cargando, error, fechaLarga, retirar }
  }
})
</script>

<style scoped>
.md-le__sub { color: var(--md-sys-color-on-surface-variant); }
.md-le__card { background: var(--md-sys-color-surface-container-low); border-radius: var(--md-sys-shape-corner-large); }
.md-le__card--avisada { background: var(--md-sys-color-primary-container); color: var(--md-sys-color-on-primary-container); }
.md-le__error { background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); }
</style>
