<template>
  <q-page class="flex flex-center q-pa-lg text-center">
    <div>
      <q-icon name="construction" size="64px" class="md-construccion__icon" aria-hidden="true" />
      <h1 class="md-headline-small q-mb-sm">{{ titulo }}</h1>
      <p class="md-body-large md-construccion__texto">
        Este módulo de MediCita todavía está en construcción.
      </p>
      <q-btn class="q-mt-md md-filled-button" unelevated no-caps to="/" label="Volver al inicio" />
    </div>
  </q-page>
</template>

<script>
import { computed, defineComponent } from 'vue'
import { useRoute } from 'vue-router'

export default defineComponent({
  name: 'EnConstruccionPage',
  setup () {
    const route = useRoute()
    return { titulo: computed(() => route.meta.titulo || 'En construcción') }
  }
})
</script>

<style scoped>
.md-construccion__icon { color: var(--md-sys-color-primary); }
.md-construccion__texto { color: var(--md-sys-color-on-surface-variant); }
</style>
