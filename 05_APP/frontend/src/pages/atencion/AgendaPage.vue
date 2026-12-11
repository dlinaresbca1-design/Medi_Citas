<template>
  <q-page class="q-pa-lg">
    <!-- HU-017 Agenda del médico: solo sus citas del día, ordenadas por hora. -->
    <div class="row items-center q-mb-md q-gutter-sm">
      <h1 class="md-headline-small q-my-none col">Mi agenda</h1>
      <q-btn flat round icon="chevron_left" aria-label="Día anterior" @click="mover(-1)" />
      <q-input v-model="fecha" type="date" outlined dense style="width: 180px" aria-label="Fecha de la agenda" @update:model-value="cargar" />
      <q-btn flat round icon="chevron_right" aria-label="Día siguiente" @click="mover(1)" />
      <q-btn flat no-caps label="Hoy" @click="fecha = hoy; cargar()" />
    </div>

    <p class="md-body-large md-agenda__sub q-mb-sm">{{ fechaLarga }}</p>

    <!-- Mejora "agenda del día": resumen y siguiente paciente; se actualiza sola cada minuto si es hoy. -->
    <div v-if="resumen && resumen.total" class="row q-gutter-sm q-mb-md" role="status" aria-label="Resumen del día">
      <q-chip icon="pending_actions" class="md-agenda__chip md-agenda__chip--fuerte">{{ resumen.por_atender }} por atender</q-chip>
      <q-chip icon="task_alt" class="md-agenda__chip">{{ resumen.atendidas }} {{ resumen.atendidas === 1 ? 'atendida' : 'atendidas' }}</q-chip>
      <q-chip icon="person_off" class="md-agenda__chip">{{ resumen.no_asistio }} no asistió</q-chip>
      <q-chip v-if="resumen.canceladas" icon="event_busy" class="md-agenda__chip">{{ resumen.canceladas }} {{ resumen.canceladas === 1 ? 'cancelada o reprogramada' : 'canceladas o reprogramadas' }}</q-chip>
    </div>

    <q-banner v-if="error" rounded dense class="md-agenda__error q-mb-md" role="alert">{{ error }}</q-banner>
    <q-inner-loading :showing="cargando" />

    <p v-if="!cargando && !error && citas.length === 0" class="md-body-large" role="status">{{ mensaje || 'No tiene citas para esta fecha.' }}</p>

    <q-list v-if="citas.length" separator class="md-agenda__lista">
      <q-item v-for="c in citas" :key="c.id" :class="['q-py-md', { 'md-agenda__siguiente': c.id === siguienteId }]">
        <q-item-section avatar class="md-agenda__hora">
          <div class="md-title-medium">{{ c.hora_inicio }}</div>
          <div class="md-body-small md-agenda__sub">{{ c.hora_fin }}</div>
        </q-item-section>
        <q-item-section>
          <q-item-label class="md-title-small">
            {{ c.paciente }}
            <q-badge v-if="c.id === siguienteId" class="q-ml-sm md-agenda__badge" label="Siguiente" />
          </q-item-label>
          <q-item-label caption>Documento {{ c.documento_identidad }}<template v-if="c.motivo"> · Motivo: {{ c.motivo }}</template></q-item-label>
        </q-item-section>
        <q-item-section side class="row no-wrap items-center q-gutter-sm">
          <estado-cita :estado="c.estado" :texto="c.estado_texto" />
          <template v-if="c.puede_registrar">
            <q-btn unelevated no-caps dense icon="task_alt" label="Atendido" class="md-filled-button q-px-sm"
              :aria-label="`Registrar la atención de ${c.paciente}`" @click="abrirAtencion(c, false)" />
            <q-btn flat no-caps dense icon="person_off" label="No asistió" @click="inasistencia(c)" />
          </template>
          <q-btn v-else-if="c.tiene_atencion" flat no-caps dense icon="visibility" label="Ver / corregir" @click="abrirAtencion(c, true)" />
        </q-item-section>
      </q-item>
    </q-list>

    <atencion-dialog v-model="dialogo" :cita="seleccionada" :correccion="correccion" @guardado="alGuardar" />
  </q-page>
</template>

