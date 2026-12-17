<template>
  <q-dialog :model-value="modelValue" persistent @update:model-value="$emit('update:modelValue', $event)">
    <q-card class="md-usuario-form">
      <q-card-section>
        <h2 class="md-title-large q-my-none">{{ esEdicion ? 'Editar usuario' : 'Nuevo usuario' }}</h2>
      </q-card-section>

      <q-form ref="formulario" novalidate @submit.prevent="guardar">
        <q-card-section class="q-pt-none">
          <q-banner v-if="errorGeneral" rounded dense class="md-usuario-form__error q-mb-md" role="alert">
            {{ errorGeneral }}
          </q-banner>

          <div class="row q-col-gutter-md">
            <q-input
              v-model="datos.nombres" class="col-12 col-sm-6" outlined dense label="Nombres *" maxlength="100"
              :rules="[requerido('nombres')]" lazy-rules :error="!!errores.nombres" :error-message="errores.nombres"
            />
            <q-input
              v-model="datos.apellidos" class="col-12 col-sm-6" outlined dense label="Apellidos *" maxlength="100"
              :rules="[requerido('apellidos')]" lazy-rules :error="!!errores.apellidos" :error-message="errores.apellidos"
            />
            <q-input
              v-model="datos.email" class="col-12 col-sm-6" type="email" outlined dense label="Correo *" maxlength="150"
              :rules="[requerido('correo'), correoValido]" lazy-rules :error="!!errores.email" :error-message="errores.email"
            />
            <q-input
              v-model="datos.telefono" class="col-12 col-sm-6" outlined dense label="Teléfono" maxlength="20"
              :rules="[telefonoValido]" lazy-rules :error="!!errores.telefono" :error-message="errores.telefono"
            />
            <q-input
              v-model="datos.username" class="col-12 col-sm-6" outlined dense label="Nombre de usuario *" maxlength="50"
              autocomplete="off"
              :rules="[requerido('nombre de usuario'), usernameValido]" lazy-rules
              :error="!!errores.username" :error-message="errores.username"
            />
            <q-select
              v-model="datos.rol_id" class="col-12 col-sm-6" outlined dense label="Rol *"
              :options="roles" option-value="id" option-label="nombre" emit-value map-options
              :disable="esUnoMismo"
              :hint="esUnoMismo ? 'No puede cambiar su propio rol.' : ''"
              :rules="[requerido('rol')]" lazy-rules :error="!!errores.rol_id" :error-message="errores.rol_id"
            />
            <q-input
              v-model="datos.password" class="col-12" outlined dense
              :type="verPassword ? 'text' : 'password'"
              :label="esEdicion ? 'Nueva contraseña (opcional)' : 'Contraseña *'"
              autocomplete="new-password"
              :hint="esEdicion ? 'Déjela vacía para no cambiarla. Mínimo 12 caracteres, con letras y números.' : 'Mínimo 12 caracteres, con letras y números.'"
              :rules="reglasPassword(!esEdicion)" lazy-rules
              :error="!!errores.password" :error-message="errores.password"
            >
              <template #append>
                <q-btn
                  flat round dense
                  :icon="verPassword ? 'visibility_off' : 'visibility'"
                  :aria-label="verPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                  @click="verPassword = !verPassword"
                />
              </template>
            </q-input>
          </div>
        </q-card-section>

        <q-card-actions align="right" class="q-pa-md">
          <q-btn flat no-caps label="Cancelar" :disable="guardando" @click="$emit('update:modelValue', false)" />
          <q-btn unelevated no-caps type="submit" class="md-filled-button" label="Guardar" :loading="guardando" />
        </q-card-actions>
      </q-form>
    </q-card>
  </q-dialog>
</template>

<script>
import { computed, defineComponent, reactive, ref, watch } from 'vue'
import { api, ApiError, mensajeDeError } from '@/services/api.js'
import { useAuthStore } from '@/stores/auth.js'
import {
  correoValido, reglasPassword, requerido, telefonoValido, usernameValido
} from '@/utils/validaciones.js'

const VACIO = { nombres: '', apellidos: '', email: '', telefono: '', username: '', rol_id: null, password: '' }

export default defineComponent({
  name: 'UsuarioFormDialog',

  props: {
    modelValue: { type: Boolean, default: false },
    /** Usuario a editar; null para crear uno nuevo. */
    usuario: { type: Object, default: null },
    roles: { type: Array, default: () => [] }
  },

  emits: [ 'update:modelValue', 'guardado' ],

  setup (props, { emit }) {
    const auth = useAuthStore()
    const formulario = ref(null)
    const datos = reactive({ ...VACIO })
    const errores = reactive({})
    const errorGeneral = ref('')
    const guardando = ref(false)
    const verPassword = ref(false)

    const esEdicion = computed(() => props.usuario !== null)
    const esUnoMismo = computed(() => esEdicion.value && props.usuario.id === auth.user?.id)

    function limpiarErrores () {
      Object.keys(errores).forEach(k => delete errores[k])
      errorGeneral.value = ''
    }

    watch(() => props.modelValue, abierto => {
      if (!abierto) return
      limpiarErrores()
      verPassword.value = false
      Object.assign(datos, VACIO, props.usuario
        ? {
            nombres: props.usuario.nombres,
            apellidos: props.usuario.apellidos,
            email: props.usuario.email,
            telefono: props.usuario.telefono ?? '',
            username: props.usuario.username,
            rol_id: props.usuario.rol_id
          }
        : {})
      formulario.value?.resetValidation()
    })

    async function guardar () {
      limpiarErrores()
      if (!(await formulario.value.validate())) return

      guardando.value = true
      try {
        const body = { ...datos }
        if (esEdicion.value && !body.password) delete body.password
        const resp = esEdicion.value
          ? await api(`/usuarios/${props.usuario.id}`, { method: 'PUT', body })
          : await api('/usuarios', { method: 'POST', body })
        emit('guardado', resp)
        emit('update:modelValue', false)
      } catch (e) {
        if (e instanceof ApiError && e.status === 422) {
          for (const [campo, mensajes] of Object.entries(e.errors)) errores[campo] = mensajes[0]
          const campos = Object.keys(VACIO)
          if (!Object.keys(e.errors).some(c => campos.includes(c))) errorGeneral.value = e.primerError()
        } else {
          errorGeneral.value = mensajeDeError(e)
        }
      } finally {
        guardando.value = false
      }
    }

    return {
      formulario, datos, errores, errorGeneral, guardando, verPassword, esEdicion, esUnoMismo, guardar,
      requerido, correoValido, telefonoValido, usernameValido, reglasPassword
    }
  }
})
</script>

<style scoped>
.md-usuario-form {
  inline-size: min(100%, 640px);
  max-inline-size: 640px;
  background: var(--md-sys-color-surface-container-high);
  color: var(--md-sys-color-on-surface);
  border-radius: var(--md-sys-shape-corner-extra-large);
}

.md-usuario-form__error {
  background: var(--md-sys-color-error-container);
  color: var(--md-sys-color-on-error-container);
}
</style>
