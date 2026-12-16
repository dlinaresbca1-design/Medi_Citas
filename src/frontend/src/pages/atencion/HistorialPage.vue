<template>
  <q-page class="q-pa-lg">
    <!--
      HU-020 Historial de citas (citas pasadas del último año).
        Paciente: el suyo, sin información clínica.
        Médico: el de sus pacientes; ve la información clínica solo de las citas que él atendió.
        Administrador: el de cualquier paciente, sin información clínica.
    -->
    <h1 class="md-headline-small q-mt-none q-mb-md">Historial de citas</h1>

    <template v-if="!esPaciente">
      <q-select v-model="pacienteId" class="q-mb-md md-hist__buscador" outlined dense use-input fill-input hide-selected
        input-debounce="400" :options="opcionesPacientes" option-value="id"
        :option-label="p => `${p.apellidos}, ${p.nombres} · ${p.documento_identidad}`" emit-value map-options
        :label="esMedico ? 'Buscar entre sus pacientes (nombre o documento)' : 'Buscar paciente (nombre o documento)'"
        @filter="filtrarPacientes" @update:model-value="cargar">
        <template #prepend><q-icon name="search" /></template>
        <template #no-option><q-item><q-item-section>Sin resultados.</q-item-section></q-item></template>
      </q-select>
    </template>

    <q-banner v-if="error" rounded dense class="md-hist__error q-mb-md" role="alert">{{ error }}</q-banner>
    <q-inner-loading :showing="cargando" />

    <template v-if="resultado">
      <p v-if="!esPaciente" class="md-title-medium q-mb-sm">
        {{ resultado.paciente.nombre_completo }} · Documento {{ resultado.paciente.documento_identidad }}
      </p>
      <p v-if="resultado.data.length === 0" class="md-body-large" role="status">{{ resultado.mensaje }}</p>

      <q-timeline v-else layout="dense" color="primary" class="md-hist__linea">
        <q-timeline-entry v-for="c in resultado.data" :key="c.id" :icon="c.atencion ? 'medical_information' : 'event'"
          :subtitle="`${fechaCorta(c.fecha)} · ${c.hora_inicio}`">
          <template #title>
            <div class="row items-center q-gutter-sm">
              <span class="md-title-small">{{ c.medico }} · {{ c.especialidad }}</span>
              <estado-cita :estado="c.estado" :texto="c.estado_texto" />
            </div>
          </template>
          <div class="md-body-medium">{{ c.centro_medico }}<template v-if="c.motivo"> · Motivo: {{ c.motivo }}</template></div>
          <q-card v-if="c.atencion" flat class="md-hist__clinica q-mt-sm">
            <q-card-section class="q-py-sm">
              <div class="md-label-large q-mb-xs">Información clínica (registrada por usted)</div>
              <div><strong>Diagnóstico:</strong> {{ c.atencion.diagnostico }}</div>
              <div v-if="c.atencion.receta"><strong>Receta:</strong> {{ c.atencion.receta }}</div>
              <div v-if="c.atencion.indicaciones"><strong>Indicaciones:</strong> {{ c.atencion.indicaciones }}</div>
              <div v-if="c.atencion.examenes_solicitados"><strong>Exámenes:</strong> {{ c.atencion.examenes_solicitados }}</div>
              <div><strong>Próxima visita:</strong> {{ c.atencion.requiere_proxima_visita ? 'sí' : 'no' }}</div>
            </q-card-section>
          </q-card>
        </q-timeline-entry>
      </q-timeline>
    </template>
    <p v-else-if="!esPaciente && !cargando" class="md-body-large md-hist__sub">Busque un paciente para ver su historial.</p>
  </q-page>
</template>

<script>
import { computed, defineComponent, onMounted, ref } from 'vue'
import EstadoCita from '@/pages/citas/EstadoCita.vue'
import { api, mensajeDeError } from '@/services/api.js'
import { useAuthStore } from '@/stores/auth.js'
import { ROLES } from '@/config/funciones.js'

export default defineComponent({
  name: 'HistorialPage',
  components: { EstadoCita },

  setup () {
    const auth = useAuthStore()
    const esPaciente = computed(() => auth.rol === ROLES.PACIENTE)
    const esMedico = computed(() => auth.rol === ROLES.MEDICO)
    const pacienteId = ref(null)
    const opcionesPacientes = ref([])
    const resultado = ref(null)
    const cargando = ref(false)
    const error = ref('')

    const fechaCorta = f => new Date(`${f}T12:00:00`).toLocaleDateString('es-BO', { day: 'numeric', month: 'short', year: 'numeric' })

    function filtrarPacientes (texto, actualizar) {
      api('/historial/pacientes', { query: { buscar: texto } })
        .then(resp => actualizar(() => { opcionesPacientes.value = resp.data }))
        .catch(e => {
          error.value = mensajeDeError(e)
          actualizar(() => { opcionesPacientes.value = [] })
        })
    }

    async function cargar () {
      error.value = ''
      if (!esPaciente.value && !pacienteId.value) {
        resultado.value = null
        return
      }
      cargando.value = true
      try {
        resultado.value = await api(esPaciente.value ? '/historial' : `/historial/pacientes/${pacienteId.value}`)
      } catch (e) {
        resultado.value = null
        error.value = mensajeDeError(e)
      } finally {
        cargando.value = false
      }
    }

    onMounted(() => {
      if (esPaciente.value) cargar()
    })

    return { esPaciente, esMedico, pacienteId, opcionesPacientes, resultado, cargando, error, fechaCorta, filtrarPacientes, cargar }
  }
})
</script>

<style scoped>
.md-hist__buscador { max-inline-size: 640px; }
.md-hist__sub { color: var(--md-sys-color-on-surface-variant); }
.md-hist__error { background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); }
.md-hist__clinica { background: var(--md-sys-color-tertiary-container); color: var(--md-sys-color-on-tertiary-container); border-radius: var(--md-sys-shape-corner-medium); }
</style>
