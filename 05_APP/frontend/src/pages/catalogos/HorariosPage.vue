<template>
  <q-page class="q-pa-lg">
    <!-- HU-009 Gestionar horarios de atención (Administrador). Días de la semana recurrentes (S-04). -->
    <div class="row items-center q-mb-md q-gutter-sm">
      <h1 class="md-headline-small q-my-none col">Gestión de horarios</h1>
      <q-btn unelevated no-caps icon="add" label="Nuevo horario" class="md-filled-button" :disable="!medicoId" @click="abrir(null)" />
    </div>

    <q-select v-model="medicoId" class="q-mb-md" outlined dense label="Médico"
      :options="medicos" option-value="id" :option-label="m => `${m.apellidos}, ${m.nombres} · ${m.especialidad} · ${m.centro_medico}${m.estado ? '' : ' (inactivo)'}`"
      emit-value map-options @update:model-value="cargar" />

    <q-banner v-if="error" rounded dense class="md-hor__error q-mb-md" role="alert">{{ error }}</q-banner>

    <q-table v-if="medicoId" flat class="md-hor__tabla" :rows="horarios" :columns="columnas" row-key="id" :loading="cargando"
      :pagination="{ rowsPerPage: 0 }" hide-pagination no-data-label="Este médico todavía no tiene horarios.">
      <template #body-cell-franjas="props">
        <q-td :props="props" style="white-space: normal">
          <span class="md-body-small">{{ props.row.franjas.length }} franjas: {{ props.row.franjas.join(', ') }}</span>
        </q-td>
      </template>
      <template #body-cell-estado="props">
        <q-td :props="props">
          <q-chip dense :icon="props.row.estado ? 'check_circle' : 'block'"
            :class="props.row.estado ? 'md-chip--activo' : 'md-chip--inactivo'" :label="props.row.estado ? 'Activo' : 'Inactivo'" />
        </q-td>
      </template>
      <template #body-cell-acciones="props">
        <q-td :props="props" class="text-right">
          <q-btn flat round dense icon="edit" :aria-label="`Editar horario del ${props.row.dia}`" @click="abrir(props.row)">
            <q-tooltip>Editar</q-tooltip>
          </q-btn>
          <q-btn flat round dense :icon="props.row.estado ? 'toggle_on' : 'toggle_off'"
            :aria-label="`${props.row.estado ? 'Desactivar' : 'Activar'} horario del ${props.row.dia}`" @click="alternar(props.row)">
            <q-tooltip>{{ props.row.estado ? 'Desactivar' : 'Activar' }}</q-tooltip>
          </q-btn>
        </q-td>
      </template>
    </q-table>
    <p v-else class="md-body-large md-hor__ayuda">Elija un médico para ver y definir sus horarios.</p>

    <q-dialog v-model="dialogo" persistent>
      <q-card class="md-hor__form">
        <q-card-section>
          <h2 class="md-title-large q-my-none">{{ editando ? 'Editar horario' : 'Nuevo horario' }}</h2>
        </q-card-section>
        <q-form ref="formulario" novalidate @submit.prevent="guardar">
          <q-card-section class="q-pt-none q-gutter-md">
            <q-banner v-if="errorForm" rounded dense class="md-hor__error" role="alert">{{ errorForm }}</q-banner>

            <div v-if="!editando">
              <div class="md-label-large q-mb-xs">Días *</div>
              <q-option-group v-model="datos.dias" type="checkbox" inline :options="opcionesDias" />
              <div v-if="errores.dias" class="text-negative md-body-small" role="alert">{{ errores.dias }}</div>
            </div>
            <q-select v-else v-model="datos.dia_semana" outlined dense label="Día *" :options="opcionesDias" emit-value map-options
              :error="!!errores.dia_semana" :error-message="errores.dia_semana" />

            <div class="row q-col-gutter-md">
              <q-input v-model="datos.hora_inicio" class="col-6" type="time" outlined dense label="Hora de inicio *"
                :rules="[v => !!v || 'Indique la hora de inicio.']" lazy-rules
                :error="!!errores.hora_inicio" :error-message="errores.hora_inicio" />
              <q-input v-model="datos.hora_fin" class="col-6" type="time" outlined dense label="Hora de fin *"
                :rules="[v => !!v || 'Indique la hora de fin.', v => !datos.hora_inicio || v > datos.hora_inicio || 'Debe ser posterior a la hora de inicio.']" lazy-rules
                :error="!!errores.hora_fin" :error-message="errores.hora_fin" />
            </div>
            <q-input v-model.number="datos.duracion_franja_minutos" type="number" min="5" max="240" outlined dense
              label="Duración de cada franja (minutos) *" hint="Por defecto 30 minutos."
              :rules="[v => (Number.isInteger(v) && v >= 5 && v <= 240) || 'Entre 5 y 240 minutos.']" lazy-rules
              :error="!!errores.duracion_franja_minutos" :error-message="errores.duracion_franja_minutos" />

            <div class="md-body-medium md-hor__ayuda" aria-live="polite">
              <template v-if="vistaPrevia.length">Franjas: {{ vistaPrevia.join(', ') }}</template>
              <template v-else>Indique un horario válido para ver las franjas.</template>
            </div>
          </q-card-section>
          <q-card-actions align="right" class="q-pa-md">
            <q-btn flat no-caps label="Cancelar" :disable="guardando" @click="dialogo = false" />
            <q-btn unelevated no-caps type="submit" class="md-filled-button" label="Guardar" :loading="guardando" />
          </q-card-actions>
        </q-form>
      </q-card>
    </q-dialog>
  </q-page>
