<template>
  <auth-card subtitulo="Crear cuenta de paciente">
    <!-- HU-004: autorregistro con captcha aritmético accesible (NFR-014). -->
    <q-card-section>
      <q-form ref="formulario" class="q-gutter-sm" novalidate @submit.prevent="registrar">
        <q-banner v-if="error" rounded dense class="md-auth__error q-mb-sm" role="alert">{{ error }}</q-banner>

        <div class="row q-col-gutter-sm">
          <q-input
            v-model="datos.nombres" class="col-12 col-sm-6" outlined dense label="Nombres *" maxlength="100"
            autocomplete="given-name" :rules="[requerido('nombres')]" lazy-rules
            :error="!!errores.nombres" :error-message="errores.nombres"
          />
          <q-input
            v-model="datos.apellidos" class="col-12 col-sm-6" outlined dense label="Apellidos *" maxlength="100"
            autocomplete="family-name" :rules="[requerido('apellidos')]" lazy-rules
            :error="!!errores.apellidos" :error-message="errores.apellidos"
          />
          <q-input
            v-model="datos.documento_identidad" class="col-12 col-sm-6" outlined dense label="Documento de identidad *"
            maxlength="20" hint="Ej.: 1234567 o 1234567-1A"
            :rules="[requerido('documento de identidad'), documentoValido]" lazy-rules
            :error="!!errores.documento_identidad" :error-message="errores.documento_identidad"
          />
          <q-input
            v-model="datos.telefono" class="col-12 col-sm-6" outlined dense label="Teléfono" maxlength="20"
            autocomplete="tel" :rules="[telefonoValido]" lazy-rules
            :error="!!errores.telefono" :error-message="errores.telefono"
          />
          <q-input
            v-model="datos.correo" class="col-12" type="email" outlined dense label="Correo electrónico *" maxlength="150"
            autocomplete="email" hint="Lo usará para recuperar su contraseña."
            :rules="[requerido('correo'), correoValido]" lazy-rules
            :error="!!errores.correo" :error-message="errores.correo"
          />
          <q-input
            v-model="datos.username" class="col-12" outlined dense label="Nombre de usuario *" maxlength="50"
            autocomplete="username" :rules="[requerido('nombre de usuario'), usernameValido]" lazy-rules
            :error="!!errores.username" :error-message="errores.username"
          />
          <q-input
            v-model="datos.password" class="col-12 col-sm-6" :type="verPassword ? 'text' : 'password'"
            outlined dense label="Contraseña *" autocomplete="new-password"
            hint="Mínimo 8 caracteres, con letras y números."
            :rules="reglasPassword(true)" lazy-rules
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
          <q-input
            v-model="confirmacion" class="col-12 col-sm-6" :type="verPassword ? 'text' : 'password'"
            outlined dense label="Confirmar contraseña *" autocomplete="new-password"
            :rules="[v => v === datos.password || 'La confirmación no coincide con la contraseña.']" lazy-rules
          />
        </div>

        <div class="row items-center no-wrap q-gutter-sm q-mt-xs">
          <div id="pregunta-registro" class="col md-body-large" aria-live="polite">
            <q-skeleton v-if="cargandoCaptcha" type="text" width="70%" />
            <span v-else>Verificación: {{ pregunta }}</span>
          </div>
          <q-btn
            flat round dense icon="refresh" aria-label="Cambiar la pregunta de verificación"
            :disable="cargandoCaptcha" @click="cargarCaptcha"
          />
        </div>
        <q-input
          v-model.trim="datos.captcha" outlined dense inputmode="numeric" label="Respuesta (en números) *"
          aria-describedby="pregunta-registro"
          :rules="[v => !!v || 'Responda la pregunta de verificación.']" lazy-rules
          :error="!!errores.captcha" :error-message="errores.captcha"
        />

        <q-btn
          label="Crear cuenta" type="submit" unelevated no-caps
          class="md-filled-button full-width q-mt-sm" :loading="cargando"
        />

        <div class="text-center q-mt-sm">
          <router-link :to="{ name: 'login', query: { tipo: 'paciente' } }" class="md-body-medium">
            Ya tengo cuenta: iniciar sesión
          </router-link>
        </div>
      </q-form>
    </q-card-section>
  </auth-card>
</template>

<script>
import { defineComponent, onMounted, reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import AuthCard from '@/components/auth/AuthCard.vue'
import { api, ApiError, mensajeDeError } from '@/services/api.js'
import {
  correoValido, documentoValido, reglasPassword, requerido, telefonoValido, usernameValido
} from '@/utils/validaciones.js'

export default defineComponent({
  name: 'RegistroPacientePage',
  components: { AuthCard },

  setup () {
    const router = useRouter()
    const formulario = ref(null)
    const datos = reactive({
      nombres: '', apellidos: '', documento_identidad: '', telefono: '', correo: '',
      username: '', password: '', captcha: ''
    })
    const confirmacion = ref('')
    const errores = reactive({})
    const error = ref('')
    const pregunta = ref('')
    const cargandoCaptcha = ref(false)
    const cargando = ref(false)
    const verPassword = ref(false)

    async function cargarCaptcha () {
      cargandoCaptcha.value = true
      datos.captcha = ''
      try {
        pregunta.value = (await api('/captcha', { query: { contexto: 'registro' } })).pregunta
      } catch (e) {
        error.value = mensajeDeError(e)
      } finally {
        cargandoCaptcha.value = false
      }
    }

    async function registrar () {
      error.value = ''
      Object.keys(errores).forEach(k => delete errores[k])
      if (!(await formulario.value.validate())) return

      cargando.value = true
      try {
        await api('/registro', { method: 'POST', body: { ...datos } })
        await router.replace({ name: 'login', query: { tipo: 'paciente', registrado: '1' } })
      } catch (e) {
        if (e instanceof ApiError && (e.status === 422 || e.status === 429)) {
          for (const [campo, mensajes] of Object.entries(e.errors)) errores[campo] = mensajes[0]
          if (e.status === 429) error.value = e.primerError()
        } else {
          error.value = mensajeDeError(e)
        }
        // La pregunta sirve para un solo intento.
        await cargarCaptcha()
      } finally {
        cargando.value = false
      }
    }

    onMounted(cargarCaptcha)

    return {
      formulario, datos, confirmacion, errores, error, pregunta, cargandoCaptcha, cargando, verPassword,
      cargarCaptcha, registrar,
      requerido, correoValido, documentoValido, telefonoValido, usernameValido, reglasPassword
    }
  }
})
</script>

<style scoped>
a { color: var(--md-sys-color-primary); }
</style>
