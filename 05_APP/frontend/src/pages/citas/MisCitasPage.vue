<template>
  <q-page class="q-pa-lg">
    <!-- HU-015 Mis citas (Paciente): solo las propias, con todos sus estados. -->
    <div class="row items-center q-mb-md q-gutter-sm">
      <h1 class="md-headline-small q-my-none col">Mis citas</h1>
      <q-btn unelevated no-caps icon="add_circle" class="md-filled-button" label="Reservar cita" to="/reservar" />
    </div>

    <q-btn-toggle v-model="vista" class="q-mb-md" no-caps unelevated toggle-color="primary"
      :options="[{ label: 'Próximas', value: 'proximas' }, { label: 'Todas', value: 'todas' }]" />

    <q-banner v-if="error" rounded dense class="md-mis__error q-mb-md" role="alert">{{ error }}</q-banner>
    <q-inner-loading :showing="cargando" />

    <p v-if="!cargando && visibles.length === 0" class="md-body-large" role="status">
      {{ citas.length === 0 ? (mensaje || 'No tiene citas registradas.') : 'No tiene citas próximas.' }}
    </p>

    <div class="row q-col-gutter-md">
      <div v-for="c in visibles" :key="c.id" class="col-12 col-md-6 col-lg-4">
        <q-card flat class="md-mis__card full-height">
          <q-card-section>
            <div class="row items-center justify-between q-mb-xs">
              <div class="md-title-medium">{{ fechaCorta(c.fecha) }} · {{ c.hora_inicio }}</div>
              <estado-cita :estado="c.estado" :texto="c.estado_texto" />
            </div>
            <div class="md-body-medium">{{ c.medico }} · {{ c.especialidad }}</div>
            <div class="md-body-small md-mis__sub">{{ c.centro_medico }}</div>
            <div v-if="c.motivo" class="md-body-small md-mis__sub q-mt-xs">Motivo: {{ c.motivo }}</div>
          </q-card-section>
          <q-card-actions v-if="c.estado === 'confirmada'" align="right">
            <template v-if="c.admite_cambios">
              <q-btn flat no-caps icon="update" label="Reprogramar" @click="reprogramar(c)" />
              <q-btn flat no-caps icon="event_busy" label="Cancelar" class="text-negative" @click="cancelar(c)" />
            </template>
            <span v-else class="md-body-small md-mis__sub q-px-sm">
              Faltan menos de 2 horas: ya no se puede cancelar ni reprogramar.
            </span>
          </q-card-actions>
        </q-card>
      </div>
    </div>

    <reprogramar-dialog v-model="dialogoReprogramar" :cita="citaAReprogramar" @reprogramada="alReprogramar" />
  </q-page>
</template>

<script>
import { computed, defineComponent, onMounted, ref } from 'vue'
import ReprogramarDialog from '@/components/citas/ReprogramarDialog.vue'
import EstadoCita from './EstadoCita.vue'
import { api, mensajeDeError } from '@/services/api.js'
import { useAccionesCita } from '@/composables/useAccionesCita.js'

export default defineComponent({
  name: 'MisCitasPage',
  components: { ReprogramarDialog, EstadoCita },

  setup () {
    const citas = ref([])
    const mensaje = ref('')
    const cargando = ref(true)
    const error = ref('')
    const vista = ref('proximas')
    const hoy = new Date().toLocaleDateString('en-CA') // AAAA-MM-DD local

    async function cargar () {
      cargando.value = true
      error.value = ''
      try {
        const resp = await api('/mis-citas')
        citas.value = resp.data
        mensaje.value = resp.mensaje
      } catch (e) {
        error.value = mensajeDeError(e)
      } finally {
        cargando.value = false
      }
    }

    const { dialogoReprogramar, citaAReprogramar, cancelar, reprogramar, alReprogramar } = useAccionesCita(cargar)

    // Próximas: confirmadas, de la más cercana a la más lejana. Todas: de la más reciente a la más antigua.
    const visibles = computed(() => vista.value === 'todas'
      ? citas.value
      : citas.value.filter(c => c.estado === 'confirmada' && c.fecha >= hoy).slice().reverse())

    const fechaCorta = f => new Date(`${f}T12:00:00`).toLocaleDateString('es-BO', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' })

    onMounted(cargar)

    return {
      citas, mensaje, cargando, error, vista, visibles, fechaCorta,
      dialogoReprogramar, citaAReprogramar, cancelar, reprogramar, alReprogramar
    }
  }
})
</script>

<style scoped>
.md-mis__card { background: var(--md-sys-color-surface-container-low); border-radius: var(--md-sys-shape-corner-large); }
.md-mis__sub { color: var(--md-sys-color-on-surface-variant); }
.md-mis__error { background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); }
</style>
