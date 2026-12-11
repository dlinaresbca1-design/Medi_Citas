<template>
  <!-- Confirmación en pantalla de una cita (HU-011 CA-12, HU-012). -->
  <q-card flat class="md-conf" role="status" aria-live="polite">
    <q-card-section class="row items-center no-wrap q-gutter-md">
      <q-icon name="event_available" size="40px" class="md-conf__icon" aria-hidden="true" />
      <div>
        <h2 class="md-title-large q-my-none">{{ titulo }}</h2>
        <p class="md-body-medium q-mb-none md-conf__sub">Estado: {{ cita.estado_texto }}</p>
      </div>
    </q-card-section>
    <q-separator />
    <q-list dense class="q-py-sm">
      <q-item v-if="cita.paciente"><q-item-section side>Paciente</q-item-section><q-item-section>{{ cita.paciente }} ({{ cita.documento_identidad }})</q-item-section></q-item>
      <q-item><q-item-section side>Fecha</q-item-section><q-item-section>{{ fechaLarga }}</q-item-section></q-item>
      <q-item><q-item-section side>Hora</q-item-section><q-item-section>{{ cita.hora_inicio }} – {{ cita.hora_fin }}</q-item-section></q-item>
      <q-item><q-item-section side>Centro</q-item-section><q-item-section>{{ cita.centro_medico }}</q-item-section></q-item>
      <q-item><q-item-section side>Médico</q-item-section><q-item-section>{{ cita.medico }}</q-item-section></q-item>
      <q-item><q-item-section side>Especialidad</q-item-section><q-item-section>{{ cita.especialidad }}</q-item-section></q-item>
      <q-item v-if="cita.motivo"><q-item-section side>Motivo</q-item-section><q-item-section>{{ cita.motivo }}</q-item-section></q-item>
    </q-list>
    <q-card-actions v-if="$slots.default" align="right" class="q-pa-md"><slot /></q-card-actions>
  </q-card>
</template>

<script>
import { computed, defineComponent } from 'vue'

export default defineComponent({
  name: 'CitaConfirmacion',
  props: {
    cita: { type: Object, required: true },
    titulo: { type: String, default: 'Cita confirmada' }
  },
  setup (props) {
    return {
      fechaLarga: computed(() => new Date(`${props.cita.fecha}T12:00:00`)
        .toLocaleDateString('es-BO', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }))
    }
  }
})
</script>

<style scoped>
.md-conf { max-inline-size: 640px; background: var(--md-sys-color-surface-container-low); border-radius: var(--md-sys-shape-corner-large); }
.md-conf__icon { color: var(--md-sys-color-primary); }
.md-conf__sub { color: var(--md-sys-color-on-surface-variant); }
.md-conf :deep(.q-item__section--side) { min-inline-size: 110px; color: var(--md-sys-color-on-surface-variant); }
</style>
