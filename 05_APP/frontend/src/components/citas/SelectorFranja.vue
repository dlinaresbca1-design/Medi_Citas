<template>
  <!--
    Elegir centro, especialidad, médico, fecha y franja libre (HU-010/011/012).
    Con `medico-fijo` solo se elige fecha y franja (reprogramación, mismo médico).
    Emite `update:modelValue` con { medico_id, fecha, hora_inicio, hora_fin, medico, especialidad, centro_medico } o null.
  -->
  <div class="row q-col-gutter-lg">
    <div class="col-12 col-md-5 q-gutter-md">
      <template v-if="!medicoFijo">
        <q-select v-model="centroId" outlined dense label="Centro médico *" :options="centros" option-value="id" option-label="nombre"
          emit-value map-options :loading="cargandoListas" @update:model-value="alCambiarCentro">
          <template #no-option><q-item><q-item-section>No hay centros con médicos disponibles.</q-item-section></q-item></template>
        </q-select>
        <q-select v-model="especialidadId" outlined dense label="Especialidad *" :options="especialidades" option-value="id"
          option-label="nombre" emit-value map-options :disable="!centroId" @update:model-value="alCambiarEspecialidad" />
        <q-select v-model="medicoId" outlined dense label="Médico *" :options="medicos" option-value="id"
          option-label="nombre_completo" emit-value map-options :disable="!especialidadId" @update:model-value="consultar" />
      </template>
      <q-date v-model="fecha" mask="YYYY-MM-DD" :options="fechaPermitida" minimal flat bordered class="full-width"
        aria-label="Fecha de la cita" @update:model-value="consultar" @navigation="alNavegar" />
      <!-- RF-29 / BR-014: los feriados de Bolivia aparecen deshabilitados. -->
      <div class="md-body-small md-sel__ayuda q-mt-xs" aria-live="polite">
        <template v-if="feriadosDelMes.length">
          Feriados (sin atención):
          <span v-for="(f, i) in feriadosDelMes" :key="f.fecha">{{ i ? ' · ' : '' }}<strong>{{ f.dia }}</strong> {{ f.nombre }}</span>
        </template>
        <template v-else>Los feriados de Bolivia aparecen deshabilitados.</template>
      </div>
    </div>

    <div class="col-12 col-md-7">
      <q-card flat class="md-sel__resultado">
        <q-card-section>
          <p v-if="!medicoIdEfectivo" class="md-body-large md-sel__ayuda q-mb-none">Elija centro, especialidad y médico.</p>
          <template v-else>
            <h3 class="md-title-medium q-mt-none q-mb-xs">{{ resultado?.medico?.nombre_completo }}</h3>
            <p class="md-body-medium md-sel__ayuda q-mb-md">
              {{ resultado?.medico?.especialidad }} · {{ resultado?.medico?.centro_medico }} · {{ fechaLarga }}
            </p>
            <q-inner-loading :showing="consultando" />
            <q-banner v-if="error" rounded dense class="md-sel__error q-mb-sm" role="alert">{{ error }}</q-banner>
            <div v-if="franjasVisibles.length" class="row q-gutter-sm" role="radiogroup" aria-label="Franjas libres">
              <q-btn v-for="f in franjasVisibles" :key="f.hora_inicio" no-caps unelevated rounded
                role="radio" :aria-checked="String(seleccionada === f.hora_inicio)"
                :class="seleccionada === f.hora_inicio ? 'md-franja md-franja--sel' : 'md-franja'"
                :icon="seleccionada === f.hora_inicio ? 'check' : 'schedule'"
                :label="`${f.hora_inicio} – ${f.hora_fin}`" @click="elegir(f)" />
            </div>
            <template v-else-if="resultado">
              <p class="md-body-large q-mb-none" role="status">
                {{ resultado.mensaje || 'No hay otras franjas disponibles para esta fecha.' }}
              </p>
              <!-- RF-27: sin franjas libres, el paciente puede anotarse en la lista de espera. -->
              <div v-if="listaEspera" class="q-mt-md">
                <p class="md-body-medium md-sel__ayuda q-mb-sm">
                  Si alguien cancela o reprograma su cita de ese día, le avisaremos por correo para que pueda reservar.
                </p>
                <q-btn outline no-caps icon="notification_add" label="Anotarme en la lista de espera"
                  :loading="anotando" @click="anotarEnEspera" />
              </div>
            </template>
          </template>
        </q-card-section>
      </q-card>
    </div>
  </div>
</template>

<script>
import { computed, defineComponent, onMounted, ref, watch } from 'vue'
import { date as qdate, useQuasar } from 'quasar'
import { useRouter } from 'vue-router'
import { api, mensajeDeError } from '@/services/api.js'

