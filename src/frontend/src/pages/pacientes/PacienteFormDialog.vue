<template>
  <q-dialog :model-value="modelValue" persistent @update:model-value="$emit('update:modelValue', $event)">
    <q-card class="md-pac-form">
      <q-card-section>
        <h2 class="md-title-large q-my-none">{{ esEdicion ? 'Editar paciente' : 'Registrar paciente' }}</h2>
        <p v-if="esEdicion && paciente.tiene_cuenta" class="md-body-medium md-pac-form__nota q-mb-none q-mt-xs">
          Tiene cuenta ({{ paciente.username }}): los cambios también se aplican a su cuenta.
        </p>
      </q-card-section>

      <q-form ref="formulario" novalidate @submit.prevent="guardar">
        <q-card-section class="q-pt-none">
          <q-banner v-if="errorGeneral" rounded dense class="md-pac-form__error q-mb-md" role="alert">{{ errorGeneral }}</q-banner>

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
              v-model="datos.documento_identidad" class="col-12 col-sm-6" outlined dense label="Documento de identidad *"
              maxlength="20" :rules="[requerido('documento de identidad'), documentoValido]" lazy-rules
              :error="!!errores.documento_identidad" :error-message="errores.documento_identidad"
            />
            <q-input
              v-model="datos.telefono" class="col-12 col-sm-6" outlined dense label="Teléfono" maxlength="20"
              :rules="[telefonoValido]" lazy-rules :error="!!errores.telefono" :error-message="errores.telefono"
            />
            <q-input
              v-model="datos.correo" class="col-12" type="email" outlined dense maxlength="150"
              :label="correoObligatorio ? 'Correo electrónico *' : 'Correo electrónico'"
              :rules="correoObligatorio ? [requerido('correo'), correoValido] : [correoValido]" lazy-rules
              :error="!!errores.correo" :error-message="errores.correo"
            />

            <template v-if="!esEdicion">
              <q-toggle v-model="datos.crear_cuenta" class="col-12" label="Crear también su cuenta para que reserve citas en línea" />
              <template v-if="datos.crear_cuenta">
                <q-input
                  v-model="datos.username" class="col-12 col-sm-6" outlined dense label="Nombre de usuario *" maxlength="50"
                  autocomplete="off" :rules="[requerido('nombre de usuario'), usernameValido]" lazy-rules
                  :error="!!errores.username" :error-message="errores.username"
                />
                <q-input
                  v-model="datos.password" class="col-12 col-sm-6" outlined dense label="Contraseña inicial *"
                  :type="verPassword ? 'text' : 'password'" autocomplete="new-password"
                  hint="Mínimo 12 caracteres, con letras y números." :rules="reglasPassword(true)" lazy-rules
                  :error="!!errores.password" :error-message="errores.password"
                >
                  <template #append>
                    <q-btn
                      flat round dense :icon="verPassword ? 'visibility_off' : 'visibility'"
                      :aria-label="verPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                      @click="verPassword = !verPassword"
                    />
                  </template>
                </q-input>
              </template>
            </template>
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
import {
  correoValido, documentoValido, reglasPassword, requerido, telefonoValido, usernameValido
} from '@/utils/validaciones.js'

const VACIO = {
  nombres: '', apellidos: '', documento_identidad: '', telefono: '', correo: '',
  crear_cuenta: false, username: '', password: ''
}

export default defineComponent({
  name: 'PacienteFormDialog',

  props: {
    modelValue: { type: Boolean, default: false },
    /** Paciente a editar; null para registrar uno nuevo. */
    paciente: { type: Object, default: null },
    /** Documento sugerido al registrar desde una búsqueda sin resultados. */
    documentoInicial: { type: String, default: '' }
  },

  emits: [ 'update:modelValue', 'guardado' ],

  setup (props, { emit }) {
    const formulario = ref(null)
    const datos = reactive({ ...VACIO })
    const errores = reactive({})
    const errorGeneral = ref('')
    const guardando = ref(false)
    const verPassword = ref(false)

    const esEdicion = computed(() => props.paciente !== null)
    const correoObligatorio = computed(() => (esEdicion.value ? props.paciente.tiene_cuenta : datos.crear_cuenta))

    watch(() => props.modelValue, abierto => {
      if (!abierto) return
      Object.keys(errores).forEach(k => delete errores[k])
      errorGeneral.value = ''
      verPassword.value = false
      Object.assign(datos, VACIO, props.paciente
        ? {
            nombres: props.paciente.nombres,
            apellidos: props.paciente.apellidos,
            documento_identidad: props.paciente.documento_identidad,
            telefono: props.paciente.telefono ?? '',
            correo: props.paciente.correo ?? ''
          }
        : { documento_identidad: props.documentoInicial })
      formulario.value?.resetValidation()
    })

    async function guardar () {
      Object.keys(errores).forEach(k => delete errores[k])
      errorGeneral.value = ''
      if (!(await formulario.value.validate())) return

      const body = {
        nombres: datos.nombres,
        apellidos: datos.apellidos,
        documento_identidad: datos.documento_identidad,
        telefono: datos.telefono,
        correo: datos.correo
      }
      if (!esEdicion.value && datos.crear_cuenta) {
        Object.assign(body, { crear_cuenta: true, username: datos.username, password: datos.password })
      }

      guardando.value = true
      try {
        const resp = esEdicion.value
          ? await api(`/pacientes/${props.paciente.id}`, { method: 'PUT', body })
          : await api('/pacientes', { method: 'POST', body })
        emit('guardado', resp)
        emit('update:modelValue', false)
      } catch (e) {
        if (e instanceof ApiError && e.status === 422) {
          for (const [campo, mensajes] of Object.entries(e.errors)) errores[campo] = mensajes[0]
        } else {
          errorGeneral.value = mensajeDeError(e)
        }
      } finally {
        guardando.value = false
      }
    }

    return {
      formulario, datos, errores, errorGeneral, guardando, verPassword, esEdicion, correoObligatorio, guardar,
      requerido, correoValido, documentoValido, telefonoValido, usernameValido, reglasPassword
    }
  }
})
</script>

<style scoped>
.md-pac-form {
  inline-size: min(100%, 640px);
  max-inline-size: 640px;
  background: var(--md-sys-color-surface-container-high);
  color: var(--md-sys-color-on-surface);
  border-radius: var(--md-sys-shape-corner-extra-large);
}

.md-pac-form__nota { color: var(--md-sys-color-on-surface-variant); }

.md-pac-form__error {
  background: var(--md-sys-color-error-container);
  color: var(--md-sys-color-on-error-container);
}
</style>
