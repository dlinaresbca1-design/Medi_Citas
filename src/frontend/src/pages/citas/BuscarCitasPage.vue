<template>
  <q-page class="q-pa-lg">
    <!--
      HU-016 Buscar citas (Personal administrativo y Administrador).
      Los filtros se combinan. Sin filtros se listan las citas desde hace un año (H-04).
      Solo el Personal administrativo puede cancelar o reprogramar desde aquí.
    -->
    <h1 class="md-headline-small q-mt-none q-mb-md">Buscar citas</h1>

    <div class="row q-col-gutter-md q-mb-md">
      <q-input v-model="filtros.paciente" class="col-12 col-md-4" outlined dense clearable debounce="400"
        label="Paciente (nombre o documento)" @update:model-value="recargar" />
      <q-select v-model="filtros.medico_id" class="col-12 col-md-4" outlined dense clearable label="Médico"
        :options="opciones.medicos" option-value="id" :option-label="m => `${m.nombre} · ${m.especialidad}`" emit-value map-options
        @update:model-value="recargar" />
      <q-select v-model="filtros.centro_medico_id" class="col-12 col-md-4" outlined dense clearable label="Centro"
        :options="opciones.centros" option-value="id" option-label="nombre" emit-value map-options @update:model-value="recargar" />
      <q-select v-model="filtros.estado" class="col-12 col-md-4" outlined dense clearable label="Estado"
        :options="opciones.estados" emit-value map-options @update:model-value="recargar" />
      <q-input v-model="filtros.fecha" class="col-12 col-md-4" type="date" outlined dense clearable label="Fecha" stack-label
        @update:model-value="recargar" />
      <div class="col-12 col-md-4 flex items-center">
        <q-btn flat no-caps icon="filter_alt_off" label="Limpiar filtros" @click="limpiar" />
      </div>
    </div>

    <q-banner v-if="error" rounded dense class="md-bus__error q-mb-md" role="alert">{{ error }}</q-banner>

    <q-table flat class="md-bus__tabla" :rows="citas" :columns="columnas" row-key="id" :loading="cargando"
      v-model:pagination="paginacion" :rows-per-page-options="[10, 25, 50]" @request="alPaginar"
      :no-data-label="mensaje || 'No se encontraron citas.'">
      <template #body-cell-estado="props">
        <q-td :props="props"><estado-cita :estado="props.row.estado" :texto="props.row.estado_texto" /></q-td>
      </template>
      <template #body-cell-acciones="props">
        <q-td :props="props" class="text-right">
          <template v-if="props.row.admite_cambios">
            <q-btn flat round dense icon="update" :aria-label="`Reprogramar la cita de ${props.row.paciente}`" @click="reprogramar(props.row)">
              <q-tooltip>Reprogramar</q-tooltip>
            </q-btn>
            <q-btn flat round dense icon="event_busy" class="text-negative" :aria-label="`Cancelar la cita de ${props.row.paciente}`" @click="cancelar(props.row)">
              <q-tooltip>Cancelar</q-tooltip>
            </q-btn>
          </template>
        </q-td>
      </template>
    </q-table>

    <reprogramar-dialog v-model="dialogoReprogramar" :cita="citaAReprogramar" @reprogramada="alReprogramar" />
  </q-page>
</template>

<script>
import { defineComponent, onMounted, reactive, ref } from 'vue'
import ReprogramarDialog from '@/components/citas/ReprogramarDialog.vue'
import EstadoCita from './EstadoCita.vue'
import { api, mensajeDeError } from '@/services/api.js'
import { useAccionesCita } from '@/composables/useAccionesCita.js'

const columnas = [
  { name: 'fecha', label: 'Fecha', align: 'left', field: 'fecha' },
  { name: 'hora', label: 'Hora', align: 'left', field: 'hora_inicio' },
  { name: 'paciente', label: 'Paciente', align: 'left', field: r => `${r.paciente} (${r.documento_identidad})` },
  { name: 'medico', label: 'Médico', align: 'left', field: 'medico' },
  { name: 'especialidad', label: 'Especialidad', align: 'left', field: 'especialidad' },
  { name: 'centro', label: 'Centro', align: 'left', field: 'centro_medico' },
  { name: 'motivo', label: 'Motivo', align: 'left', field: 'motivo', format: v => v || '—', style: 'max-width: 220px; white-space: normal' },
  { name: 'estado', label: 'Estado', align: 'left', field: 'estado' },
  { name: 'acciones', label: '', align: 'right', field: 'id' }
]

const VACIOS = { paciente: '', medico_id: null, centro_medico_id: null, estado: null, fecha: '' }

export default defineComponent({
  name: 'BuscarCitasPage',
  components: { ReprogramarDialog, EstadoCita },

  setup () {
    const citas = ref([])
    const opciones = reactive({ medicos: [], centros: [], estados: [] })
    const filtros = reactive({ ...VACIOS })
    const paginacion = ref({ page: 1, rowsPerPage: 10, rowsNumber: 0 })
    const cargando = ref(false)
    const error = ref('')
    const mensaje = ref('')

    async function cargar () {
      cargando.value = true
      error.value = ''
      try {
        const resp = await api('/citas', { query: { ...filtros, pagina: paginacion.value.page, por_pagina: paginacion.value.rowsPerPage } })
        citas.value = resp.data
        mensaje.value = resp.mensaje
        paginacion.value = { ...paginacion.value, page: resp.pagina, rowsNumber: resp.total }
      } catch (e) {
        error.value = mensajeDeError(e)
      } finally {
        cargando.value = false
      }
    }

    const { dialogoReprogramar, citaAReprogramar, cancelar, reprogramar, alReprogramar } = useAccionesCita(cargar)

    function recargar () {
      paginacion.value = { ...paginacion.value, page: 1 }
      cargar()
    }

    function limpiar () {
      Object.assign(filtros, VACIOS)
      recargar()
    }

    function alPaginar ({ pagination }) {
      paginacion.value = { ...paginacion.value, page: pagination.page, rowsPerPage: pagination.rowsPerPage }
      cargar()
    }

    onMounted(async () => {
      try {
        Object.assign(opciones, await api('/citas/filtros'))
      } catch (e) {
        error.value = mensajeDeError(e)
      }
      cargar()
    })

    return {
      citas, opciones, filtros, paginacion, cargando, error, mensaje, columnas, recargar, limpiar, alPaginar,
      dialogoReprogramar, citaAReprogramar, cancelar, reprogramar, alReprogramar
    }
  }
})
</script>

<style scoped>
.md-bus__tabla { background: var(--md-sys-color-surface-container-low); border-radius: var(--md-sys-shape-corner-large); }
.md-bus__error { background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); }
</style>
