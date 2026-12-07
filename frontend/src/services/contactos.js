import { apiRequest } from './api'
import { useAuthStore } from '@/stores/auth'

function convertirAFormData(datos) {
  const formData = new FormData()

  Object.entries(datos || {}).forEach(([campo, valor]) => {
    if (valor !== null && valor !== undefined) {
      formData.append(campo, valor)
    }
  })

  return formData
}

function getToken() {
  const auth = useAuthStore()
  return auth.token || null
}

export const contactosService = {
  async listar() {
    const respuesta = await apiRequest('/contactos/listar.php', {
      method: 'GET',
      token: getToken()
    })

    if (!respuesta.success) {
      throw new Error(respuesta.message || 'Error al listar contactos')
    }

    return respuesta.data || []
  },

  async detalle(id) {
    const respuesta = await apiRequest(`/contactos/detalle.php?id=${encodeURIComponent(id)}`, {
      method: 'GET',
      token: getToken()
    })

    if (!respuesta.success) {
      throw new Error(respuesta.message || 'Error al consultar contacto')
    }

    return respuesta.data
  },

  async crear(datos) {
    const formData = convertirAFormData(datos)

    const respuesta = await apiRequest('/contactos/crear.php', {
      method: 'POST',
      body: formData,
      token: getToken()
    })

    if (!respuesta.success) {
      throw new Error(respuesta.message || 'Error al crear contacto')
    }

    return respuesta
  },

  async actualizar(datos) {
    const formData = convertirAFormData(datos)

    const respuesta = await apiRequest('/contactos/actualizar.php', {
      method: 'POST',
      body: formData,
      token: getToken()
    })

    if (!respuesta.success) {
      throw new Error(respuesta.message || 'Error al actualizar contacto')
    }

    return respuesta
  },

  async eliminar(id) {
    const respuesta = await apiRequest('/contactos/eliminar.php', {
      method: 'POST',
      body: { id },
      token: getToken()
    })

    if (!respuesta.success) {
      throw new Error(respuesta.message || 'Error al eliminar contacto')
    }

    return respuesta
  }
}