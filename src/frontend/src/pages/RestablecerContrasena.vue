<template>
  <auth-card subtitulo="Nueva contraseña">
    <!-- HU-024: se llega aquí desde el enlace del correo (token y correo en la dirección). -->
    <q-card-section>
      <q-banner v-if="!enlaceCompleto" rounded dense class="md-auth__error" role="alert">
        El enlace está incompleto. Solicite uno nuevo.
      </q-banner>

      <q-banner v-else-if="listo" rounded dense class="md-auth__ok" role="status">
        {{ mensaje }}
      </q-banner>

      <q-form v-else ref="formulario" class="q-gutter-md" novalidate @submit.prevent="guardar">
        <p class="md-body-medium q-mb-none">
          Cuenta: <strong>{{ email }}</strong>
        </p>

        <q-banner v-if="error" rounded dense class="md-auth__error" role="alert">{{ error }}</q-banner>

        <q-input
          v-model="password"
          :type="verPassword ? 'text' : 'password'"
          outlined
          dense
          label="Nueva contraseña"
          autocomplete="new-password"
          hint="Mínimo 12 caracteres, con letras y números."
          :rules="reglasPassword"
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

        <q-input
          v-model="confirmacion"
          :type="verPassword ? 'text' : 'password'"
          outlined
          dense
          label="Confirmar nueva contraseña"
          autocomplete="new-password"
          :rules="[v => v === password || 'La confirmación no coincide con la nueva contraseña.']"
          lazy-rules
        />

        <q-btn
          label="Guardar contraseña"
          type="submit"
          unelevated
          no-caps
          class="md-filled-button full-width"
          :loading="cargando"
        />
      </q-form>

      <div class="text-center q-mt-md">
        <router-link v-if="!enlaceCompleto || enlaceInvalido" :to="{ name: 'recuperar-contrasena' }" class="md-body-medium">
          Solicitar un enlace nuevo
        </router-link>
        <router-link v-else :to="{ name: 'login' }" class="md-body-medium">Ir a iniciar sesión</router-link>
      </div>
    </q-card-section>
  </auth-card>
</template>

<script>
import { computed, defineComponent, ref } from 'vue'
import { useRoute } from 'vue-router'
import AuthCard from '@/components/auth/AuthCard.vue'
import { api, ApiError, mensajeDeError } from '@/services/api.js'
import { reglasPassword } from '@/utils/validaciones.js'

export default defineComponent({
  name: 'RestablecerContrasenaPage',
  components: { AuthCard },

  setup () {
    const route = useRoute()
    const token = typeof route.query.token === 'string' ? route.query.token : ''
    const email = typeof route.query.email === 'string' ? route.query.email : ''

    const formulario = ref(null)
    const password = ref('')
    const confirmacion = ref('')
    const verPassword = ref(false)
    const cargando = ref(false)
    const listo = ref(false)
    const enlaceInvalido = ref(false)
    const mensaje = ref('')
    const error = ref('')

    async function guardar () {
      error.value = ''
      if (!(await formulario.value.validate())) return

      cargando.value = true
      try {
        const data = await api('/password/restablecer', {
          method: 'POST',
          body: { token, email, password: password.value, password_confirmation: confirmacion.value }
        })
        mensaje.value = data.message
        listo.value = true
      } catch (e) {
        enlaceInvalido.value = e instanceof ApiError && Boolean(e.errors.token)
        error.value = mensajeDeError(e)
      } finally {
        cargando.value = false
      }
    }

    return {
      email,
      enlaceCompleto: computed(() => token !== '' && email !== ''),
      formulario, password, confirmacion, verPassword, cargando, listo, enlaceInvalido,
      mensaje, error, guardar,
      reglasPassword: reglasPassword(true)
    }
  }
})
</script>

<style scoped>
a { color: var(--md-sys-color-primary); }
</style>
