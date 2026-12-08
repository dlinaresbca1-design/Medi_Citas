<template>
  <q-chip dense :icon="estilo.icon" :class="estilo.clase" :label="texto" />
</template>

<script>
import { computed, defineComponent } from 'vue'

const ESTILOS = {
  confirmada: { icon: 'event_available', clase: 'md-estado md-estado--confirmada' },
  atendida: { icon: 'task_alt', clase: 'md-estado md-estado--atendida' },
  cancelada: { icon: 'event_busy', clase: 'md-estado md-estado--neutro' },
  no_asistio: { icon: 'person_off', clase: 'md-estado md-estado--error' },
  reprogramada: { icon: 'update', clase: 'md-estado md-estado--neutro' }
}

export default defineComponent({
  name: 'EstadoCita',
  props: { estado: { type: String, required: true }, texto: { type: String, required: true } },
  setup (props) {
    return { estilo: computed(() => ESTILOS[props.estado] || ESTILOS.cancelada) }
  }
})
</script>

<style scoped>
.md-estado--confirmada { background: var(--md-sys-color-primary-container); color: var(--md-sys-color-on-primary-container); }
.md-estado--atendida { background: var(--md-sys-color-secondary-container); color: var(--md-sys-color-on-secondary-container); }
.md-estado--neutro { background: var(--md-sys-color-surface-container-highest); color: var(--md-sys-color-on-surface-variant); }
.md-estado--error { background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); }
</style>
