<template>
  <q-dialog :model-value="modelValue" persistent @update:model-value="$emit('update:modelValue', $event)">
    <q-card class="md-cuenta-form">
      <q-card-section>
        <h2 class="md-title-large q-my-none">Crear cuenta del paciente</h2>
        <p v-if="paciente" class="md-body-medium md-cuenta-form__nota q-mb-none q-mt-xs">
          {{ paciente.nombres }} {{ paciente.apellidos }} · Documento {{ paciente.documento_identidad }}.
          Verifique su identidad antes de crear la cuenta.
        </p>
      </q-card-section>

      <q-form ref="formulario" novalidate @submit.prevent="guardar">
        <q-card-section class="q-pt-none">
          <q-banner v-if="errorGeneral" rounded dense class="md-cuenta-form__error q-mb-md" role="alert">{{ errorGeneral }}</q-banner>
          <div class="row q-col-gutter-md">
            <q-input
              v-model="datos.correo" class="col-12" type="email" outlined dense label="Correo electrónico *" maxlength="150"
              :rules="[requerido('correo'), correoValido]" lazy-rules :error="!!errores.correo" :error-message="errores.correo"
            />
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
          </div>
        </q-card-section>
        <q-card-actions align="right" class="q-pa-md">
          <q-btn flat no-caps label="Cancelar" :disable="guardando" @click="$emit('update:modelValue', false)" />
          <q-btn unelevated no-caps type="submit" class="md-filled-button" label="Crear cuenta" :loading="guardando" />
        </q-card-actions>
      </q-form>
    </q-card>
  </q-dialog>
</template>

<script>
import { defineComponent, reactive, ref, watch } from 'vue'
import { api, ApiError, mensajeDeError } from '@/services/api.js'
import { correoValido, reglasPassword, requerido, usernameValido } from '@/utils/validaciones.js'

export default defineComponent({
  name: 'CuentaPacienteDialog',

  props: {
    modelValue: { type: Boolean, default: false },
    paciente: { type: Object, default: null }
  },

  emits: [ 'update:modelValue', 'guardado' ],

  setup (props, { emit }) {
    const formulario = ref(null)
    const datos = reactive({ correo: '', username: '', password: '' })
    const errores = reactive({})
    const errorGeneral = ref('')
    const guardando = ref(false)
    const verPassword = ref(false)

    watch(() => props.modelValue, abierto => {
      if (!abierto) return
      Object.keys(errores).forEach(k => delete errores[k])
      errorGeneral.value = ''
      Object.assign(datos, { correo: props.paciente?.correo ?? '', username: '', password: '' })
      formulario.value?.resetValidation()
    })

    async function guardar () {
      Object.keys(errores).forEach(k => delete errores[k])
      errorGeneral.value = ''
      if (!(await formulario.value.validate())) return

      guardando.value = true
      try {
        const resp = await api(`/pacientes/${props.paciente.id}/cuenta`, { method: 'POST', body: { ...datos } })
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

    return { formulario, datos, errores, errorGeneral, guardando, verPassword, guardar, requerido, correoValido, usernameValido, reglasPassword }
  }
})
</script>

<style scoped>
.md-cuenta-form {
  inline-size: min(100%, 560px);
  max-inline-size: 560px;
  background: var(--md-sys-color-surface-container-high);
  color: var(--md-sys-color-on-surface);
  border-radius: var(--md-sys-shape-corner-extra-large);
}

.md-cuenta-form__nota { color: var(--md-sys-color-on-surface-variant); }

.md-cuenta-form__error {
  background: var(--md-sys-color-error-container);
  color: var(--md-sys-color-on-error-container);
}
</style>
