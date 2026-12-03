<template>
  <q-page class="q-pa-lg">
    <!-- HU-008 Gestionar médicos (Administrador). Un único centro por médico (BR-004). -->
    <div class="row items-center q-mb-md q-gutter-sm">
      <h1 class="md-headline-small q-my-none col">Gestión de médicos</h1>
      <q-btn unelevated no-caps icon="add" label="Nuevo médico" class="md-filled-button" @click="abrir(null)" />
    </div>

    <div class="row q-col-gutter-md q-mb-md">
      <q-select v-model="filtros.centro_medico_id" class="col-12 col-md-4" outlined dense clearable label="Centro"
        :options="centros" option-value="id" option-label="nombre" emit-value map-options @update:model-value="cargar" />
      <q-select v-model="filtros.especialidad_id" class="col-12 col-md-4" outlined dense clearable label="Especialidad"
        :options="especialidades" option-value="id" option-label="nombre" emit-value map-options @update:model-value="cargar" />
      <q-select v-model="filtros.estado" class="col-12 col-md-4" outlined dense clearable label="Estado"
        :options="[{ label: 'Activo', value: 'activo' }, { label: 'Inactivo', value: 'inactivo' }]" emit-value map-options
        @update:model-value="cargar" />
    </div>

    <q-banner v-if="error" rounded dense class="md-med__error q-mb-md" role="alert">{{ error }}</q-banner>

    <q-table flat class="md-med__tabla" :rows="medicos" :columns="columnas" row-key="id" :loading="cargando"
      :pagination="{ rowsPerPage: 10 }" no-data-label="No hay médicos registrados.">
      <template #body-cell-estado="props">
        <q-td :props="props">
          <q-chip dense :icon="props.row.estado ? 'check_circle' : 'block'"
            :class="props.row.estado ? 'md-chip--activo' : 'md-chip--inactivo'" :label="props.row.estado ? 'Activo' : 'Inactivo'" />
        </q-td>
      </template>
      <template #body-cell-acciones="props">
        <q-td :props="props" class="text-right">
          <q-btn flat round dense icon="schedule" :aria-label="`Horarios de ${props.row.nombre_completo}`"
            :to="{ path: '/horarios', query: { medico: props.row.id } }">
            <q-tooltip>Horarios</q-tooltip>
          </q-btn>
          <q-btn flat round dense icon="edit" :aria-label="`Editar a ${props.row.nombre_completo}`" @click="abrir(props.row)">
            <q-tooltip>Editar</q-tooltip>
          </q-btn>
          <q-btn flat round dense :icon="props.row.estado ? 'toggle_on' : 'toggle_off'"
            :aria-label="`${props.row.estado ? 'Desactivar' : 'Activar'} a ${props.row.nombre_completo}`" @click="alternar(props.row)">
            <q-tooltip>{{ props.row.estado ? 'Desactivar' : 'Activar' }}</q-tooltip>
          </q-btn>
        </q-td>
      </template>
    </q-table>

    <q-dialog v-model="dialogo" persistent>
      <q-card class="md-med__form">
        <q-card-section>
          <h2 class="md-title-large q-my-none">{{ editando ? `Editar a ${editando.nombre_completo}` : 'Nuevo médico' }}</h2>
        </q-card-section>
        <q-form ref="formulario" novalidate @submit.prevent="guardar">
          <q-card-section class="q-pt-none q-gutter-md">
            <q-banner v-if="errorForm" rounded dense class="md-med__error" role="alert">{{ errorForm }}</q-banner>

            <q-select v-if="!editando" v-model="datos.user_id" outlined dense label="Usuario asociado *"
              :options="usuarios" option-value="id" :option-label="u => `${u.apellidos}, ${u.nombres} (${u.username})`"
              emit-value map-options
              :hint="usuarios.length ? 'Usuarios con rol Médico sin médico asociado.' : 'No hay usuarios con rol Médico libres: créelos en Gestión de usuarios.'"
              :rules="[v => !!v || 'Seleccione el usuario asociado.']" lazy-rules
              :error="!!errores.user_id" :error-message="errores.user_id" />

            <q-select v-model="datos.especialidad_id" outlined dense label="Especialidad *"
              :options="especialidadesActivas" option-value="id" option-label="nombre" emit-value map-options
              :rules="[v => !!v || 'Seleccione la especialidad.']" lazy-rules
              :error="!!errores.especialidad_id" :error-message="errores.especialidad_id" />

            <q-select v-model="datos.centro_medico_id" outlined dense label="Centro médico *"
              :options="centrosActivos" option-value="id" option-label="nombre" emit-value map-options
              :readonly="!!editando"
              :hint="editando ? 'Un médico pertenece a un único centro (BR-004): no se puede cambiar.' : 'No se podrá cambiar después.'"
              :rules="[v => !!v || 'Seleccione el centro médico.']" lazy-rules
              :error="!!errores.centro_medico_id" :error-message="errores.centro_medico_id" />

            <q-input v-model="datos.telefono" outlined dense label="Teléfono" maxlength="20" :rules="[telefonoValido]" lazy-rules
              hint="Se guarda en la cuenta del médico." :error="!!errores.telefono" :error-message="errores.telefono" />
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
import { telefonoValido } from '@/utils/validaciones.js'

