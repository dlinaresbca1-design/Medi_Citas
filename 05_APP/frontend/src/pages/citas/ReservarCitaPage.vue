<template>
  <q-page class="q-pa-lg">
    <!-- HU-011 Reservar cita (Paciente). La franja se bloquea al confirmar. -->
    <h1 class="md-headline-small q-mt-none q-mb-md">Reservar cita</h1>

    <cita-confirmacion v-if="confirmada" :cita="confirmada">
      <q-btn flat no-caps label="Reservar otra" @click="reiniciar" />
      <q-btn unelevated no-caps class="md-filled-button" label="Ver mis citas" to="/mis-citas" />
    </cita-confirmacion>

    <template v-else>
      <selector-franja v-model="seleccion" lista-espera />

      <q-form ref="formulario" class="q-mt-lg md-reserva__form" novalidate @submit.prevent="confirmar">
        <q-banner v-if="error" rounded dense class="md-reserva__error q-mb-md" role="alert">{{ error }}</q-banner>
        <q-input v-model="motivo" outlined autogrow label="Motivo de la consulta *" maxlength="500" counter
          :rules="[v => !!(v && v.trim()) || 'Indique el motivo de la consulta.']" lazy-rules />
        <div class="row items-center q-gutter-md q-mt-sm">
          <div class="col md-body-medium" aria-live="polite">
            <template v-if="seleccion">
              Franja elegida: <strong>{{ seleccion.fecha }} {{ seleccion.hora_inicio }}</strong> · {{ seleccion.nombre_completo }}
            </template>
            <template v-else>Elija una franja libre.</template>
          </div>
          <q-btn type="submit" unelevated no-caps icon="check" class="md-filled-button" label="Confirmar cita"
            :disable="!seleccion" :loading="guardando" />
        </div>
      </q-form>
    </template>
  </q-page>
</template>

<script>
import { defineComponent, ref } from 'vue'
import SelectorFranja from '@/components/citas/SelectorFranja.vue'
import CitaConfirmacion from '@/components/citas/CitaConfirmacion.vue'
import { useReserva } from './useReserva.js'

export default defineComponent({
  name: 'ReservarCitaPage',
  components: { SelectorFranja, CitaConfirmacion },

  setup () {
    const { formulario, seleccion, motivo, guardando, error, confirmada, reservar, reiniciar } = useReserva()

    return {
      formulario, seleccion, motivo, guardando, error, confirmada, reiniciar,
      confirmar: () => reservar({})
    }
  }
})
</script>

<style scoped>
.md-reserva__form { max-inline-size: 900px; }
.md-reserva__error { background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); }
</style>
