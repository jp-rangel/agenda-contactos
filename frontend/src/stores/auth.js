import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { apiRequest } from '@/services/api'

const STORAGE_KEY = 'agenda_auth_session'

export const useAuthStore = defineStore('auth', () => {
  const saved = (() => {
    try {
      return JSON.parse(localStorage.getItem(STORAGE_KEY) || 'null')
    } catch {
      return null
    }
  })()

  const token = ref(saved?.token || '')
  const usuario = ref(saved?.usuario || null)
  const loading = ref(false)
  const errorMessage = ref('')
  const successMessage = ref('')

  const isAuthenticated = computed(() => Boolean(token.value))

  function persistSession() {
    if (token.value) {
      localStorage.setItem(
        STORAGE_KEY,
        JSON.stringify({ token: token.value, usuario: usuario.value })
      )
    } else {
      localStorage.removeItem(STORAGE_KEY)
    }
  }

  function clearSession() {
    token.value = ''
    usuario.value = null
    localStorage.removeItem(STORAGE_KEY)
  }

  async function login(nombre_de_usuario, password) {
    loading.value = true
    errorMessage.value = ''
    successMessage.value = ''
    try {
      const res = await apiRequest('/auth/login.php', {
        method: 'POST',
        body: { nombre_de_usuario, password }
      })
      if (res.success && res.token) {
        token.value = res.token
        usuario.value = res.usuario || { nombre_de_usuario }
        persistSession()
        successMessage.value = res.message || 'Inicio de sesión exitoso'
        return { success: true, data: res }
      }
      errorMessage.value = res.message || 'Usuario o clave incorrectos.'
      return { success: false, message: errorMessage.value }
    } catch (err) {
      errorMessage.value = err.message || 'Error de conexión al iniciar sesión'
      return { success: false, message: errorMessage.value }
    } finally {
      loading.value = false
    }
  }

  async function registrar(formData) {
    loading.value = true
    errorMessage.value = ''
    successMessage.value = ''
    try {
      const res = await apiRequest('/auth/registrar.php', {
        method: 'POST',
        body: formData
      })
      if (res.success) {
        successMessage.value = res.message || 'Registro exitoso'
        return { success: true, data: res }
      }
      errorMessage.value = res.message || 'No se pudo completar el registro'
      return { success: false, message: errorMessage.value }
    } catch (err) {
      errorMessage.value = err.message || 'Error de conexión al registrar'
      return { success: false, message: errorMessage.value }
    } finally {
      loading.value = false
    }
  }

  async function fetchPerfil() {
    if (!token.value) return { success: false, message: 'No autenticado' }
    loading.value = true
    errorMessage.value = ''
    try {
      const res = await apiRequest('/auth/perfil.php', {
        method: 'GET',
        token: token.value
      })
      if (res.success) {
        if (res.data) {
          usuario.value = res.data
          persistSession()
        }
        return { success: true, data: res.data }
      }
      if (/expir|inválido|invalido|no autorizado|token/i.test(res.message || '')) {
        clearSession()
      }
      errorMessage.value = res.message || 'No se pudo cargar el perfil'
      return { success: false, message: errorMessage.value }
    } catch (err) {
      errorMessage.value = err.message || 'Error al obtener perfil'
      return { success: false, message: errorMessage.value }
    } finally {
      loading.value = false
    }
  }

  async function editarPerfil(formData) {
    if (!token.value) return { success: false, message: 'No autenticado' }
    loading.value = true
    errorMessage.value = ''
    successMessage.value = ''
    try {
      const res = await apiRequest('/auth/editar.php', {
        method: 'POST',
        body: formData,
        token: token.value
      })
      if (res.success) {
        if (res.usuario) {
          usuario.value = res.usuario
        } else if (res.data) {
          usuario.value = res.data
        } else if (formData.get('nombre_de_usuario')) {
          usuario.value = {
            ...(usuario.value || {}),
            nombre_de_usuario: formData.get('nombre_de_usuario')
          }
        }
        persistSession()
        successMessage.value = res.message || 'Perfil actualizado correctamente'
        return { success: true, data: res }
      }
      errorMessage.value = res.message || 'No se pudo actualizar el perfil'
      return { success: false, message: errorMessage.value }
    } catch (err) {
      errorMessage.value = err.message || 'Error al actualizar perfil'
      return { success: false, message: errorMessage.value }
    } finally {
      loading.value = false
    }
  }

  async function logout() {
    loading.value = true
    errorMessage.value = ''
    successMessage.value = ''
    try {
      if (token.value) {
        await apiRequest('/auth/logout.php', {
          method: 'POST',
          body: {},
          token: token.value
        })
      }
      clearSession()
      successMessage.value = 'Sesión cerrada correctamente'
      return { success: true }
    } catch {
      clearSession()
      return { success: true }
    } finally {
      loading.value = false
    }
  }

  return {
    token,
    usuario,
    loading,
    errorMessage,
    successMessage,
    isAuthenticated,
    login,
    registrar,
    fetchPerfil,
    editarPerfil,
    logout,
    clearSession
  }
})