/*
 * Reglas de validación compartidas por los formularios (las mismas que
 * aplica el backend; el backend tiene la última palabra).
 */

export const MENSAJE_PASSWORD = 'La contraseña debe tener al menos 12 caracteres e incluir letras y números.'

export function passwordValida (v) {
  return typeof v === 'string' && v.replace(/ +/g, ' ').length >= 12 && /[A-Za-z]/.test(v) && /[0-9]/.test(v)
}

/** @param {boolean} obligatoria  false = vacía se acepta (no se cambia) */
export function reglasPassword (obligatoria) {
  return [
    v => (obligatoria ? !!v || 'La contraseña es obligatoria.' : true),
    v => (!v && !obligatoria) || passwordValida(v) || MENSAJE_PASSWORD
  ]
}

export const requerido = (campo) => v => (v !== null && v !== undefined && String(v).trim() !== '') || `El campo ${campo} es obligatorio.`

export const correoValido = v => !v || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) || 'Ingrese un correo electrónico válido.'

export const usernameValido = v => !v || /^[A-Za-z0-9._-]{3,50}$/.test(v) || 'Use de 3 a 50 letras, números, punto, guion o guion bajo.'

export const telefonoValido = v => !v || /^[0-9+\-\s]{6,20}$/.test(v) || 'El teléfono solo puede contener números, espacios, + y - (6 a 20 caracteres).'

export const documentoValido = v => !v || /^[A-Za-z0-9-]{4,20}$/.test(String(v).replace(/\s+/g, '')) || 'El documento debe tener de 4 a 20 letras, números o guion, sin espacios.'
