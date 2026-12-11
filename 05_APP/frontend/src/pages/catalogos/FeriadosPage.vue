<template>
  <q-page class="q-pa-lg">
    <!--
      HU-029 Feriados de Bolivia (Administrador). Los feriados de ley (DS 2750) y la efeméride
      departamental se calculan solos; aquí se registran los cambios que decreta el Gobierno cada
      año: un feriado adicional o la anulación (traslado) de uno de ley. En un feriado nadie puede
      reservar ni reprogramar citas (BR-014).
    -->
    <div class="row items-center q-gutter-sm q-mb-md">
      <h1 class="md-headline-small q-my-none col">Feriados de Bolivia</h1>
      <q-btn flat round icon="chevron_left" aria-label="Año anterior" @click="cambiarAnio(-1)" />
      <span class="md-title-large">{{ anio }}</span>
      <q-btn flat round icon="chevron_right" aria-label="Año siguiente" @click="cambiarAnio(1)" />
    </div>

    <p class="md-body-medium md-fer__sub q-mb-md">
      Feriados nacionales del DS 2750 (con traslado al lunes si caen en domingo, DS 5483)
      <template v-if="departamento">y efeméride departamental de {{ departamento }}</template>.
      En estas fechas los centros no atienden: no se pueden reservar ni reprogramar citas.
    </p>

    <q-banner v-if="error" rounded dense class="md-fer__error q-mb-md" role="alert">{{ error }}</q-banner>

    <div class="row q-col-gutter-lg">
      <div class="col-12 col-lg-7">
        <h2 class="md-title-medium q-mt-none q-mb-sm">Calendario {{ anio }}</h2>
        <q-table flat bordered :rows="feriados" :columns="columnas" row-key="fecha" :loading="cargando"
          :pagination="{ rowsPerPage: 0 }" hide-bottom no-data-label="Sin feriados.">
          <template #body-cell-origen="props">
            <q-td :props="props"><q-chip dense :icon="ORIGEN[props.value].icon" :label="ORIGEN[props.value].label" /></q-td>
          </template>
          <template #body-cell-citas_confirmadas="props">
            <q-td :props="props">
              <q-chip v-if="props.value" dense icon="warning" class="md-fer__aviso"
                :label="`${props.value} por reprogramar`" />
              <span v-else>—</span>
            </q-td>
          </template>
        </q-table>
      </div>

      <div class="col-12 col-lg-5">
        <h2 class="md-title-medium q-mt-none q-mb-sm">Registrar un cambio decretado</h2>
        <q-form ref="formulario" class="q-gutter-md" novalidate @submit.prevent="guardar">
          <q-option-group v-model="nuevo.tipo" inline :options="[
            { label: 'Feriado adicional', value: 'adicional' },
            { label: 'Anular un feriado de ley (traslado)', value: 'anulado' }
          ]" />
          <q-input v-model="nuevo.fecha" type="date" outlined dense stack-label label="Fecha *"
            :rules="[v => !!v || 'Indique la fecha.']" lazy-rules />
          <q-input v-model="nuevo.nombre" outlined dense maxlength="150"
            :label="nuevo.tipo === 'adicional' ? 'Nombre del feriado *' : 'Motivo (por ejemplo, «trasladado al 23/01») *'"
            :rules="[v => !!(v && v.trim()) || 'Indique el nombre.']" lazy-rules />
          <q-input v-model="nuevo.norma" outlined dense maxlength="100" label="Norma (por ejemplo, DS 5521)" />
          <q-btn type="submit" unelevated no-caps icon="event_busy" class="md-filled-button" label="Registrar" :loading="guardando" />
        </q-form>

        <h2 class="md-title-medium q-mt-lg q-mb-sm">Cambios registrados en {{ anio }}</h2>
        <p v-if="!cambios.length" class="md-body-medium md-fer__sub">No hay cambios decretados para este año.</p>
        <q-list v-else bordered separator class="rounded-borders">
          <q-item v-for="c in cambios" :key="c.id">
            <q-item-section>
              <q-item-label>{{ formato(c.fecha) }} · {{ c.nombre }}</q-item-label>
              <q-item-label caption>
                {{ c.tipo === 'adicional' ? 'Feriado adicional' : 'Feriado de ley anulado' }}<template v-if="c.norma"> · {{ c.norma }}</template>
              </q-item-label>
            </q-item-section>
            <q-item-section side>
              <q-toggle :model-value="c.estado" :label="c.estado ? 'Vigente' : 'Inactivo'" left-label
                @update:model-value="v => cambiarEstado(c, v)" />
            </q-item-section>
          </q-item>
        </q-list>
      </div>
    </div>
  </q-page>
