<template>
  <auth-card subtitulo="Recuperar contraseña">
    <!-- HU-024: solicitud del enlace. La respuesta es la misma exista o no el correo. -->
    <q-card-section>
      <q-form ref="formulario" class="q-gutter-md" novalidate @submit.prevent="enviar">
        <p class="md-body-medium q-mb-none">
          Ingrese el correo registrado en su cuenta. Le enviaremos un enlace para crear una nueva contraseña.
        </p>

        <q-banner v-if="error" rounded dense class="md-auth__error" role="alert">{{ error }}</q-banner>
        <q-banner v-if="mensaje" rounded dense class="md-auth__ok" role="status">{{ mensaje }}</q-banner>

        <q-input
          v-model.trim="email"
          type="email"
          outlined
          dense
          label="Correo electrónico"
          autocomplete="email"
          autofocus
          :rules="[
            v => !!v || 'El correo electrónico es obligatorio.',
            v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) || 'Ingrese un correo electrónico válido.'
          ]"
          lazy-rules
        />

        <q-btn
          label="Enviar enlace"
          type="submit"
          unelevated
          no-caps
          class="md-filled-button full-width"
          :loading="cargando"
        />

        <div class="text-center">
          <router-link :to="{ name: 'login' }" class="md-body-medium">Volver a iniciar sesión</router-link>
        </div>
      </q-form>
    </q-card-section>
  </auth-card>
</template>

<script>
import { defineComponent, ref } from 'vue'
import AuthCard from '@/components/auth/AuthCard.vue'
import { api, mensajeDeError } from '@/services/api.js'

export default defineComponent({
  name: 'RecuperarContrasenaPage',
  components: { AuthCard },

  setup () {
    const formulario = ref(null)
    const email = ref('')
    const cargando = ref(false)
    const mensaje = ref('')
    const error = ref('')

    async function enviar () {
      error.value = ''
      mensaje.value = ''
      if (!(await formulario.value.validate())) return

      cargando.value = true
      try {
        const data = await api('/password/solicitar', { method: 'POST', body: { email: email.value } })
        mensaje.value = data.message
      } catch (e) {
        error.value = e.status === 429
          ? 'Hizo demasiadas solicitudes. Espere un minuto e intente de nuevo.'
          : mensajeDeError(e)
      } finally {
        cargando.value = false
      }
    }

    return { formulario, email, cargando, mensaje, error, enviar }
  }
})
</script>

<style scoped>
a { color: var(--md-sys-color-primary); }
</style>
