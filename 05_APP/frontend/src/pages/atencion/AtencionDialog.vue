<template>
  <!--
    HU-018: registrar la atención de una cita Confirmada propia, o corregirla
    si ya está Atendida (la versión anterior se conserva). Solo el médico de la cita.
  -->
  <q-dialog :model-value="modelValue" persistent maximized-on-mobile @update:model-value="$emit('update:modelValue', $event)">
    <q-card class="md-aten">
      <q-card-section>
        <h2 class="md-title-large q-my-none">{{ correccion ? 'Atención registrada' : 'Registrar atención' }}</h2>
        <p v-if="cita" class="md-body-medium md-aten__sub q-mb-none q-mt-xs">
          {{ cita.paciente }} · {{ cita.hora_inicio }}<template v-if="cita.motivo"> · Motivo: {{ cita.motivo }}</template>
        </p>
      </q-card-section>

      <q-card-section v-if="cargando" class="q-pt-none"><q-skeleton type="QInput" v-for="i in 4" :key="i" class="q-mb-md" /></q-card-section>

      <q-form v-else ref="formulario" novalidate @submit.prevent="guardar">
        <q-card-section class="q-pt-none q-gutter-md">
          <q-banner v-if="error" rounded dense class="md-aten__error" role="alert">{{ error }}</q-banner>
          <p v-if="correccion && vigente" class="md-body-small md-aten__sub q-mb-none">
            Último registro: {{ vigente.registrada_por }}, {{ formatear(vigente.actualizada) }}. Al guardar cambios se conserva la versión anterior.
          </p>
          <q-input v-model="datos.diagnostico" outlined autogrow label="Diagnóstico *" maxlength="5000"
            :rules="[v => !!(v && v.trim()) || 'El diagnóstico es obligatorio.']" lazy-rules
            :error="!!errores.diagnostico" :error-message="errores.diagnostico" />
          <q-input v-model="datos.receta" outlined autogrow label="Receta" maxlength="5000" />
          <q-input v-model="datos.indicaciones" outlined autogrow label="Indicaciones" maxlength="5000" />
          <q-input v-model="datos.examenes_solicitados" outlined autogrow label="Exámenes solicitados" maxlength="5000" />
          <q-toggle v-model="datos.requiere_proxima_visita" label="Requiere próxima visita para resultados" />

          <q-expansion-item v-if="vigente?.versiones?.length" dense icon="history"
            :label="`Versiones anteriores (${vigente.versiones.length})`" class="md-aten__versiones">
            <q-list dense separator>
              <q-item v-for="v in vigente.versiones" :key="v.version">
                <q-item-section>
                  <q-item-label>Versión {{ v.version }} · {{ v.registrada_por }} · {{ formatear(v.registrada) }}</q-item-label>
                  <q-item-label caption>Diagnóstico: {{ v.diagnostico }}</q-item-label>
                  <q-item-label v-if="v.receta" caption>Receta: {{ v.receta }}</q-item-label>
                  <q-item-label v-if="v.indicaciones" caption>Indicaciones: {{ v.indicaciones }}</q-item-label>
                  <q-item-label v-if="v.examenes_solicitados" caption>Exámenes: {{ v.examenes_solicitados }}</q-item-label>
                  <q-item-label caption>Próxima visita: {{ v.requiere_proxima_visita ? 'sí' : 'no' }}</q-item-label>
                </q-item-section>
              </q-item>
            </q-list>
          </q-expansion-item>
        </q-card-section>
        <q-card-actions align="right" class="q-pa-md">
          <q-btn flat no-caps label="Cerrar" :disable="guardando" @click="$emit('update:modelValue', false)" />
          <q-btn unelevated no-caps type="submit" class="md-filled-button" :loading="guardando"
            :label="correccion ? 'Guardar corrección' : 'Guardar y marcar Atendida'" />
        </q-card-actions>
      </q-form>
    </q-card>
  </q-dialog>
</template>

<script>
import { defineComponent, reactive, ref, watch } from 'vue'
import { api, ApiError, mensajeDeError } from '@/services/api.js'

const VACIO = { diagnostico: '', receta: '', indicaciones: '', examenes_solicitados: '', requiere_proxima_visita: false }

export default defineComponent({
  name: 'AtencionDialog',

  props: {
    modelValue: { type: Boolean, default: false },
    cita: { type: Object, default: null },
    /** true: la cita ya está Atendida y se corrige su atención. */
    correccion: { type: Boolean, default: false }
  },

  emits: [ 'update:modelValue', 'guardado' ],

  setup (props, { emit }) {
    const formulario = ref(null)
    const datos = reactive({ ...VACIO })
    const errores = reactive({})
    const error = ref('')
    const cargando = ref(false)
    const guardando = ref(false)
    const vigente = ref(null)

    const formatear = iso => (iso ? new Date(iso).toLocaleString('es-BO', { dateStyle: 'medium', timeStyle: 'short' }) : '')

    watch(() => props.modelValue, async abierto => {
      if (!abierto) return
      Object.keys(errores).forEach(k => delete errores[k])
      error.value = ''
      vigente.value = null
      Object.assign(datos, VACIO)
      if (!props.correccion) return

      cargando.value = true
      try {
        vigente.value = (await api(`/agenda/citas/${props.cita.id}/atencion`)).data
        for (const k of Object.keys(VACIO)) datos[k] = vigente.value[k] ?? VACIO[k]
      } catch (e) {
        error.value = mensajeDeError(e)
      } finally {
        cargando.value = false
      }
    })

    async function guardar () {
      Object.keys(errores).forEach(k => delete errores[k])
      error.value = ''
      if (!(await formulario.value.validate())) return

      guardando.value = true
      try {
        const resp = await api(`/agenda/citas/${props.cita.id}/atencion`, { method: props.correccion ? 'PUT' : 'POST', body: { ...datos } })
        emit('guardado', resp)
        emit('update:modelValue', false)
      } catch (e) {
        if (e instanceof ApiError && e.status === 422 && e.errors.diagnostico) {
          errores.diagnostico = e.errors.diagnostico[0]
        } else {
          error.value = mensajeDeError(e)
        }
      } finally {
        guardando.value = false
      }
    }

    return { formulario, datos, errores, error, cargando, guardando, vigente, formatear, guardar }
  }
})
</script>

<style scoped>
.md-aten {
  inline-size: min(100%, 720px); max-inline-size: 720px;
  background: var(--md-sys-color-surface-container-high); color: var(--md-sys-color-on-surface);
  border-radius: var(--md-sys-shape-corner-extra-large);
}
.md-aten__sub { color: var(--md-sys-color-on-surface-variant); }
.md-aten__error { background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); }
.md-aten__versiones { border: 1px solid var(--md-sys-color-outline-variant); border-radius: var(--md-sys-shape-corner-medium); }
</style>
