<template>
  <q-page class="flex flex-center q-pa-lg text-center">
    <!-- HU-002: se deniega el acceso sin mostrar ni modificar datos. -->
    <div role="alert">
      <q-icon name="block" size="64px" class="md-denegado__icon" aria-hidden="true" />
      <h1 class="md-headline-small q-mb-sm">Acceso denegado</h1>
      <p class="md-body-large md-denegado__texto">
        Su rol no tiene permiso para usar esta función.
      </p>
      <q-btn class="q-mt-md md-filled-button" unelevated no-caps to="/" label="Volver al inicio" />
    </div>
  </q-page>
</template>

<script>
import { defineComponent } from 'vue'

export default defineComponent({ name: 'AccesoDenegadoPage' })
</script>

<style scoped>
.md-denegado__icon { color: var(--md-sys-color-error); }
.md-denegado__texto { color: var(--md-sys-color-on-surface-variant); }
</style>
