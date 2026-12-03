<template>
  <q-page class="q-pa-lg">
    <!--
      HU-022 Reporte de pacientes atendidos (Administrador y Contabilidad): pacientes distintos
      con cita Atendida en el día, la semana (lunes a domingo) o el mes. Solo cifras (BR-013).
    -->
    <h1 class="md-headline-small q-mt-none q-mb-md">Reporte de pacientes atendidos</h1>

    <q-form ref="formulario" class="row q-col-gutter-md q-mb-md items-start" novalidate @submit.prevent="generar">
      <div class="col-12 col-md-4">
        <q-btn-toggle v-model="filtros.periodo" no-caps unelevated spread toggle-color="primary"
          :options="[{ label: 'Día', value: 'dia' }, { label: 'Semana', value: 'semana' }, { label: 'Mes', value: 'mes' }]" />
      </div>
      <q-input v-model="filtros.fecha" class="col-12 col-sm-6 col-md-3" type="date" outlined dense stack-label
        :label="filtros.periodo === 'dia' ? 'Día *' : filtros.periodo === 'semana' ? 'Un día de la semana *' : 'Un día del mes *'"
        :rules="[v => !!v || 'Indique la fecha del período.']" lazy-rules />
      <div class="col-12 col-md-5 row q-gutter-sm">
        <q-btn type="submit" unelevated no-caps icon="insights" class="md-filled-button" label="Generar reporte" :loading="cargando" />
        <botones-exportar ruta="/reportes/atendidos/exportar" :filtros="generado" />
      </div>
    </q-form>

    <q-banner v-if="error" rounded dense class="md-rep__error q-mb-md" role="alert">{{ error }}</q-banner>

    <template v-if="reporte">
      <p class="md-body-large md-rep__sub q-mb-md">{{ reporte.filtros.descripcion }}</p>
      <div class="row q-col-gutter-md">
        <div v-for="c in reporte.por_centro" :key="c.centro_medico" class="col-12 col-sm-6 col-md-3">
          <q-card flat class="md-rep__dato full-height">
            <q-card-section>
              <div class="md-display-small">{{ c.pacientes }}</div>
              <div class="md-label-large md-rep__sub">{{ c.centro_medico }}</div>
            </q-card-section>
          </q-card>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
          <q-card flat class="md-rep__total full-height">
            <q-card-section>
              <div class="md-display-small">{{ reporte.total }}</div>
              <div class="md-label-large">Total de pacientes distintos</div>
            </q-card-section>
          </q-card>
        </div>
      </div>
      <p class="md-body-small md-rep__sub q-mt-md">
        Un paciente atendido en dos centros cuenta en cada centro, pero una sola vez en el total.
      </p>
    </template>
    <p v-else-if="!cargando" class="md-body-large md-rep__sub">Elija el período y genere el reporte.</p>
  </q-page>
</template>

<script>
import { defineComponent, reactive, ref } from 'vue'
import BotonesExportar from './BotonesExportar.vue'
import { api, mensajeDeError } from '@/services/api.js'

export default defineComponent({
  name: 'ReporteAtendidosPage',
  components: { BotonesExportar },

  setup () {
    const formulario = ref(null)
    const filtros = reactive({ periodo: 'dia', fecha: new Date().toLocaleDateString('en-CA') })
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
        reporte.value = await api('/reportes/atendidos', { query: usados })
        generado.value = usados
      } catch (e) {
        reporte.value = null
        generado.value = null
        error.value = mensajeDeError(e)
      } finally {
        cargando.value = false
      }
    }

    return { formulario, filtros, reporte, generado, cargando, error, generar }
  }
})
</script>

<style scoped>
.md-rep__sub { color: var(--md-sys-color-on-surface-variant); }
.md-rep__dato { background: var(--md-sys-color-surface-container); border-radius: var(--md-sys-shape-corner-large); }
.md-rep__total { background: var(--md-sys-color-primary-container); color: var(--md-sys-color-on-primary-container); border-radius: var(--md-sys-shape-corner-large); }
.md-rep__error { background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); }
</style>
