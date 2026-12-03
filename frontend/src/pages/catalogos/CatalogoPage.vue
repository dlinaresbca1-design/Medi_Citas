<template>
  <q-page class="q-pa-lg">
    <!-- Catálogo simple (centros, especialidades): crear, editar, activar/desactivar. Sin eliminación (BR-008). -->
    <div class="row items-center q-mb-md q-gutter-sm">
      <h1 class="md-headline-small q-my-none col">{{ titulo }}</h1>
      <q-btn unelevated no-caps icon="add" :label="etiquetaNuevo" class="md-filled-button" @click="abrir(null)" />
    </div>

    <div class="row q-col-gutter-md q-mb-md">
      <q-input v-model="buscar" class="col-12 col-md-8" outlined dense clearable label="Buscar por nombre">
        <template #prepend><q-icon name="search" /></template>
      </q-input>
      <q-select
        v-model="filtroEstado" class="col-12 col-md-4" outlined dense clearable label="Estado"
        :options="[{ label: 'Activo', value: true }, { label: 'Inactivo', value: false }]" emit-value map-options
      />
    </div>

    <q-banner v-if="error" rounded dense class="md-cat__error q-mb-md" role="alert">{{ error }}</q-banner>

    <q-table
      flat class="md-cat__tabla" :rows="filas" :columns="columnasTabla" row-key="id" :loading="cargando"
      :pagination="{ rowsPerPage: 10 }" no-data-label="No hay registros."
    >
      <template #body-cell-estado="props">
        <q-td :props="props">
          <q-chip dense :icon="props.row.estado ? 'check_circle' : 'block'"
            :class="props.row.estado ? 'md-chip--activo' : 'md-chip--inactivo'"
            :label="props.row.estado ? 'Activo' : 'Inactivo'" />
        </q-td>
      </template>
      <template #body-cell-acciones="props">
        <q-td :props="props" class="text-right">
          <q-btn flat round dense icon="edit" :aria-label="`Editar ${props.row.nombre}`" @click="abrir(props.row)">
            <q-tooltip>Editar</q-tooltip>
          </q-btn>
          <q-btn flat round dense :icon="props.row.estado ? 'toggle_on' : 'toggle_off'"
            :aria-label="`${props.row.estado ? 'Desactivar' : 'Activar'} ${props.row.nombre}`" @click="alternar(props.row)">
            <q-tooltip>{{ props.row.estado ? 'Desactivar' : 'Activar' }}</q-tooltip>
          </q-btn>
        </q-td>
      </template>
    </q-table>

    <q-dialog v-model="dialogo" persistent>
      <q-card class="md-cat__form">
        <q-card-section>
          <h2 class="md-title-large q-my-none">{{ editando ? `Editar ${nombreSingular}` : etiquetaNuevo }}</h2>
        </q-card-section>
        <q-form ref="formulario" novalidate @submit.prevent="guardar">
          <q-card-section class="q-pt-none q-gutter-md">
            <q-banner v-if="errorForm" rounded dense class="md-cat__error" role="alert">{{ errorForm }}</q-banner>
            <q-input
              v-for="c in campos" :key="c.nombre" v-model="datos[c.nombre]" outlined dense
              :type="c.tipo || 'text'" :autogrow="c.tipo === 'textarea'" :maxlength="c.max"
              :label="c.label + (c.obligatorio ? ' *' : '')"
              :rules="reglasDe(c)" lazy-rules :error="!!errores[c.nombre]" :error-message="errores[c.nombre]"
            />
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
import { useQuasar } from 'quasar'
import { api, ApiError, mensajeDeError } from '@/services/api.js'
import { useCambioEstado } from '@/composables/useCambioEstado.js'
import { requerido } from '@/utils/validaciones.js'