</template>

<script>
import { defineComponent, onMounted, reactive, ref } from 'vue'
import { useQuasar } from 'quasar'
import { api, mensajeDeError } from '@/services/api.js'

const ORIGEN = {
  ley: { label: 'Nacional', icon: 'flag' },
  departamental: { label: 'Departamental', icon: 'location_city' },
  decreto: { label: 'Decretado', icon: 'gavel' }
}

const formato = iso => new Date(`${iso}T12:00:00`).toLocaleDateString('es-BO', { weekday: 'long', day: 'numeric', month: 'long' })

export default defineComponent({
  name: 'FeriadosPage',

  setup () {
    const $q = useQuasar()
    const anio = ref(new Date().getFullYear())
    const departamento = ref(null)
    const feriados = ref([])
    const cambios = ref([])
    const cargando = ref(false)
    const guardando = ref(false)
    const error = ref('')
    const formulario = ref(null)
    const nuevo = reactive({ tipo: 'adicional', fecha: '', nombre: '', norma: '' })

    const columnas = [
      { name: 'fecha', label: 'Fecha', field: 'fecha', align: 'left', format: formato },
      { name: 'nombre', label: 'Feriado', field: 'nombre', align: 'left', style: 'white-space: normal' },
      { name: 'origen', label: 'Origen', field: 'origen', align: 'left' },
      { name: 'citas_confirmadas', label: 'Citas', field: 'citas_confirmadas', align: 'left' }
    ]

    async function cargar () {
      cargando.value = true
      error.value = ''
      try {
        const resp = await api('/feriados', { query: { anio: anio.value } })
        feriados.value = resp.feriados
        cambios.value = resp.cambios
        departamento.value = resp.departamento
      } catch (e) {
        error.value = mensajeDeError(e)
      } finally {
        cargando.value = false
      }
    }

    function cambiarAnio (delta) {
      anio.value += delta
      cargar()
    }

    async function guardar () {
      if (!(await formulario.value.validate())) return
      guardando.value = true
      try {
        const resp = await api('/feriados', { method: 'POST', body: { ...nuevo, nombre: nuevo.nombre.trim(), norma: nuevo.norma.trim() || null } })
        $q.notify({ type: resp.message.startsWith('Feriado registrado. Atención') ? 'warning' : 'positive', message: resp.message, timeout: 6000 })
        anio.value = Number(nuevo.fecha.slice(0, 4))
        Object.assign(nuevo, { fecha: '', nombre: '', norma: '' })
        formulario.value.resetValidation()
        cargar()
      } catch (e) {
        $q.notify({ type: 'negative', message: mensajeDeError(e) })
      } finally {
        guardando.value = false
      }
    }

    async function cambiarEstado (c, estado) {
      try {
        const resp = await api(`/feriados/${c.id}/estado`, { method: 'PATCH', body: { estado } })
        $q.notify({ type: 'positive', message: resp.message })
      } catch (e) {
        $q.notify({ type: 'negative', message: mensajeDeError(e) })
      }
      cargar()
    }

    onMounted(cargar)

    return { ORIGEN, anio, departamento, feriados, cambios, cargando, guardando, error, formulario, nuevo, columnas, formato, cambiarAnio, guardar, cambiarEstado }
  }
})
</script>

<style scoped>
.md-fer__sub { color: var(--md-sys-color-on-surface-variant); }
.md-fer__error { background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); }
.md-fer__aviso { background: var(--md-sys-color-tertiary-container); color: var(--md-sys-color-on-tertiary-container); }
</style>
