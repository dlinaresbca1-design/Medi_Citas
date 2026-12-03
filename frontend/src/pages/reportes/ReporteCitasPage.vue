<template>
  <q-page class="q-pa-lg">
    <!--
      HU-021 Reporte de citas (Administrador y Contabilidad). Sin información clínica (BR-013).
      La exportación usa los filtros del reporte generado, no los del formulario si cambiaron después.
    -->
    <h1 class="md-headline-small q-mt-none q-mb-md">Reporte de citas</h1>

    <q-form ref="formulario" class="row q-col-gutter-md q-mb-md" novalidate @submit.prevent="generar">
      <q-input v-model="filtros.desde" class="col-12 col-sm-6 col-md-3" type="date" outlined dense stack-label label="Desde *"
        :rules="[v => !!v || 'Indique la fecha inicial.']" lazy-rules />
      <q-input v-model="filtros.hasta" class="col-12 col-sm-6 col-md-3" type="date" outlined dense stack-label label="Hasta *"
        :rules="[v => !!v || 'Indique la fecha final.', v => !filtros.desde || v >= filtros.desde || 'La fecha final es anterior a la inicial.']" lazy-rules />
      <q-select v-model="filtros.centro_medico_id" class="col-12 col-sm-6 col-md-3" outlined dense clearable label="Centro"
        :options="opciones.centros" option-value="id" option-label="nombre" emit-value map-options />
      <q-select v-model="filtros.especialidad_id" class="col-12 col-sm-6 col-md-3" outlined dense clearable label="Especialidad"
        :options="opciones.especialidades" option-value="id" option-label="nombre" emit-value map-options />
      <q-select v-model="filtros.medico_id" class="col-12 col-sm-6 col-md-3" outlined dense clearable label="Médico"
        :options="opciones.medicos" option-value="id" option-label="nombre" emit-value map-options />
      <q-select v-model="filtros.estado" class="col-12 col-sm-6 col-md-3" outlined dense clearable label="Estado"
        :options="opciones.estados" emit-value map-options />
      <div class="col-12 col-md-6 row items-start q-gutter-sm">
        <q-btn type="submit" unelevated no-caps icon="insights" class="md-filled-button" label="Generar reporte" :loading="cargando" />
        <botones-exportar ruta="/reportes/citas/exportar" :filtros="generado" />
      </div>
    </q-form>

    <q-banner v-if="error" rounded dense class="md-rep__error q-mb-md" role="alert">{{ error }}</q-banner>

    <template v-if="reporte">
      <p class="md-body-large md-rep__sub q-mb-md">{{ reporte.filtros.descripcion }}</p>

      <div class="row q-col-gutter-md q-mb-lg">
        <div v-for="c in reporte.resumen" :key="c.clave" class="col-6 col-sm-4 col-md-2">
          <q-card flat class="md-rep__dato full-height">
            <q-card-section class="q-pa-md">
              <div class="md-display-small">{{ c.cantidad }}</div>
              <div class="md-label-large md-rep__sub">{{ c.categoria }}</div>
            </q-card-section>
          </q-card>
        </div>
      </div>
      <p class="md-title-medium">Total: {{ reporte.total }} citas</p>

      <q-table flat class="md-rep__tabla" :rows="reporte.filas" :columns="columnas" row-key="id"
        :pagination="{ rowsPerPage: 25 }" :rows-per-page-options="[25, 50, 100, 0]"
        no-data-label="No hay citas en el rango y filtros indicados." />
    </template>
    <p v-else-if="!cargando" class="md-body-large md-rep__sub">Elija el rango de fechas y genere el reporte.</p>
  </q-page>
</template>

<script>
import { defineComponent, onMounted, reactive, ref } from 'vue'
import BotonesExportar from './BotonesExportar.vue'
import { api, mensajeDeError } from '@/services/api.js'

const ddmmaaaa = iso => iso.split('-').reverse().join('/')

const columnas = [
  { name: 'fecha', label: 'Fecha', align: 'left', field: 'fecha', format: ddmmaaaa, sortable: true },
  { name: 'hora', label: 'Hora', align: 'left', field: 'hora', sortable: true },
  { name: 'paciente', label: 'Paciente', align: 'left', field: 'paciente', sortable: true },
  { name: 'medico', label: 'Médico', align: 'left', field: 'medico', sortable: true },
  { name: 'especialidad', label: 'Especialidad', align: 'left', field: 'especialidad', sortable: true },
  { name: 'centro', label: 'Centro', align: 'left', field: 'centro_medico', sortable: true },
  { name: 'estado', label: 'Estado', align: 'left', field: 'estado_texto', sortable: true }
]

function inicioDeMes () {
  const d = new Date()
  return new Date(d.getFullYear(), d.getMonth(), 1).toLocaleDateString('en-CA')
}

export default defineComponent({
  name: 'ReporteCitasPage',
  components: { BotonesExportar },

  setup () {
    const formulario = ref(null)
    const opciones = reactive({ centros: [], especialidades: [], medicos: [], estados: [] })
    const filtros = reactive({
      desde: inicioDeMes(), hasta: new Date().toLocaleDateString('en-CA'),
      centro_medico_id: null, especialidad_id: null, medico_id: null, estado: null
    })
    const reporte = ref(null)
    const generado = ref(null)
    const cargando = ref(false)
    const error = ref('')

    async function generar () {
      error.value = ''
      if (!(await formulario.value.validate())) return
      cargando.value = true
      const usados = { ...filtros }
      try {
        reporte.value = await api('/reportes/citas', { query: usados })
        generado.value = usados
      } catch (e) {
        reporte.value = null
        generado.value = null
        error.value = mensajeDeError(e)
      } finally {
        cargando.value = false
      }
    }

    onMounted(async () => {
      try {
        Object.assign(opciones, await api('/reportes/filtros'))
      } catch (e) {
        error.value = mensajeDeError(e)
      }
    })

    return { formulario, opciones, filtros, reporte, generado, cargando, error, columnas, generar }
  }
})
</script>

<style scoped>
.md-rep__sub { color: var(--md-sys-color-on-surface-variant); }
.md-rep__dato { background: var(--md-sys-color-surface-container); border-radius: var(--md-sys-shape-corner-large); }
.md-rep__tabla { background: var(--md-sys-color-surface-container-low); border-radius: var(--md-sys-shape-corner-large); }
.md-rep__error { background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); }
</style>
