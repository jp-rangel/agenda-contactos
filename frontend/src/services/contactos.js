
import api from './api'

// Convierte los datos del formulario a FormData
function convertirAFormData(datos) {
  const formData = new FormData()

  Object.entries(datos).forEach(([campo, valor]) => {
    if (valor !== null && valor !== undefined) {
      formData.append(campo, valor)
    }
  })

  return formData
}

export const contactosService = {

  // Obtener todos los contactos
  async listar() {
    const respuesta = await api.get('/contactos/listar.php')

    if (!respuesta.data.success) {
      throw new Error(respuesta.data.message || 'Error al listar contactos')
    }

    return respuesta.data.data
  },

  // Obtener un contacto por su ID
  async detalle(id) {
    const respuesta = await api.get('/contactos/detalle.php', {
      params: { id }
    })

    if (!respuesta.data.success) {
      throw new Error(respuesta.data.message || 'Error al consultar contacto')
    }

    return respuesta.data.data
  },

  // Crear un contacto
  async crear(datos) {
    const formData = convertirAFormData(datos)

    const respuesta = await api.post(
      '/contactos/crear.php',
      formData
    )

    if (!respuesta.data.success) {
      throw new Error(respuesta.data.message || 'Error al crear contacto')
    }

    return respuesta.data
  },

  // Actualizar un contacto
  async actualizar(datos) {
    const formData = convertirAFormData(datos)

    const respuesta = await api.post(
      '/contactos/actualizar.php',
      formData
    )

    if (!respuesta.data.success) {
      throw new Error(respuesta.data.message || 'Error al actualizar contacto')
    }

    return respuesta.data
  },

  // Eliminar un contacto
  async eliminar(id) {
    const respuesta = await api.post(
      '/contactos/eliminar.php',
      { id }
    )

    if (!respuesta.data.success) {
      throw new Error(respuesta.data.message || 'Error al eliminar contacto')
    }

    return respuesta.data
  }

}
