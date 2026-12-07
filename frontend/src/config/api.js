let cachedApiUrl = null

export async function getApiUrl() {
  if (cachedApiUrl) return cachedApiUrl

  const response = await fetch('./config.json', { cache: 'no-store' })
  if (!response.ok) {
    throw new Error('No se pudo cargar config.json')
  }

  const config = await response.json()
  const rawUrl = String(config.API_URL || '').trim().replace(/\/+$/, '')
  if (!rawUrl) {
    throw new Error('API_URL no está configurada en config.json')
  }

  cachedApiUrl = rawUrl
  return cachedApiUrl
}