<script>
import { computed, defineComponent, onBeforeUnmount, onMounted, ref } from 'vue'
import { useQuasar } from 'quasar'
import AtencionDialog from './AtencionDialog.vue'
import EstadoCita from '@/pages/citas/EstadoCita.vue'
import { api, mensajeDeError } from '@/services/api.js'

export default defineComponent({
  name: 'AgendaPage',
  components: { AtencionDialog, EstadoCita },

  setup () {
    const $q = useQuasar()
    const hoy = new Date().toLocaleDateString('en-CA') // AAAA-MM-DD local
    const fecha = ref(hoy)
    const citas = ref([])
    const mensaje = ref('')
    const cargando = ref(false)
    const error = ref('')
    const dialogo = ref(false)
    const seleccionada = ref(null)
    const correccion = ref(false)
    const resumen = ref(null)
    const siguienteId = ref(null)
    let temporizador = null

    const fechaLarga = computed(() => (fecha.value
      ? new Date(`${fecha.value}T12:00:00`).toLocaleDateString('es-BO', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })
      : ''))

    async function cargar () {
      if (!fecha.value) return
      cargando.value = true
      error.value = ''
      try {
        const resp = await api('/agenda', { query: { fecha: fecha.value } })
        citas.value = resp.data
        mensaje.value = resp.mensaje
        resumen.value = resp.resumen
        siguienteId.value = resp.siguiente_id
        programarActualizacion(resp.es_hoy)
      } catch (e) {
        citas.value = []
        resumen.value = null
        siguienteId.value = null
        // HU-017 CA-11: usuario Médico sin ficha de médico.
        error.value = e.status === 404 ? e.message : mensajeDeError(e)
      } finally {
        cargando.value = false
      }
    }

    // Si se ve el día de hoy, la agenda se vuelve a pedir cada minuto (sin recargar mientras hay un diálogo abierto).
    function programarActualizacion (esHoy) {
      clearInterval(temporizador)
      temporizador = esHoy ? setInterval(() => { if (!dialogo.value) cargar() }, 60000) : null
    }

    function mover (dias) {
      const d = new Date(`${fecha.value}T12:00:00`)
      d.setDate(d.getDate() + dias)
      fecha.value = d.toLocaleDateString('en-CA')
      cargar()
    }

    function abrirAtencion (cita, esCorreccion) {
      seleccionada.value = cita
      correccion.value = esCorreccion
      dialogo.value = true
    }

    function alGuardar (resp) {
      $q.notify({ type: 'positive', message: resp.message })
      cargar()
    }

    function inasistencia (cita) {
      $q.dialog({
        title: 'Marcar inasistencia',
        message: `¿Marcar que ${cita.paciente} no asistió a la cita de las ${cita.hora_inicio}? No se podrá registrar su atención.`,
        cancel: { label: 'Volver', flat: true, noCaps: true },
        ok: { label: 'Marcar No asistió', unelevated: true, noCaps: true },
        persistent: true
      }).onOk(async () => {
        try {
          const resp = await api(`/agenda/citas/${cita.id}/inasistencia`, { method: 'POST' })
          $q.notify({ type: 'positive', message: resp.message })
        } catch (e) {
          $q.notify({ type: 'negative', message: mensajeDeError(e) })
        }
        cargar()
      })
    }

    onMounted(cargar)
    onBeforeUnmount(() => clearInterval(temporizador))

    return { hoy, fecha, fechaLarga, citas, mensaje, cargando, error, dialogo, seleccionada, correccion, resumen, siguienteId, cargar, mover, abrirAtencion, alGuardar, inasistencia }
  }
})
</script>

<style scoped>
.md-agenda__lista { background: var(--md-sys-color-surface-container-low); border-radius: var(--md-sys-shape-corner-large); }
.md-agenda__hora { min-inline-size: 72px; }
.md-agenda__sub { color: var(--md-sys-color-on-surface-variant); }
.md-agenda__chip { background: var(--md-sys-color-surface-container-high); color: var(--md-sys-color-on-surface); }
.md-agenda__chip--fuerte { background: var(--md-sys-color-primary-container); color: var(--md-sys-color-on-primary-container); }
.md-agenda__siguiente { background: var(--md-sys-color-secondary-container); color: var(--md-sys-color-on-secondary-container); }
.md-agenda__badge { background: var(--md-sys-color-primary); color: var(--md-sys-color-on-primary); }
.md-agenda__error { background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); }
</style>
