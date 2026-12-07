import { getApiUrl } from '@/config/api'

export async function apiRequest(endpoint, { method = 'GET', body = null, token = null } = {}) {
  const baseUrl = await getApiUrl()
  const cleanEndpoint = endpoint.startsWith('/') ? endpoint : `/${endpoint}`
  const headers = {}

  if (token) {
    headers['Authorization'] = `Bearer ${token}`
  }

  const isFormData = typeof FormData !== 'undefined' && body instanceof FormData
  let payload = body

  if (body && !isFormData && typeof body === 'object') {
    headers['Content-Type'] = 'application/json'
    payload = JSON.stringify(body)
  }

  let response

  try {
    response = await fetch(`${baseUrl}${cleanEndpoint}`, {
      method,
      headers,
      body: method === 'GET' ? null : payload
    })
  } catch {
    return {
      success: false,
      message: 'No se pudo conectar con el servidor API.'
    }
  }

  let data = {}

  try {
    data = await response.json()
  } catch {
    data = {
      success: false,
      message: `Respuesta inválida del servidor (HTTP ${response.status})`
    }
  }

  if (response.status === 401 && token && typeof window !== 'undefined') {
    window.dispatchEvent(new Event('auth:unauthorized'))
  }

  if (!response.ok && data.success === undefined) {
    return {
      success: false,
      message: data.message || `Error HTTP ${response.status}`
    }
  }

  return data
}