<template>
  <q-page class="q-pa-lg">
    <!--
      HU-028 Indicador de inasistencias (Administrador y Contabilidad): de las citas ya cerradas
      (Atendidas + No asistió) del rango, qué porcentaje fueron inasistencias, por especialidad y
      por médico. Solo cifras (BR-013).
    -->
    <h1 class="md-headline-small q-mt-none q-mb-md">Indicador de inasistencias</h1>

    <q-form ref="formulario" class="row q-col-gutter-md q-mb-md items-start" novalidate @submit.prevent="generar">
      <q-input v-model="filtros.desde" class="col-12 col-sm-6 col-md-3" type="date" outlined dense stack-label label="Desde *"
        :rules="[v => !!v || 'Indique la fecha inicial.']" lazy-rules />
      <q-input v-model="filtros.hasta" class="col-12 col-sm-6 col-md-3" type="date" outlined dense stack-label label="Hasta *"
        :rules="[v => !!v || 'Indique la fecha final.', v => !filtros.desde || v >= filtros.desde || 'La fecha final es anterior a la inicial.']"
        lazy-rules />
      <q-select v-model="filtros.centro_medico_id" class="col-12 col-sm-6 col-md-3" outlined dense clearable label="Centro médico"
        :options="centros" option-value="id" option-label="nombre" emit-value map-options />
      <div class="col-12 col-md-3">
        <q-btn type="submit" unelevated no-caps icon="insights" class="md-filled-button" label="Generar" :loading="cargando" />
      </div>
    </q-form>

    <q-banner v-if="error" rounded dense class="md-ina__error q-mb-md" role="alert">{{ error }}</q-banner>

    <template v-if="reporte">
      <p class="md-body-large md-ina__sub q-mb-md">{{ reporte.filtros.descripcion }}</p>

      <div class="row q-col-gutter-md q-mb-lg">
        <div class="col-12 col-sm-4">
          <q-card flat class="md-ina__total full-height">
            <q-card-section>
              <div class="md-display-small">{{ porcentaje(reporte.total.tasa) }}</div>
              <div class="md-label-large">Tasa de inasistencias</div>
            </q-card-section>
          </q-card>
        </div>
        <div class="col-6 col-sm-4">
          <q-card flat class="md-ina__dato full-height">
            <q-card-section>
              <div class="md-display-small">{{ reporte.total.no_asistio }}</div>
              <div class="md-label-large md-ina__sub">No asistió</div>
            </q-card-section>
          </q-card>
        </div>
        <div class="col-6 col-sm-4">
          <q-card flat class="md-ina__dato full-height">
            <q-card-section>
              <div class="md-display-small">{{ reporte.total.cerradas }}</div>
              <div class="md-label-large md-ina__sub">Citas cerradas (atendidas + no asistió)</div>
            </q-card-section>
          </q-card>
        </div>
      </div>

      <p v-if="reporte.total.cerradas === 0" class="md-body-large" role="status">
        No hay citas atendidas ni inasistencias en el rango indicado.
      </p>

      <template v-else>
        <h2 class="md-title-large q-mb-sm">Por especialidad</h2>
        <q-table flat bordered class="q-mb-lg" :rows="reporte.por_especialidad" :columns="columnas(false)" row-key="nombre"
          :pagination="{ rowsPerPage: 0 }" hide-bottom>
          <template #body-cell-tasa="props"><q-td :props="props"><barra-tasa :tasa="props.value" /></q-td></template>
        </q-table>

        <h2 class="md-title-large q-mb-sm">Por médico</h2>
        <q-table flat bordered :rows="reporte.por_medico" :columns="columnas(true)" row-key="nombre"
          :pagination="{ rowsPerPage: 0 }" hide-bottom>
          <template #body-cell-tasa="props"><q-td :props="props"><barra-tasa :tasa="props.value" /></q-td></template>
        </q-table>

        <p class="md-body-small md-ina__sub q-mt-md">
          Tasa = citas «No asistió» ÷ citas cerradas. Las citas confirmadas, canceladas o reprogramadas no cuentan,
          porque todavía no se sabe si el paciente faltó.
        </p>
      </template>
    </template>
    <p v-else-if="!cargando" class="md-body-large md-ina__sub">Elija el rango de fechas y genere el indicador.</p>
  </q-page>
</template>

<script>
import { defineComponent, h, onMounted, reactive, ref } from 'vue'
import { QLinearProgress } from 'quasar'
import { api, mensajeDeError } from '@/services/api.js'

const porcentaje = t => (t === null || t === undefined ? '—' : `${t.toLocaleString('es-BO')} %`)

/* Barra horizontal con el porcentaje escrito al lado (el color no es la única pista). */
const BarraTasa = {
  props: { tasa: { type: Number, default: null } },
  setup (props) {
    return () => h('div', { class: 'row items-center no-wrap q-gutter-sm', style: 'min-inline-size: 160px' }, [
      h(QLinearProgress, { value: (props.tasa || 0) / 100, rounded: true, size: '10px', class: 'col', color: 'negative', trackColor: 'grey-3' }),
      h('span', { class: 'md-label-large', style: 'min-inline-size: 56px; text-align: end' }, porcentaje(props.tasa))
    ])
  }
}

export default defineComponent({
  name: 'ReporteInasistenciasPage',
  components: { BarraTasa },

  setup () {
    const hoy = new Date()
    const formulario = ref(null)
    const filtros = reactive({
      desde: new Date(hoy.getFullYear(), hoy.getMonth(), 1).toLocaleDateString('en-CA'),
      hasta: hoy.toLocaleDateString('en-CA'),
      centro_medico_id: null
    })
    const centros = ref([])
    const reporte = ref(null)
    const cargando = ref(false)
    const error = ref('')

    const columnas = conEspecialidad => [
      { name: 'nombre', label: conEspecialidad ? 'Médico' : 'Especialidad', field: 'nombre', align: 'left' },
      ...(conEspecialidad ? [{ name: 'especialidad', label: 'Especialidad', field: 'especialidad', align: 'left' }] : []),
      { name: 'atendidas', label: 'Atendidas', field: 'atendidas', align: 'right' },
      { name: 'no_asistio', label: 'No asistió', field: 'no_asistio', align: 'right' },
      { name: 'tasa', label: 'Tasa de inasistencias', field: 'tasa', align: 'left' }
    ]

    async function generar () {
      error.value = ''
      if (!(await formulario.value.validate())) return
      cargando.value = true
      try {
        reporte.value = await api('/reportes/inasistencias', { query: { ...filtros } })
      } catch (e) {
        reporte.value = null
        error.value = mensajeDeError(e)
      } finally {
        cargando.value = false
      }
    }

    onMounted(async () => {
      try {
        centros.value = (await api('/reportes/filtros')).centros
      } catch (e) {
        error.value = mensajeDeError(e)
      }
    })

    return { formulario, filtros, centros, reporte, cargando, error, columnas, porcentaje, generar }
  }
})
</script>

<style scoped>
.md-ina__sub { color: var(--md-sys-color-on-surface-variant); }
.md-ina__dato { background: var(--md-sys-color-surface-container); border-radius: var(--md-sys-shape-corner-large); }
.md-ina__total { background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); border-radius: var(--md-sys-shape-corner-large); }
.md-ina__error { background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); }
</style>
