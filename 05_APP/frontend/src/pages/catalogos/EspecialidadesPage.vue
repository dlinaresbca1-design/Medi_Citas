<template>
  <!-- HU-007 Gestionar especialidades (Administrador). -->
  <catalogo-page
    titulo="Gestión de especialidades"
    endpoint="/especialidades"
    nombre-singular="especialidad"
    etiqueta-nuevo="Nueva especialidad"
    :campos="campos"
    :columnas="columnas"
    efecto-desactivar="La especialidad ya no se ofrecerá para nuevas reservas."
  />
</template>

<script>
import { defineComponent } from 'vue'
import CatalogoPage from './CatalogoPage.vue'

export default defineComponent({
  name: 'EspecialidadesPage',
  components: { CatalogoPage },
  setup () {
    return {
      campos: [
        { nombre: 'nombre', label: 'Nombre', obligatorio: true, max: 100 },
        { nombre: 'descripcion', label: 'Descripción', tipo: 'textarea', max: 1000 }
      ],
      columnas: [
        { name: 'nombre', label: 'Nombre', align: 'left', field: 'nombre', sortable: true },
        { name: 'descripcion', label: 'Descripción', align: 'left', field: r => r.descripcion || '—', style: 'white-space: normal' },
        { name: 'medicos', label: 'Médicos', align: 'right', field: 'medicos' }
      ]
    }
  }
})
</script>
