<template>
  <q-page class="q-pa-lg">
    <!-- HU-010 Consultar disponibilidad (Paciente y Personal administrativo). -->
    <h1 class="md-headline-small q-mt-none q-mb-md">Consultar disponibilidad</h1>

    <q-banner v-if="error" rounded dense class="md-disp__error q-mb-md" role="alert">{{ error }}</q-banner>

    <div class="row q-col-gutter-lg">
      <div class="col-12 col-md-5 q-gutter-md">
        <q-select v-model="centroId" outlined dense label="Centro médico" :options="centros" option-value="id" option-label="nombre"
          emit-value map-options clearable :loading="cargandoListas" @update:model-value="alCambiarCentro">
          <template #no-option><q-item><q-item-section>No hay centros con médicos disponibles.</q-item-section></q-item></template>
        </q-select>
        <q-select v-model="especialidadId" outlined dense label="Especialidad" :options="especialidades" option-value="id"
          option-label="nombre" emit-value map-options clearable :disable="!centroId" @update:model-value="alCambiarEspecialidad" />
        <q-select v-model="medicoId" outlined dense label="Médico" :options="medicos" option-value="id"
          option-label="nombre_completo" emit-value map-options clearable :disable="!especialidadId"
          @update:model-value="consultar" />
        <q-date v-model="fecha" mask="YYYY-MM-DD" :options="fechaPermitida" minimal flat bordered class="full-width"
          aria-label="Fecha de la consulta" @update:model-value="consultar" />
      </div>

      <div class="col-12 col-md-7">
        <q-card flat class="md-disp__resultado">
          <q-card-section>
            <template v-if="!medicoId || !fecha">
              <p class="md-body-large md-disp__ayuda q-mb-none">Elija centro, especialidad, médico y fecha para ver las franjas libres.</p>
            </template>
            <template v-else>
              <h2 class="md-title-medium q-mt-none q-mb-xs">{{ resultado?.medico?.nombre_completo }}</h2>
              <p class="md-body-medium md-disp__ayuda q-mb-md">
                {{ resultado?.medico?.especialidad }} · {{ resultado?.medico?.centro_medico }} · {{ fechaLarga }}
              </p>
              <q-inner-loading :showing="consultando" />
              <div v-if="resultado && resultado.franjas.length" class="row q-gutter-sm" role="list" aria-label="Franjas libres">
                <q-chip v-for="f in resultado.franjas" :key="f.hora_inicio" role="listitem" icon="schedule"
                  class="md-chip--franja" :label="`${f.hora_inicio} – ${f.hora_fin}`" />
              </div>
              <p v-else-if="resultado" class="md-body-large q-mb-none" role="status">{{ resultado.mensaje }}</p>
            </template>
          </q-card-section>
        </q-card>
      </div>
    </div>
  </q-page>
</template>

<script>
import { computed, defineComponent, onMounted, ref } from 'vue'
import { date as qdate } from 'quasar'
import { api, mensajeDeError } from '@/services/api.js'

export default defineComponent({
  name: 'DisponibilidadPage',

  setup () {
    const centros = ref([])
    const especialidades = ref([])
    const medicos = ref([])
    const centroId = ref(null)
    const especialidadId = ref(null)
    const medicoId = ref(null)
    const hoy = qdate.formatDate(Date.now(), 'YYYY-MM-DD')
    const fecha = ref(hoy)
    const resultado = ref(null)
    const cargandoListas = ref(false)
    const consultando = ref(false)
    const error = ref('')

    // Solo hoy o fechas futuras (BR-009). El servidor vuelve a validarlo.
    const fechaPermitida = d => d.replaceAll('/', '-') >= hoy

    const fechaLarga = computed(() => fecha.value
      ? new Date(`${fecha.value}T12:00:00`).toLocaleDateString('es-BO', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })
      : '')

    async function cargarLista (ruta, query) {
      cargandoListas.value = true
      try {
        return (await api(ruta, { query })).data
      } catch (e) {
        error.value = mensajeDeError(e)
        return []
      } finally {
        cargandoListas.value = false
      }
    }

    async function alCambiarCentro () {
      especialidadId.value = null
      medicoId.value = null
      medicos.value = []
      resultado.value = null
      especialidades.value = centroId.value ? await cargarLista('/disponibilidad/especialidades', { centro_medico_id: centroId.value }) : []
    }

    async function alCambiarEspecialidad () {
      medicoId.value = null
      resultado.value = null
      medicos.value = especialidadId.value
        ? await cargarLista('/disponibilidad/medicos', { centro_medico_id: centroId.value, especialidad_id: especialidadId.value })
        : []
      if (medicos.value.length === 1) {
        medicoId.value = medicos.value[0].id
        consultar()
      }
    }

    async function consultar () {
      error.value = ''
      if (!medicoId.value || !fecha.value) {
        resultado.value = null
        return
      }
      consultando.value = true
      try {
        resultado.value = await api('/disponibilidad/franjas', { query: { medico_id: medicoId.value, fecha: fecha.value } })
      } catch (e) {
        resultado.value = null
        error.value = mensajeDeError(e)
      } finally {
        consultando.value = false
      }
    }

    onMounted(async () => {
      centros.value = await cargarLista('/disponibilidad/centros')
      if (centros.value.length === 1) {
        centroId.value = centros.value[0].id
        alCambiarCentro()
      }
    })

    return {
      centros, especialidades, medicos, centroId, especialidadId, medicoId, fecha, resultado, cargandoListas, consultando,
      error, fechaPermitida, fechaLarga, alCambiarCentro, alCambiarEspecialidad, consultar
    }
  }
})
</script>

<style scoped>
.md-disp__resultado { background: var(--md-sys-color-surface-container-low); border-radius: var(--md-sys-shape-corner-large); min-block-size: 200px; }
.md-disp__ayuda { color: var(--md-sys-color-on-surface-variant); }
.md-disp__error { background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); }
.md-chip--franja { background: var(--md-sys-color-primary-container); color: var(--md-sys-color-on-primary-container); }
</style>
