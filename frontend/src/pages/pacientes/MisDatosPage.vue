<template>
  <q-page class="q-pa-lg">
    <!-- HU-004: el paciente consulta y edita solo sus propios datos (BR-010). -->
    <h1 class="md-headline-small q-mt-none q-mb-md">Mis datos</h1>

    <q-banner v-if="error" rounded dense class="md-pac__error q-mb-md" role="alert">{{ error }}</q-banner>

    <q-card v-if="cargando" flat class="md-pac__card q-pa-lg">
      <q-skeleton type="text" width="40%" /><q-skeleton type="QInput" class="q-mt-md" /><q-skeleton type="QInput" class="q-mt-md" />
    </q-card>

    <q-card v-else-if="ficha" flat class="md-pac__card">
      <q-form ref="formulario" novalidate @submit.prevent="guardar">
        <q-card-section class="row q-col-gutter-md">
          <q-input class="col-12 col-sm-6" outlined dense readonly label="Documento de identidad" :model-value="ficha.documento_identidad"
            hint="Para corregirlo, acuda al personal administrativo." />
          <q-input class="col-12 col-sm-6" outlined dense readonly label="Nombre de usuario" :model-value="ficha.username" />
          <q-input
            v-model="datos.nombres" class="col-12 col-sm-6" outlined dense label="Nombres *" maxlength="100"
            :rules="[requerido('nombres')]" lazy-rules :error="!!errores.nombres" :error-message="errores.nombres"
          />
          <q-input
            v-model="datos.apellidos" class="col-12 col-sm-6" outlined dense label="Apellidos *" maxlength="100"
            :rules="[requerido('apellidos')]" lazy-rules :error="!!errores.apellidos" :error-message="errores.apellidos"
          />
          <q-input
            v-model="datos.correo" class="col-12 col-sm-6" type="email" outlined dense label="Correo electrónico *" maxlength="150"
            :rules="[requerido('correo'), correoValido]" lazy-rules :error="!!errores.correo" :error-message="errores.correo"
          />
          <q-input
            v-model="datos.telefono" class="col-12 col-sm-6" outlined dense label="Teléfono" maxlength="20"
            :rules="[telefonoValido]" lazy-rules :error="!!errores.telefono" :error-message="errores.telefono"
          />
        </q-card-section>
        <q-card-actions align="right" class="q-pa-md">
          <q-btn flat no-caps label="Deshacer cambios" :disable="guardando" @click="restaurar" />
          <q-btn unelevated no-caps type="submit" class="md-filled-button" label="Guardar" :loading="guardando" />
        </q-card-actions>
      </q-form>
    </q-card>
  </q-page>
</template>

<script>
import { defineComponent, onMounted, reactive, ref } from 'vue'
import { useQuasar } from 'quasar'
import { api, ApiError, mensajeDeError } from '@/services/api.js'
import { useAuthStore } from '@/stores/auth.js'
import { correoValido, requerido, telefonoValido } from '@/utils/validaciones.js'

export default defineComponent({
  name: 'MisDatosPage',

  setup () {
    const $q = useQuasar()
    const auth = useAuthStore()
    const formulario = ref(null)
    const ficha = ref(null)
    const datos = reactive({ nombres: '', apellidos: '', correo: '', telefono: '' })
    const errores = reactive({})
    const error = ref('')
    const cargando = ref(true)
    const guardando = ref(false)

    function restaurar () {
      Object.keys(errores).forEach(k => delete errores[k])
      Object.assign(datos, {
        nombres: ficha.value.nombres,
        apellidos: ficha.value.apellidos,
        correo: ficha.value.correo ?? '',
        telefono: ficha.value.telefono ?? ''
      })
      formulario.value?.resetValidation()
    }

    async function guardar () {
      Object.keys(errores).forEach(k => delete errores[k])
      error.value = ''
      if (!(await formulario.value.validate())) return

      guardando.value = true
      try {
        const resp = await api('/mis-datos', { method: 'PUT', body: { ...datos } })
        ficha.value = resp.data
        restaurar()
        // El nombre del menú de cuenta usa los datos de la sesión.
        if (auth.user) Object.assign(auth.user, { nombres: resp.data.nombres, apellidos: resp.data.apellidos, email: resp.data.correo })
        $q.notify({ type: 'positive', message: resp.message })
      } catch (e) {
        if (e instanceof ApiError && e.status === 422) {
          for (const [campo, mensajes] of Object.entries(e.errors)) errores[campo] = mensajes[0]
        } else {
          error.value = mensajeDeError(e)
        }
      } finally {
        guardando.value = false
      }
    }

    onMounted(async () => {
      try {
        ficha.value = (await api('/mis-datos')).data
        restaurar()
      } catch (e) {
        error.value = e instanceof ApiError && e.status === 404 ? e.message : mensajeDeError(e)
      } finally {
        cargando.value = false
      }
    })

    return { formulario, ficha, datos, errores, error, cargando, guardando, guardar, restaurar, requerido, correoValido, telefonoValido }
  }
})
</script>

<style scoped>
.md-pac__card {
  max-inline-size: 760px;
  background: var(--md-sys-color-surface-container-low);
  border-radius: var(--md-sys-shape-corner-large);
}

.md-pac__error {
  background: var(--md-sys-color-error-container);
  color: var(--md-sys-color-on-error-container);
}
</style>