</template>

<script>
import { computed, defineComponent, onMounted, reactive, ref } from 'vue'
import { useRoute } from 'vue-router'
import { useQuasar } from 'quasar'
import { api, ApiError, mensajeDeError } from '@/services/api.js'
import { useCambioEstado } from '@/composables/useCambioEstado.js'

const DIAS = [ 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo' ]

const columnas = [
  { name: 'dia', label: 'Día', align: 'left', field: 'dia' },
  { name: 'horario', label: 'Horario', align: 'left', field: r => `${r.hora_inicio} – ${r.hora_fin}` },
  { name: 'duracion', label: 'Franja', align: 'left', field: r => `${r.duracion_franja_minutos} min` },
  { name: 'franjas', label: 'Franjas generadas', align: 'left', field: 'franjas' },
  { name: 'estado', label: 'Estado', align: 'left', field: 'estado' },
  { name: 'acciones', label: 'Acciones', align: 'right', field: 'id' }
]

const aMin = h => { const [ a, b ] = h.split(':').map(Number); return a * 60 + b }
const aHora = m => `${String(Math.floor(m / 60)).padStart(2, '0')}:${String(m % 60).padStart(2, '0')}`

export default defineComponent({
  name: 'HorariosPage',

  setup () {
    const $q = useQuasar()
    const route = useRoute()
    const { cambiarEstado } = useCambioEstado()
    const medicos = ref([])
    const medicoId = ref(route.query.medico ? Number(route.query.medico) : null)
    const horarios = ref([])
    const cargando = ref(false)
    const error = ref('')
    const dialogo = ref(false)
    const editando = ref(null)
    const formulario = ref(null)
    const datos = reactive({ dias: [], dia_semana: 1, hora_inicio: '', hora_fin: '', duracion_franja_minutos: 30 })
    const errores = reactive({})
    const errorForm = ref('')
    const guardando = ref(false)

    // Misma regla que el backend: franjas completas dentro de [inicio, fin).
    const vistaPrevia = computed(() => {
      const d = Number(datos.duracion_franja_minutos)
      if (!datos.hora_inicio || !datos.hora_fin || !(d >= 5)) return []
      const fin = aMin(datos.hora_fin)
      const franjas = []
      for (let t = aMin(datos.hora_inicio); t + d <= fin; t += d) franjas.push(aHora(t))
      return franjas
    })

    async function cargar () {
      if (!medicoId.value) return
      cargando.value = true
      error.value = ''
      try {
        horarios.value = (await api('/horarios', { query: { medico_id: medicoId.value } })).data
      } catch (e) {
        error.value = mensajeDeError(e)
      } finally {
        cargando.value = false
      }
    }

    function abrir (horario) {
      editando.value = horario
      Object.keys(errores).forEach(k => delete errores[k])
      errorForm.value = ''
      Object.assign(datos, horario
        ? { dias: [], dia_semana: horario.dia_semana, hora_inicio: horario.hora_inicio, hora_fin: horario.hora_fin, duracion_franja_minutos: horario.duracion_franja_minutos }
        : { dias: [], dia_semana: 1, hora_inicio: '08:00', hora_fin: '12:00', duracion_franja_minutos: 30 })
      dialogo.value = true
    }

    async function guardar () {
      Object.keys(errores).forEach(k => delete errores[k])
      errorForm.value = ''
      if (!editando.value && datos.dias.length === 0) {
        errores.dias = 'Seleccione al menos un día.'
        return
      }
      if (!(await formulario.value.validate())) return

      const comunes = { hora_inicio: datos.hora_inicio, hora_fin: datos.hora_fin, duracion_franja_minutos: datos.duracion_franja_minutos }
      guardando.value = true
      try {
        const resp = editando.value
          ? await api(`/horarios/${editando.value.id}`, { method: 'PUT', body: { ...comunes, dia_semana: datos.dia_semana } })
          : await api('/horarios', { method: 'POST', body: { ...comunes, medico_id: medicoId.value, dias: datos.dias } })
        $q.notify({ type: 'positive', message: resp.message })
        dialogo.value = false
        cargar()
      } catch (e) {
        if (e instanceof ApiError && e.status === 422) {
          for (const [campo, m] of Object.entries(e.errors)) errores[campo.startsWith('dias') ? 'dias' : campo] = m[0]
        } else {
          errorForm.value = mensajeDeError(e)
        }
      } finally {
        guardando.value = false
      }
    }

    function alternar (h) {
      cambiarEstado({
        url: `/horarios/${h.id}/estado`,
        activar: !h.estado,
        nombre: `el horario del ${h.dia.toLowerCase()} de ${h.hora_inicio} a ${h.hora_fin}`,
        efecto: 'Ya no generará franjas para nuevas reservas.',
        alTerminar: cargar
      })
    }

    onMounted(async () => {
      try {
        medicos.value = (await api('/medicos')).data
      } catch (e) {
        error.value = mensajeDeError(e)
      }
      cargar()
    })

    return {
      medicos, medicoId, horarios, cargando, error, columnas, dialogo, editando, formulario, datos, errores, errorForm,
      guardando, vistaPrevia, opcionesDias: DIAS.map((label, i) => ({ label, value: i + 1 })), cargar, abrir, guardar, alternar
    }
  }
})
</script>

<style scoped>
.md-hor__tabla { background: var(--md-sys-color-surface-container-low); border-radius: var(--md-sys-shape-corner-large); }
.md-hor__form {
  inline-size: min(100%, 600px); max-inline-size: 600px;
  background: var(--md-sys-color-surface-container-high); color: var(--md-sys-color-on-surface);
  border-radius: var(--md-sys-shape-corner-extra-large);
}
.md-hor__ayuda { color: var(--md-sys-color-on-surface-variant); }
.md-hor__error { background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); }
.md-chip--activo { background: var(--md-sys-color-secondary-container); color: var(--md-sys-color-on-secondary-container); }
.md-chip--inactivo { background: var(--md-sys-color-surface-container-highest); color: var(--md-sys-color-on-surface-variant); }
</style>