export default defineComponent({
  name: 'CatalogoPage',

  props: {
    titulo: { type: String, required: true },
    /** Ruta de la API, p. ej. "/centros". */
    endpoint: { type: String, required: true },
    nombreSingular: { type: String, required: true },
    etiquetaNuevo: { type: String, required: true },
    /** [{ nombre, label, obligatorio, max, tipo, reglas: [] }] */
    campos: { type: Array, required: true },
    /** Columnas extra de q-table (además de estado y acciones). */
    columnas: { type: Array, required: true },
    efectoDesactivar: { type: String, default: 'Ya no se ofrecerá para nuevas reservas.' }
  },

  setup (props) {
    const $q = useQuasar()
    const { cambiarEstado } = useCambioEstado()
    const registros = ref([])
    const buscar = ref('')
    const filtroEstado = ref(null)
    const cargando = ref(false)
    const error = ref('')
    const dialogo = ref(false)
    const editando = ref(null)
    const formulario = ref(null)
    const datos = reactive({})
    const errores = reactive({})
    const errorForm = ref('')
    const guardando = ref(false)

    const columnasTabla = computed(() => [
      ...props.columnas,
      { name: 'estado', label: 'Estado', align: 'left', field: 'estado' },
      { name: 'acciones', label: 'Acciones', align: 'right', field: 'id' }
    ])

    const filas = computed(() => {
      const texto = (buscar.value || '').toLowerCase().trim()
      return registros.value.filter(r =>
        (!texto || r.nombre.toLowerCase().includes(texto)) &&
        (filtroEstado.value === null || r.estado === filtroEstado.value))
    })

    async function cargar () {
      cargando.value = true
      error.value = ''
      try {
        registros.value = (await api(props.endpoint)).data
      } catch (e) {
        error.value = mensajeDeError(e)
      } finally {
        cargando.value = false
      }
    }

    function reglasDe (c) {
      return [ ...(c.obligatorio ? [ requerido(c.label.toLowerCase()) ] : []), ...(c.reglas || []) ]
    }

    function abrir (registro) {
      editando.value = registro
      Object.keys(errores).forEach(k => delete errores[k])
      errorForm.value = ''
      for (const c of props.campos) datos[c.nombre] = registro?.[c.nombre] ?? ''
      dialogo.value = true
    }

    async function guardar () {
      Object.keys(errores).forEach(k => delete errores[k])
      errorForm.value = ''
      if (!(await formulario.value.validate())) return

      guardando.value = true
      try {
        const resp = editando.value
          ? await api(`${props.endpoint}/${editando.value.id}`, { method: 'PUT', body: { ...datos } })
          : await api(props.endpoint, { method: 'POST', body: { ...datos } })
        $q.notify({ type: 'positive', message: resp.message })
        dialogo.value = false
        cargar()
      } catch (e) {
        if (e instanceof ApiError && e.status === 422) {
          for (const [campo, m] of Object.entries(e.errors)) errores[campo] = m[0]
        } else {
          errorForm.value = mensajeDeError(e)
        }
      } finally {
        guardando.value = false
      }
    }

    function alternar (registro) {
      cambiarEstado({
        url: `${props.endpoint}/${registro.id}/estado`,
        activar: !registro.estado,
        nombre: `«${registro.nombre}»`,
        efecto: props.efectoDesactivar,
        alTerminar: cargar
      })
    }

    onMounted(cargar)

    return {
      buscar, filtroEstado, filas, columnasTabla, cargando, error, dialogo, editando, formulario,
      datos, errores, errorForm, guardando, reglasDe, abrir, guardar, alternar
    }
  }
})
</script>

<style scoped>
.md-cat__tabla {
  background: var(--md-sys-color-surface-container-low);
  border-radius: var(--md-sys-shape-corner-large);
}

.md-cat__form {
  inline-size: min(100%, 560px);
  max-inline-size: 560px;
  background: var(--md-sys-color-surface-container-high);
  color: var(--md-sys-color-on-surface);
  border-radius: var(--md-sys-shape-corner-extra-large);
}

.md-cat__error {
  background: var(--md-sys-color-error-container);
  color: var(--md-sys-color-on-error-container);
}

.md-chip--activo {
  background: var(--md-sys-color-secondary-container);
  color: var(--md-sys-color-on-secondary-container);
}

.md-chip--inactivo {
  background: var(--md-sys-color-surface-container-highest);
  color: var(--md-sys-color-on-surface-variant);
}
</style>
