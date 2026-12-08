<template>
  <q-layout>
    <q-page-container>
      <!-- Pantallas públicas de MediCita (inicio de sesión y contraseña). -->
      <q-page class="flex md-auth flex-center q-pa-md">
        <q-card flat class="md-auth__card">
          <q-card-section class="text-center q-pt-lg">
            <q-icon name="local_hospital" size="56px" class="md-auth__logo" aria-hidden="true" />
            <h1 class="md-headline-small q-mt-sm q-mb-none">MediCita</h1>
            <p v-if="subtitulo" class="md-body-medium md-auth__subtitle q-mb-none">{{ subtitulo }}</p>
          </q-card-section>

          <slot />
        </q-card>
      </q-page>
    </q-page-container>
  </q-layout>
</template>

<script>
import { defineComponent } from 'vue'

export default defineComponent({
  name: 'AuthCard',
  props: {
    subtitulo: { type: String, default: '' }
  }
})
</script>

<style scoped>
.md-auth {
  background: var(--md-sys-color-surface);
  color: var(--md-sys-color-on-surface);
}

.md-auth__card {
  inline-size: min(100%, 420px);
  background: var(--md-sys-color-surface-container-high);
  color: var(--md-sys-color-on-surface);
  border-radius: var(--md-sys-shape-corner-extra-large);
}

.md-auth__logo {
  color: var(--md-sys-color-primary);
}

.md-auth__subtitle {
  color: var(--md-sys-color-on-surface-variant);
}

/* Banners de error y de éxito, usados por las páginas que envuelve. */
:slotted(.md-auth__error) {
  background: var(--md-sys-color-error-container);
  color: var(--md-sys-color-on-error-container);
}

:slotted(.md-auth__ok) {
  background: var(--md-sys-color-secondary-container);
  color: var(--md-sys-color-on-secondary-container);
}
</style>
