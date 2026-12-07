import { defineStore } from 'pinia'
import { ref } from 'vue'
import { contactosService } from '../services/contactos'

export const useContactosStore = defineStore('contactos', () => {

  const contactos = ref([])
  const contactoActual = ref(null)
  const cargando = ref(false)
  const error = ref(null)

  // Listar contactos
  async function cargarContactos() {
    cargando.value = true
    error.value = null

    try {
      contactos.value = await contactosService.listar()
    } catch (err) {
      error.value = err.message
    } finally {
      cargando.value = false
    }
  }

  // Consultar un contacto
  async function cargarContacto(id) {
    cargando.value = true
    error.value = null
    contactoActual.value = null

    try {
      contactoActual.value = await contactosService.detalle(id)
      return contactoActual.value
    } catch (err) {
      error.value = err.message || 'No se pudo consultar el contacto.'
      throw err
    } finally {
      cargando.value = false
    }
  }

  // Crear contacto
  async function crearContacto(datos) {
    cargando.value = true
    error.value = null

    try {
      const respuesta = await contactosService.crear(datos)
      return respuesta
    } catch (err) {
      error.value = err.message
      throw err
    } finally {
      cargando.value = false
    }
  }

  // Actualizar contacto
  async function actualizarContacto(datos) {
    cargando.value = true
    error.value = null

    try {
      const respuesta = await contactosService.actualizar(datos)
      return respuesta
    } catch (err) {
      error.value = err.message
      throw err
    } finally {
      cargando.value = false
    }
  }

  // Eliminar contacto
  async function eliminarContacto(id) {
    await contactosService.eliminar(id)
    await cargarContactos()
  }

  return {
    contactos,
    contactoActual,
    cargando,
    error,
    cargarContactos,
    cargarContacto,
    crearContacto,
    actualizarContacto,
    eliminarContacto
  }
})