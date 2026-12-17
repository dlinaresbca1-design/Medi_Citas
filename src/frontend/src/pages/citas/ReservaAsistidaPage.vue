<template>
  <q-page class="q-pa-lg">
    <!-- HU-012 Reserva asistida (Personal administrativo): la cita queda a nombre del paciente. -->
    <h1 class="md-headline-small q-mt-none q-mb-md">Reserva asistida</h1>

    <cita-confirmacion v-if="confirmada" :cita="confirmada">
      <q-btn flat no-caps label="Otra cita para este paciente" @click="reiniciar" />
      <q-btn unelevated no-caps class="md-filled-button" label="Nuevo paciente" @click="reiniciar(); paciente = null" />
    </cita-confirmacion>

    <template v-else>
      <!-- Paso 1: paciente -->
      <q-card flat class="md-asis__paso q-mb-lg">
        <q-card-section>
          <h2 class="md-title-medium q-mt-none q-mb-sm">1. Paciente</h2>
          <div v-if="paciente" class="row items-center q-gutter-sm">
            <q-chip icon="person" class="md-asis__chip" :label="`${paciente.apellidos}, ${paciente.nombres} · ${paciente.documento_identidad}`" />
            <q-btn flat no-caps label="Cambiar" @click="paciente = null" />
          </div>
          <template v-else>
            <q-input v-model="buscar" outlined dense clearable debounce="400" autofocus
              label="Buscar por nombre o documento" @update:model-value="buscarPacientes">
              <template #prepend><q-icon name="search" /></template>
            </q-input>
            <q-list v-if="resultados.length" bordered separator class="q-mt-sm md-asis__lista">
              <q-item v-for="p in resultados" :key="p.id" clickable @click="paciente = p">
                <q-item-section>
                  <q-item-label>{{ p.apellidos }}, {{ p.nombres }}</q-item-label>
                  <q-item-label caption>Documento {{ p.documento_identidad }}{{ p.telefono ? ` · ${p.telefono}` : '' }}</q-item-label>
                </q-item-section>
                <q-item-section side><q-icon name="chevron_right" /></q-item-section>
              </q-item>
            </q-list>
            <div v-else-if="buscar && !buscando" class="q-mt-sm row items-center q-gutter-sm" role="status">
              <span class="md-body-medium">No hay pacientes que coincidan.</span>
              <q-btn unelevated no-caps icon="person_add" class="md-filled-button" label="Registrar paciente" @click="dialogoPaciente = true" />
            </div>
          </template>
        </q-card-section>
      </q-card>

      <!-- Paso 2: franja y motivo -->
      <template v-if="paciente">
        <h2 class="md-title-medium q-mt-none q-mb-sm">2. Franja y motivo</h2>
        <selector-franja v-model="seleccion" />
        <q-form ref="formulario" class="q-mt-lg md-asis__form" novalidate @submit.prevent="confirmar">
          <q-banner v-if="error" rounded dense class="md-asis__error q-mb-md" role="alert">{{ error }}</q-banner>
          <q-input v-model="motivo" outlined autogrow label="Motivo de la consulta *" maxlength="500" counter
            :rules="[v => !!(v && v.trim()) || 'Indique el motivo de la consulta.']" lazy-rules />
          <div class="row justify-end q-mt-sm">
            <q-btn type="submit" unelevated no-caps icon="check" class="md-filled-button" label="Confirmar cita"
              :disable="!seleccion" :loading="guardando" />
          </div>
        </q-form>
      </template>
    </template>

    <paciente-form-dialog v-model="dialogoPaciente" :documento-inicial="documentoSugerido" @guardado="alRegistrarPaciente" />
  </q-page>
</template>

<script>
import { computed, defineComponent, ref } from 'vue'
import { useQuasar } from 'quasar'
import SelectorFranja from '@/components/citas/SelectorFranja.vue'
import CitaConfirmacion from '@/components/citas/CitaConfirmacion.vue'
import PacienteFormDialog from '@/pages/pacientes/PacienteFormDialog.vue'
import { api, mensajeDeError } from '@/services/api.js'
import { useReserva } from './useReserva.js'

export default defineComponent({
  name: 'ReservaAsistidaPage',
  components: { SelectorFranja, CitaConfirmacion, PacienteFormDialog },

  setup () {
    const $q = useQuasar()
    const { formulario, seleccion, motivo, guardando, error, confirmada, reservar, reiniciar } = useReserva()
    const paciente = ref(null)
    const buscar = ref('')
    const resultados = ref([])
    const buscando = ref(false)
    const dialogoPaciente = ref(false)

    async function buscarPacientes () {
      resultados.value = []
      if (!buscar.value) return
      buscando.value = true
      try {
        resultados.value = (await api('/pacientes', { query: { buscar: buscar.value, por_pagina: 10 } })).data
      } catch (e) {
        $q.notify({ type: 'negative', message: mensajeDeError(e) })
      } finally {
        buscando.value = false
      }
    }

    // BDD-CIT-012-02: si no existe, se registra y se continúa con la reserva.
    function alRegistrarPaciente (resp) {
      $q.notify({ type: 'positive', message: resp.message })
      paciente.value = resp.data
    }

    return {
      formulario, seleccion, motivo, guardando, error, confirmada, reiniciar,
      paciente, buscar, resultados, buscando, dialogoPaciente, buscarPacientes, alRegistrarPaciente,
      documentoSugerido: computed(() => (/\d{4,}/.test(buscar.value || '') ? buscar.value.trim() : '')),
      confirmar: () => reservar({ paciente_id: paciente.value.id })
    }
  }
})
</script>

<style scoped>
.md-asis__paso { max-inline-size: 900px; background: var(--md-sys-color-surface-container-low); border-radius: var(--md-sys-shape-corner-large); }
.md-asis__lista { border-radius: var(--md-sys-shape-corner-medium); }
.md-asis__chip { background: var(--md-sys-color-secondary-container); color: var(--md-sys-color-on-secondary-container); }
.md-asis__form { max-inline-size: 900px; }
.md-asis__error { background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); }
</style>
