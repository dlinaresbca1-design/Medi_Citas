<template>
  <q-page class="q-pa-lg">
    <!--
      HU-005: el Personal administrativo registra, busca y edita pacientes.
      Solo datos personales y de contacto (BR-006). No hay eliminación (BR-008).
    -->
    <div class="row items-center q-mb-md q-gutter-sm">
      <h1 class="md-headline-small q-my-none col">Registrar y buscar pacientes</h1>
      <q-btn unelevated no-caps icon="person_add" label="Registrar paciente" class="md-filled-button" @click="abrirNuevo('')" />
    </div>

    <q-input
      v-model="buscar" class="q-mb-md" outlined dense clearable debounce="400"
      label="Buscar por nombre, apellido o documento" @update:model-value="recargarDesdeInicio"
    >
      <template #prepend><q-icon name="search" /></template>
    </q-input>

    <q-banner v-if="error" rounded dense class="md-pacientes__error q-mb-md" role="alert">{{ error }}</q-banner>

    <q-table
      flat
      class="md-pacientes__tabla"
      :rows="pacientes"
      :columns="columnas"
      row-key="id"
      :loading="cargando"
      v-model:pagination="paginacion"
      :rows-per-page-options="[10, 25, 50]"
      @request="alPaginar"
    >
      <template #no-data>
        <div class="full-width column items-center q-pa-lg q-gutter-sm" role="status">
          <q-icon name="person_search" size="40px" />
          <div class="md-body-large">
            {{ buscar ? `No hay pacientes que coincidan con «${buscar}».` : 'Aún no hay pacientes registrados.' }}
          </div>
          <q-btn
            unelevated no-caps icon="person_add" class="md-filled-button"
            label="Registrar paciente nuevo" @click="abrirNuevo(buscarPareceDocumento ? buscar : '')"
          />
        </div>
      </template>

      <template #body-cell-cuenta="props">
        <q-td :props="props">
          <q-chip v-if="props.row.tiene_cuenta" dense icon="verified_user" class="md-chip--cuenta" :label="props.row.username" />
          <q-chip v-else dense icon="no_accounts" class="md-chip--sin-cuenta" label="Sin cuenta" />
        </q-td>
      </template>

      <template #body-cell-acciones="props">
        <q-td :props="props" class="text-right">
          <q-btn flat round dense icon="edit" :aria-label="`Editar a ${props.row.nombres} ${props.row.apellidos}`" @click="abrirEdicion(props.row)">
            <q-tooltip>Editar</q-tooltip>
          </q-btn>
          <q-btn
            v-if="!props.row.tiene_cuenta" flat round dense icon="key"
            :aria-label="`Crear cuenta para ${props.row.nombres} ${props.row.apellidos}`" @click="abrirCuenta(props.row)"
          >
            <q-tooltip>Crear cuenta</q-tooltip>
          </q-btn>
        </q-td>
      </template>
    </q-table>

    <paciente-form-dialog v-model="dialogoFicha" :paciente="seleccionado" :documento-inicial="documentoInicial" @guardado="alGuardar" />
    <cuenta-paciente-dialog v-model="dialogoCuenta" :paciente="seleccionado" @guardado="alGuardar" />
  </q-page>
</template>

<script>
import { computed, defineComponent, onMounted, ref } from 'vue'
import { useQuasar } from 'quasar'
import PacienteFormDialog from './PacienteFormDialog.vue'
import CuentaPacienteDialog from './CuentaPacienteDialog.vue'
import { api, mensajeDeError } from '@/services/api.js'

const columnas = [
  { name: 'nombre', label: 'Paciente', align: 'left', field: r => `${r.apellidos}, ${r.nombres}` },
  { name: 'documento', label: 'Documento', align: 'left', field: 'documento_identidad' },
  { name: 'telefono', label: 'Teléfono', align: 'left', field: r => r.telefono || '—' },
  { name: 'correo', label: 'Correo', align: 'left', field: r => r.correo || '—' },
  { name: 'cuenta', label: 'Cuenta', align: 'left', field: 'tiene_cuenta' },
  { name: 'acciones', label: 'Acciones', align: 'right', field: 'id' }
]

export default defineComponent({
  name: 'PacientesPage',
  components: { PacienteFormDialog, CuentaPacienteDialog },

  setup () {
    const $q = useQuasar()
    const pacientes = ref([])
    const buscar = ref('')
    const cargando = ref(false)
    const error = ref('')
    const paginacion = ref({ page: 1, rowsPerPage: 10, rowsNumber: 0 })
    const dialogoFicha = ref(false)
    const dialogoCuenta = ref(false)
    const seleccionado = ref(null)
    const documentoInicial = ref('')

    async function cargar () {
      cargando.value = true
      error.value = ''
      try {
        const resp = await api('/pacientes', {
          query: { buscar: buscar.value, pagina: paginacion.value.page, por_pagina: paginacion.value.rowsPerPage }
        })
        pacientes.value = resp.data
        paginacion.value = { ...paginacion.value, page: resp.pagina, rowsNumber: resp.total }
      } catch (e) {
        error.value = mensajeDeError(e)
      } finally {
        cargando.value = false
      }
    }

    function recargarDesdeInicio () {
      paginacion.value = { ...paginacion.value, page: 1 }
      cargar()
    }

    function alPaginar ({ pagination }) {
      paginacion.value = { ...paginacion.value, page: pagination.page, rowsPerPage: pagination.rowsPerPage }
      cargar()
    }

    function abrirNuevo (documento) {
      seleccionado.value = null
      documentoInicial.value = documento || ''
      dialogoFicha.value = true
    }

    function abrirEdicion (paciente) {
      seleccionado.value = paciente
      dialogoFicha.value = true
    }

    function abrirCuenta (paciente) {
      seleccionado.value = paciente
      dialogoCuenta.value = true
    }

    function alGuardar (resp) {
      $q.notify({ type: 'positive', message: resp.message })
      cargar()
    }

    onMounted(cargar)

    return {
      pacientes, buscar, cargando, error, paginacion, columnas, dialogoFicha, dialogoCuenta, seleccionado, documentoInicial,
      buscarPareceDocumento: computed(() => /^[A-Za-z0-9-]*\d{4,}[A-Za-z0-9-]*$/.test((buscar.value || '').trim())),
      recargarDesdeInicio, alPaginar, abrirNuevo, abrirEdicion, abrirCuenta, alGuardar
    }
  }
})
</script>

<style scoped>
.md-pacientes__tabla {
  background: var(--md-sys-color-surface-container-low);
  border-radius: var(--md-sys-shape-corner-large);
}

.md-pacientes__error {
  background: var(--md-sys-color-error-container);
  color: var(--md-sys-color-on-error-container);
}

.md-chip--cuenta {
  background: var(--md-sys-color-secondary-container);
  color: var(--md-sys-color-on-secondary-container);
}

.md-chip--sin-cuenta {
  background: var(--md-sys-color-surface-container-highest);
  color: var(--md-sys-color-on-surface-variant);
}
</style>
