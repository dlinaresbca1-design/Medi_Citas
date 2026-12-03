<template>
  <q-page class="q-pa-lg">
    <!-- HU-003 Gestionar usuarios (solo Administrador). No hay eliminación: BR-008. -->
    <div class="row items-center q-mb-md q-gutter-sm">
      <h1 class="md-headline-small q-my-none col">Gestión de usuarios</h1>
      <q-btn unelevated no-caps icon="person_add" label="Nuevo usuario" class="md-filled-button" @click="abrirNuevo" />
    </div>

    <div class="row q-col-gutter-md q-mb-md">
      <q-input
        v-model="filtros.buscar" class="col-12 col-md-6" outlined dense clearable debounce="400"
        label="Buscar por nombre, usuario o correo" @update:model-value="recargarDesdeInicio"
      >
        <template #prepend><q-icon name="search" /></template>
      </q-input>
      <q-select
        v-model="filtros.rol_id" class="col-6 col-md-3" outlined dense clearable label="Rol"
        :options="roles" option-value="id" option-label="nombre" emit-value map-options
        @update:model-value="recargarDesdeInicio"
      />
      <q-select
        v-model="filtros.estado" class="col-6 col-md-3" outlined dense clearable label="Estado"
        :options="opcionesEstado" emit-value map-options
        @update:model-value="recargarDesdeInicio"
      />
    </div>

    <q-banner v-if="error" rounded dense class="md-usuarios__error q-mb-md" role="alert">{{ error }}</q-banner>

    <q-table
      flat
      class="md-usuarios__tabla"
      :rows="usuarios"
      :columns="columnas"
      row-key="id"
      :loading="cargando"
      v-model:pagination="paginacion"
      :rows-per-page-options="[10, 25, 50]"
      no-data-label="No hay usuarios que coincidan con la búsqueda."
      @request="alPaginar"
    >
      <template #body-cell-estado="props">
        <q-td :props="props">
          <q-chip
            dense
            :icon="props.row.estado ? 'check_circle' : 'block'"
            :class="props.row.estado ? 'md-chip--activo' : 'md-chip--inactivo'"
            :label="props.row.estado ? 'Activo' : 'Inactivo'"
          />
        </q-td>
      </template>

      <template #body-cell-acciones="props">
        <q-td :props="props" class="text-right">
          <q-btn flat round dense icon="edit" :aria-label="`Editar a ${props.row.username}`" @click="abrirEdicion(props.row)">
            <q-tooltip>Editar</q-tooltip>
          </q-btn>
          <q-btn
            flat round dense
            :icon="props.row.estado ? 'person_off' : 'person'"
            :aria-label="`${props.row.estado ? 'Desactivar' : 'Activar'} a ${props.row.username}`"
            :disable="props.row.id === auth.user?.id"
            @click="confirmarEstado(props.row)"
          >
            <q-tooltip>{{ props.row.id === auth.user?.id ? 'No puede desactivar su propia cuenta' : (props.row.estado ? 'Desactivar' : 'Activar') }}</q-tooltip>
          </q-btn>
        </q-td>
      </template>
    </q-table>

    <usuario-form-dialog
      v-model="dialogo"
      :usuario="seleccionado"
      :roles="roles"
      @guardado="alGuardar"
    />
  </q-page>
</template>

<script>
import { defineComponent, onMounted, reactive, ref } from 'vue'
import { useQuasar } from 'quasar'
import UsuarioFormDialog from './UsuarioFormDialog.vue'
import { api, mensajeDeError } from '@/services/api.js'
import { useAuthStore } from '@/stores/auth.js'

const columnas = [
  { name: 'nombre', label: 'Nombre', align: 'left', field: r => `${r.apellidos}, ${r.nombres}` },
  { name: 'username', label: 'Usuario', align: 'left', field: 'username' },
  { name: 'email', label: 'Correo', align: 'left', field: 'email' },
  { name: 'telefono', label: 'Teléfono', align: 'left', field: r => r.telefono || '—' },
  { name: 'rol', label: 'Rol', align: 'left', field: 'rol' },
  { name: 'estado', label: 'Estado', align: 'left', field: 'estado' },
  { name: 'acciones', label: 'Acciones', align: 'right', field: 'id' }
]

export default defineComponent({
  name: 'UsuariosPage',
  components: { UsuarioFormDialog },

  setup () {
    const $q = useQuasar()
    const auth = useAuthStore()

    const usuarios = ref([])
    const roles = ref([])
    const cargando = ref(false)
    const error = ref('')
    const filtros = reactive({ buscar: '', rol_id: null, estado: null })
    const paginacion = ref({ page: 1, rowsPerPage: 10, rowsNumber: 0 })
    const dialogo = ref(false)
    const seleccionado = ref(null)

    async function cargar () {
      cargando.value = true
      error.value = ''
      try {
        const resp = await api('/usuarios', {
          query: {
            buscar: filtros.buscar,
            rol_id: filtros.rol_id,
            estado: filtros.estado,
            pagina: paginacion.value.page,
            por_pagina: paginacion.value.rowsPerPage
          }
        })
        usuarios.value = resp.data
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

    function abrirNuevo () {
      seleccionado.value = null
      dialogo.value = true
    }

    function abrirEdicion (usuario) {
      seleccionado.value = usuario
      dialogo.value = true
    }

    function alGuardar (resp) {
      $q.notify({ type: 'positive', message: resp.message })
      cargar()
    }

    function confirmarEstado (usuario) {
      const activar = !usuario.estado
      $q.dialog({
        title: activar ? 'Activar usuario' : 'Desactivar usuario',
        message: activar
          ? `¿Activar a ${usuario.nombres} ${usuario.apellidos}? Podrá volver a iniciar sesión.`
          : `¿Desactivar a ${usuario.nombres} ${usuario.apellidos}? No podrá iniciar sesión y se cerrarán sus sesiones abiertas. Sus registros se conservan.`,
        cancel: { label: 'Cancelar', flat: true, noCaps: true },
        ok: { label: activar ? 'Activar' : 'Desactivar', unelevated: true, noCaps: true },
        persistent: true
      }).onOk(async () => {
        try {
          const resp = await api(`/usuarios/${usuario.id}/estado`, { method: 'PATCH', body: { estado: activar } })
          $q.notify({ type: 'positive', message: resp.message })
          cargar()
        } catch (e) {
          $q.notify({ type: 'negative', message: mensajeDeError(e) })
        }
      })
    }

    onMounted(async () => {
      try {
        roles.value = (await api('/roles')).data
      } catch (e) {
        error.value = mensajeDeError(e)
      }
      cargar()
    })

    return {
      auth, usuarios, roles, cargando, error, filtros, paginacion, dialogo, seleccionado, columnas,
      opcionesEstado: [ { label: 'Activo', value: 'activo' }, { label: 'Inactivo', value: 'inactivo' } ],
      recargarDesdeInicio, alPaginar, abrirNuevo, abrirEdicion, alGuardar, confirmarEstado
    }
  }
})
</script>

<style scoped>
.md-usuarios__tabla {
  background: var(--md-sys-color-surface-container-low);
  border-radius: var(--md-sys-shape-corner-large);
}

.md-usuarios__error {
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
