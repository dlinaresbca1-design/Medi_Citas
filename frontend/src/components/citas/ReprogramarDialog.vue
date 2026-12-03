<template>
  <!-- HU-014: elegir otra franja del mismo médico. La original pasa a Reprogramada. -->
  <q-dialog :model-value="modelValue" persistent maximized-on-mobile @update:model-value="$emit('update:modelValue', $event)">
    <q-card class="md-repro">
      <q-card-section>
        <h2 class="md-title-large q-my-none">Reprogramar cita</h2>
        <p v-if="cita" class="md-body-medium md-repro__sub q-mb-none q-mt-xs">
          Actual: {{ cita.fecha }} {{ cita.hora_inicio }} · {{ cita.medico }} · {{ cita.centro_medico }}.
          Elija una nueva franja con el mismo médico.
        </p>
      </q-card-section>
      <q-card-section v-if="cita && modelValue" class="q-pt-none">
        <q-banner v-if="error" rounded dense class="md-repro__error q-mb-md" role="alert">{{ error }}</q-banner>
        <selector-franja v-model="seleccion" :medico-fijo="cita.medico_id" :excluir="{ fecha: cita.fecha, hora_inicio: cita.hora_inicio }" />
      </q-card-section>
      <q-card-actions align="right" class="q-pa-md">
        <q-btn flat no-caps label="Cancelar" :disable="guardando" @click="$emit('update:modelValue', false)" />
        <q-btn unelevated no-caps class="md-filled-button" label="Confirmar nueva fecha" :disable="!seleccion" :loading="guardando" @click="confirmar" />
      </q-card-actions>
    </q-card>
  </q-dialog>
</template>

<script>
import { defineComponent, ref, watch } from 'vue'
import SelectorFranja from './SelectorFranja.vue'
import { api, ApiError, mensajeDeError } from '@/services/api.js'

export default defineComponent({
  name: 'ReprogramarDialog',
  components: { SelectorFranja },

  props: {
    modelValue: { type: Boolean, default: false },
    cita: { type: Object, default: null }
  },

  emits: [ 'update:modelValue', 'reprogramada' ],

  setup (props, { emit }) {
    const seleccion = ref(null)
    const guardando = ref(false)
    const error = ref('')

    watch(() => props.modelValue, abierto => {
      if (abierto) {
        seleccion.value = null
        error.value = ''
      }
    })

    async function confirmar () {
      error.value = ''
      guardando.value = true
      try {
        const resp = await api(`/citas/${props.cita.id}/reprogramar`, {
          method: 'POST',
          body: { fecha: seleccion.value.fecha, hora_inicio: seleccion.value.hora_inicio }
        })
        emit('reprogramada', resp)
        emit('update:modelValue', false)
      } catch (e) {
        error.value = mensajeDeError(e)
        // La franja pudo ser tomada por otra persona: se vuelve a consultar.
        if (e instanceof ApiError && e.errors.hora_inicio) seleccion.value = null
      } finally {
        guardando.value = false
      }
    }

    return { seleccion, guardando, error, confirmar }
  }
})
</script>

<style scoped>
.md-repro {
  inline-size: min(100%, 900px); max-inline-size: 900px;
  background: var(--md-sys-color-surface-container-high); color: var(--md-sys-color-on-surface);
  border-radius: var(--md-sys-shape-corner-extra-large);
}
.md-repro__sub { color: var(--md-sys-color-on-surface-variant); }
.md-repro__error { background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); }
</style>
