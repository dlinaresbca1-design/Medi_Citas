<template>
  <!-- HU-023: exportar el reporte mostrado en pantalla (PDF o Excel). -->
  <div class="row q-gutter-sm">
    <q-btn outline no-caps icon="picture_as_pdf" label="Exportar PDF" :disable="!habilitado" :loading="formato === 'pdf'"
      @click="exportar('pdf')">
      <q-tooltip v-if="!habilitado">Primero genere el reporte.</q-tooltip>
    </q-btn>
    <q-btn outline no-caps icon="table_view" label="Exportar Excel" :disable="!habilitado" :loading="formato === 'xlsx'"
      @click="exportar('xlsx')">
      <q-tooltip v-if="!habilitado">Primero genere el reporte.</q-tooltip>
    </q-btn>
  </div>
</template>

<script>
import { defineComponent, ref } from 'vue'
import { useQuasar } from 'quasar'
import { descargar, mensajeDeError } from '@/services/api.js'

export default defineComponent({
  name: 'BotonesExportar',

  props: {
    /** Ruta de exportación, p. ej. "/reportes/citas/exportar". */
    ruta: { type: String, required: true },
    /** Filtros del reporte generado; null si todavía no se generó. */
    filtros: { type: Object, default: null }
  },

  setup (props) {
    const $q = useQuasar()
    const formato = ref(null)

    async function exportar (f) {
      if (!props.filtros) {
        $q.notify({ type: 'warning', message: 'Primero genere un reporte para poder exportarlo.' })
        return
      }
      formato.value = f
      try {
        const nombre = await descargar(props.ruta, { ...props.filtros, formato: f })
        $q.notify({ type: 'positive', message: `Se descargó ${nombre}.` })
      } catch (e) {
        $q.notify({ type: 'negative', message: mensajeDeError(e) })
      } finally {
        formato.value = null
      }
    }

    return { formato, exportar }
  },

  computed: {
    habilitado () {
      return this.filtros !== null
    }
  }
})
</script>
