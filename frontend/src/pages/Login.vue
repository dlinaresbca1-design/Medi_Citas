<template>
  <auth-card subtitulo="Iniciar sesión">
    <!--
      HU-001: dos accesos. El personal entra sin captcha; el paciente responde
      una pregunta aritmética accesible (NFR-005, NFR-014).
    -->
    <q-tabs
      v-model="tipo"
      dense
      no-caps
      align="justify"
      class="q-mx-md"
      active-color="primary"
      indicator-color="primary"
      @update:model-value="cambiarTipo"
    >
      <q-tab name="interno" icon="badge" label="Personal" />
      <q-tab name="paciente" icon="person" label="Paciente" />
    </q-tabs>

    <q-card-section>
      <q-form ref="formulario" class="q-gutter-md" novalidate @submit.prevent="ingresar">
        <q-banner v-if="avisoRegistro" rounded dense class="md-auth__ok" role="status">
          Su cuenta fue creada. Ingrese con su usuario y contraseña.
        </q-banner>

        <q-banner v-if="error" rounded dense class="md-auth__error" role="alert">
          {{ error }}
        </q-banner>

        <q-input
          v-model.trim="username"
          outlined
          dense
          label="Nombre de usuario"
          autocomplete="username"
          autofocus
          :rules="[v => !!v || 'El nombre de usuario es obligatorio.']"
          lazy-rules
        />

        <q-input
          v-model="password"
          :type="verPassword ? 'text' : 'password'"
          outlined
          dense
          label="Contraseña"
          autocomplete="current-password"
          :rules="[v => !!v || 'La contraseña es obligatoria.']"
          lazy-rules
        >
          <template #append>
            <q-btn
              flat
              round
              dense
              :icon="verPassword ? 'visibility_off' : 'visibility'"
              :aria-label="verPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'"
              @click="verPassword = !verPassword"
            />
          </template>
        </q-input>

        <template v-if="tipo === 'paciente'">
          <div class="row items-center no-wrap q-gutter-sm">
            <div id="pregunta-captcha" class="col md-body-large" aria-live="polite">
              <q-skeleton v-if="cargandoCaptcha" type="text" width="70%" />
              <span v-else>Verificación: {{ pregunta }}</span>
            </div>
            <q-btn
              flat
              round
              dense
              icon="refresh"
              aria-label="Cambiar la pregunta de verificación"
              :disable="cargandoCaptcha"
              @click="cargarCaptcha"
            />
          </div>
          <q-input
            v-model.trim="captcha"
            outlined
            dense
            inputmode="numeric"
            label="Respuesta (en números)"
            aria-describedby="pregunta-captcha"
            :rules="[v => !!v || 'Responda la pregunta de verificación.']"
            lazy-rules
          />
        </template>

        <q-btn
          label="Ingresar"
          type="submit"
          unelevated
          no-caps
          class="md-filled-button full-width"
          :loading="cargando"
        />

        <div class="text-center column q-gutter-xs">
          <router-link :to="{ name: 'recuperar-contrasena' }" class="md-body-medium">
            ¿Olvidó su contraseña?
          </router-link>
          <router-link v-if="tipo === 'paciente'" :to="{ name: 'registro' }" class="md-body-medium">
            ¿Es paciente nuevo? Cree su cuenta
          </router-link>
        </div>
      </q-form>
    </q-card-section>
  </auth-card>
</template>

<script>
import { defineComponent, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AuthCard from '@/components/auth/AuthCard.vue'
import { useAuthStore } from '@/stores/auth.js'
import { api, mensajeDeError } from '@/services/api.js'

export default defineComponent({
  name: 'LoginPage',
  components: { AuthCard },

  setup () {
    const auth = useAuthStore()
    const router = useRouter()
    const route = useRoute()

    const formulario = ref(null)
    const tipo = ref(route.query.tipo === 'paciente' ? 'paciente' : 'interno')
    const username = ref('')
    const password = ref('')
    const verPassword = ref(false)
    const captcha = ref('')
    const pregunta = ref('')
    const cargandoCaptcha = ref(false)
    const cargando = ref(false)
    const error = ref('')
    const avisoRegistro = ref(route.query.registrado === '1')

    async function cargarCaptcha () {
      cargandoCaptcha.value = true
      captcha.value = ''
      try {
        pregunta.value = (await api('/captcha')).pregunta
      } catch (e) {
        error.value = mensajeDeError(e)
      } finally {
        cargandoCaptcha.value = false
      }
    }

    function cambiarTipo (nuevo) {
      error.value = ''
      avisoRegistro.value = false
      formulario.value?.resetValidation()
      if (nuevo === 'paciente') cargarCaptcha()
    }

    if (tipo.value === 'paciente') cargarCaptcha()

    async function ingresar () {
      error.value = ''
      avisoRegistro.value = false
      const valido = await formulario.value.validate()
      if (!valido) return

      cargando.value = true
      try {
        await auth.login(username.value, password.value, tipo.value, captcha.value)
        const destino = typeof route.query.redirect === 'string' && route.query.redirect.startsWith('/')
          ? route.query.redirect
          : '/'
        await router.replace(destino)
      } catch (e) {
        error.value = mensajeDeError(e)
        password.value = ''
        // El captcha sirve para un solo intento: se pide uno nuevo.
        if (tipo.value === 'paciente') await cargarCaptcha()
        formulario.value?.resetValidation()
      } finally {
        cargando.value = false
      }
    }

    return {
      formulario, tipo, username, password, verPassword, captcha, pregunta,
      cargandoCaptcha, cargando, error, avisoRegistro, cargarCaptcha, cambiarTipo, ingresar
    }
  }
})
</script>

<style scoped>
a {
  color: var(--md-sys-color-primary);
}
</style>
