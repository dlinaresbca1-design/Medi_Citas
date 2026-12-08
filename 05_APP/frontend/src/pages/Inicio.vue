<template>
  <q-page class="q-pa-lg">
    <!-- Panel de inicio: accesos directos a las funciones del rol (HU-001 CA-08). -->
    <h1 class="md-headline-medium q-mt-none q-mb-xs">Hola, {{ auth.user?.nombres }}</h1>
    <p class="md-body-large md-inicio__rol">Rol: {{ auth.rol }}</p>

    <div class="row q-col-gutter-md q-mt-md">
      <div v-for="f in auth.funciones" :key="f.id" class="col-12 col-sm-6 col-md-4 col-lg-3">
        <q-card flat class="md-inicio__card full-height">
          <q-item clickable :to="f.path" class="full-height q-pa-md">
            <q-item-section avatar>
              <q-icon :name="f.icon" size="32px" class="md-inicio__icon" />
            </q-item-section>
            <q-item-section>
              <q-item-label class="md-title-medium">{{ f.label }}</q-item-label>
              <q-item-label v-if="!f.pagina" caption>Próximamente</q-item-label>
            </q-item-section>
          </q-item>
        </q-card>
      </div>
    </div>
  </q-page>
</template>

<script>
import { defineComponent } from 'vue'
import { useAuthStore } from '@/stores/auth.js'

export default defineComponent({
  name: 'InicioPage',
  setup () {
    return { auth: useAuthStore() }
  }
})
</script>

<style scoped>
.md-inicio__rol {
  color: var(--md-sys-color-on-surface-variant);
}

.md-inicio__card {
  background: var(--md-sys-color-surface-container);
  border-radius: var(--md-sys-shape-corner-large);
  overflow: hidden;
}

.md-inicio__icon {
  color: var(--md-sys-color-primary);
}
</style>
