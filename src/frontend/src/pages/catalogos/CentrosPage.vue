<template>
  <!-- HU-006 Gestionar centros médicos (Administrador). -->
  <catalogo-page
    titulo="Gestión de centros médicos"
    endpoint="/centros"
    nombre-singular="centro médico"
    etiqueta-nuevo="Nuevo centro"
    :campos="campos"
    :columnas="columnas"
    efecto-desactivar="El centro y sus médicos ya no se ofrecerán para nuevas reservas."
  />
</template>

<script>
import { defineComponent } from 'vue'
import CatalogoPage from './CatalogoPage.vue'
import { telefonoValido } from '@/utils/validaciones.js'

export default defineComponent({
  name: 'CentrosPage',
  components: { CatalogoPage },
  setup () {
    return {
      campos: [
        { nombre: 'nombre', label: 'Nombre', obligatorio: true, max: 150 },
        { nombre: 'direccion', label: 'Dirección', max: 255 },
        { nombre: 'telefono', label: 'Teléfono', max: 20, reglas: [ telefonoValido ] }
      ],
      columnas: [
        { name: 'nombre', label: 'Nombre', align: 'left', field: 'nombre', sortable: true },
        { name: 'direccion', label: 'Dirección', align: 'left', field: r => r.direccion || '—' },
        { name: 'telefono', label: 'Teléfono', align: 'left', field: r => r.telefono || '—' },
        { name: 'medicos', label: 'Médicos', align: 'right', field: 'medicos' }
      ]
    }
  }
})
</script>
