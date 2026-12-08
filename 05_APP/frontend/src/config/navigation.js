/*
 * Menú de MediCita según el rol (HU-002 CA-02, BR-010).
 *
 * Se construye desde config/funciones.js, así el menú y las rutas protegidas
 * nunca se contradicen.
 *
 * SHAPE (el que esperan MdNavigationRail y MdNavigationBar)
 *   { label, icon, to }   un destino
 *   { header: '...' }     un título de sección (solo en el riel expandido)
 *
 * `short` es la etiqueta corta para el riel colapsado y la barra inferior.
 * `primary: true` marca los destinos que caben en la barra inferior (móvil).
 */

import { FUNCIONES, INICIO, SECCIONES, funcionesDe } from './funciones.js'

function destino (f) {
  return { label: f.label, short: f.short, icon: f.icon, to: f.path, primary: f.primary === true }
}

/** Árbol del menú para un rol: Inicio + secciones con sus funciones. */
export function navegacionPara (rol) {
  if (!rol) return []

  const permitidas = funcionesDe(rol)
  const arbol = [ destino(INICIO) ]

  for (const seccion of SECCIONES) {
    const items = permitidas.filter(f => f.seccion === seccion)
    if (items.length > 0) {
      arbol.push({ header: seccion }, ...items.map(destino))
    }
  }

  return arbol
}

/** Destinos principales del rol, para la barra inferior en móvil. */
export function destinosPrincipalesPara (rol) {
  return navegacionPara(rol).filter(item => item.primary === true)
}

export { FUNCIONES }