export default defineComponent({
  name: 'SelectorFranja',

  props: {
    modelValue: { type: Object, default: null },
    /** Reprogramación: médico fijo y franja actual a excluir. */
    medicoFijo: { type: Number, default: null },
    excluir: { type: Object, default: null }, // { fecha, hora_inicio }
    /** Paciente: ofrecer la lista de espera cuando no hay franjas (RF-27). */
    listaEspera: { type: Boolean, default: false }
  },

  emits: [ 'update:modelValue' ],

  setup (props, { emit }) {
    const $q = useQuasar()
    const router = useRouter()
    const anotando = ref(false)
    const centros = ref([])
    const especialidades = ref([])
    const medicos = ref([])
    const centroId = ref(null)
    const especialidadId = ref(null)
    const medicoId = ref(null)
    const hoy = qdate.formatDate(Date.now(), 'YYYY-MM-DD')
    const fecha = ref(props.excluir?.fecha && props.excluir.fecha >= hoy ? props.excluir.fecha : hoy)
    const resultado = ref(null)
    const seleccionada = ref(null)
    const cargandoListas = ref(false)
    const consultando = ref(false)
    const error = ref('')

    const medicoIdEfectivo = computed(() => props.medicoFijo || medicoId.value)
    // Feriados de Bolivia (RF-29): fecha -> nombre. En un feriado no se atiende (BR-014).
    const feriados = ref({})
    const mesVisible = ref(fecha.value.slice(0, 7))
    const fechaPermitida = d => {
      const iso = d.replaceAll('/', '-')
      return iso >= hoy && !feriados.value[iso]
    }
    const feriadosDelMes = computed(() => Object.entries(feriados.value)
      .filter(([f]) => f.startsWith(mesVisible.value))
      .map(([f, nombre]) => ({ fecha: f, dia: Number(f.slice(8)), nombre })))
    const alNavegar = ({ year, month }) => { mesVisible.value = `${year}-${String(month).padStart(2, '0')}` }

    async function cargarFeriados () {
      const hasta = qdate.formatDate(qdate.addToDate(Date.now(), { days: 730 }), 'YYYY-MM-DD')
      try {
        const resp = await api('/disponibilidad/feriados', { query: { desde: hoy, hasta } })
        feriados.value = Object.fromEntries(resp.data.map(f => [f.fecha, f.nombre]))
      } catch {
        feriados.value = {} // el backend igual rechaza la reserva en un feriado
      }
    }
    const fechaLarga = computed(() => new Date(`${fecha.value}T12:00:00`)
      .toLocaleDateString('es-BO', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }))

    const franjasVisibles = computed(() => (resultado.value?.franjas || []).filter(f =>
      !(props.excluir && props.excluir.fecha === fecha.value && props.excluir.hora_inicio === f.hora_inicio)))

    function limpiarSeleccion () {
      seleccionada.value = null
      emit('update:modelValue', null)
    }

    async function lista (ruta, query) {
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
      limpiarSeleccion()
      especialidades.value = centroId.value ? await lista('/disponibilidad/especialidades', { centro_medico_id: centroId.value }) : []
    }

    async function alCambiarEspecialidad () {
      medicoId.value = null
      resultado.value = null
      limpiarSeleccion()
      medicos.value = especialidadId.value
        ? await lista('/disponibilidad/medicos', { centro_medico_id: centroId.value, especialidad_id: especialidadId.value })
        : []
      if (medicos.value.length === 1) {
        medicoId.value = medicos.value[0].id
        consultar()
      }
    }

    async function consultar () {
      error.value = ''
      limpiarSeleccion()
      if (!medicoIdEfectivo.value || !fecha.value) {
        resultado.value = null
        return
      }
      consultando.value = true
      try {
        resultado.value = await api('/disponibilidad/franjas', { query: { medico_id: medicoIdEfectivo.value, fecha: fecha.value } })
      } catch (e) {
        resultado.value = null
        error.value = mensajeDeError(e)
      } finally {
        consultando.value = false
      }
    }

    async function anotarEnEspera () {
      anotando.value = true
      try {
        const resp = await api('/lista-espera', { method: 'POST', body: { medico_id: medicoIdEfectivo.value, fecha: fecha.value } })
        $q.notify({ type: 'positive', message: resp.message, actions: [{ label: 'Ver lista', color: 'white', noCaps: true, handler: () => router.push('/lista-espera') }] })
      } catch (e) {
        $q.notify({ type: 'negative', message: mensajeDeError(e) })
      } finally {
        anotando.value = false
      }
    }

    function elegir (f) {
      seleccionada.value = f.hora_inicio
      emit('update:modelValue', {
        medico_id: medicoIdEfectivo.value,
        fecha: fecha.value,
        hora_inicio: f.hora_inicio,
        hora_fin: f.hora_fin,
        ...resultado.value.medico
      })
    }

    // Si el padre limpia la selección (p. ej. tras un rechazo), se vuelven a pedir las franjas.
    watch(() => props.modelValue, v => {
      if (v === null && seleccionada.value !== null) consultar()
    })

    onMounted(async () => {
      cargarFeriados()
      if (props.medicoFijo) {
        consultar()
        return
      }
      centros.value = await lista('/disponibilidad/centros')
      if (centros.value.length === 1) {
        centroId.value = centros.value[0].id
        alCambiarCentro()
      }
    })

    return {
      centros, especialidades, medicos, centroId, especialidadId, medicoId, medicoIdEfectivo, fecha, resultado, seleccionada,
      cargandoListas, consultando, error, fechaPermitida, fechaLarga, franjasVisibles, feriadosDelMes, alNavegar,
      anotando, alCambiarCentro, alCambiarEspecialidad, consultar, elegir, anotarEnEspera
    }
  }
})
</script>

<style scoped>
.md-sel__resultado { background: var(--md-sys-color-surface-container-low); border-radius: var(--md-sys-shape-corner-large); min-block-size: 220px; }
.md-sel__ayuda { color: var(--md-sys-color-on-surface-variant); }
.md-sel__error { background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); }
.md-franja { background: var(--md-sys-color-surface-container-highest); color: var(--md-sys-color-on-surface); }
.md-franja--sel { background: var(--md-sys-color-primary); color: var(--md-sys-color-on-primary); }
</style>