const columnas = [
  { name: 'nombre', label: 'Médico', align: 'left', field: r => `${r.apellidos}, ${r.nombres}`, sortable: true },
  { name: 'especialidad', label: 'Especialidad', align: 'left', field: 'especialidad', sortable: true },
  { name: 'centro', label: 'Centro', align: 'left', field: 'centro_medico', sortable: true },
  { name: 'telefono', label: 'Teléfono', align: 'left', field: r => r.telefono || '—' },
  { name: 'estado', label: 'Estado', align: 'left', field: 'estado' },
  { name: 'acciones', label: 'Acciones', align: 'right', field: 'id' }
]

export default defineComponent({
  name: 'MedicosPage',

  setup () {
    const $q = useQuasar()
    const { cambiarEstado } = useCambioEstado()
    const medicos = ref([])
    const centros = ref([])
    const especialidades = ref([])
    const usuarios = ref([])
    const filtros = reactive({ centro_medico_id: null, especialidad_id: null, estado: null })
    const cargando = ref(false)
    const error = ref('')
    const dialogo = ref(false)
    const editando = ref(null)
    const formulario = ref(null)
    const datos = reactive({ user_id: null, especialidad_id: null, centro_medico_id: null, telefono: '' })
    const errores = reactive({})
    const errorForm = ref('')
    const guardando = ref(false)

    // En el formulario solo se ofrecen catálogos activos (y el actual al editar).
    const especialidadesActivas = computed(() => especialidades.value.filter(e => e.estado || e.id === datos.especialidad_id))
    const centrosActivos = computed(() => centros.value.filter(c => c.estado || c.id === datos.centro_medico_id))

    async function cargar () {
      cargando.value = true
      error.value = ''
      try {
        medicos.value = (await api('/medicos', { query: filtros })).data
      } catch (e) {
        error.value = mensajeDeError(e)
      } finally {
        cargando.value = false
      }
    }

    async function abrir (medico) {
      editando.value = medico
      Object.keys(errores).forEach(k => delete errores[k])
      errorForm.value = ''
      Object.assign(datos, medico
        ? { user_id: medico.user_id, especialidad_id: medico.especialidad_id, centro_medico_id: medico.centro_medico_id, telefono: medico.telefono ?? '' }
        : { user_id: null, especialidad_id: null, centro_medico_id: null, telefono: '' })
      if (!medico) {
        try {
          usuarios.value = (await api('/medicos/usuarios-disponibles')).data
        } catch (e) {
          errorForm.value = mensajeDeError(e)
        }
      }
      dialogo.value = true
    }

    async function guardar () {
      Object.keys(errores).forEach(k => delete errores[k])
      errorForm.value = ''
      if (!(await formulario.value.validate())) return

      const body = { especialidad_id: datos.especialidad_id, centro_medico_id: datos.centro_medico_id, telefono: datos.telefono }
      if (!editando.value) body.user_id = datos.user_id

      guardando.value = true
      try {
        const resp = editando.value
          ? await api(`/medicos/${editando.value.id}`, { method: 'PUT', body })
          : await api('/medicos', { method: 'POST', body })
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

    function alternar (medico) {
      cambiarEstado({
        url: `/medicos/${medico.id}/estado`,
        activar: !medico.estado,
        nombre: `a ${medico.nombre_completo}`,
        efecto: 'Ya no se ofrecerá para nuevas reservas.',
        alTerminar: cargar
      })
    }

    onMounted(async () => {
      try {
        const [c, e] = await Promise.all([ api('/centros'), api('/especialidades') ])
        centros.value = c.data
        especialidades.value = e.data
      } catch (e) {
        error.value = mensajeDeError(e)
      }
      cargar()
    })

    return {
      medicos, centros, especialidades, usuarios, filtros, cargando, error, columnas, dialogo, editando, formulario,
      datos, errores, errorForm, guardando, especialidadesActivas, centrosActivos, telefonoValido, cargar, abrir, guardar, alternar
    }
  }
})
</script>

<style scoped>
.md-med__tabla { background: var(--md-sys-color-surface-container-low); border-radius: var(--md-sys-shape-corner-large); }
.md-med__form {
  inline-size: min(100%, 560px); max-inline-size: 560px;
  background: var(--md-sys-color-surface-container-high); color: var(--md-sys-color-on-surface);
  border-radius: var(--md-sys-shape-corner-extra-large);
}
.md-med__error { background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); }
.md-chip--activo { background: var(--md-sys-color-secondary-container); color: var(--md-sys-color-on-secondary-container); }
.md-chip--inactivo { background: var(--md-sys-color-surface-container-highest); color: var(--md-sys-color-on-surface-variant); }
</style>
