<script setup>
import { ref, onBeforeUnmount } from 'vue'
import { useRouter, RouterLink } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { validateImageFile } from '@/utils/imageValidation'

const router = useRouter()
const auth = useAuthStore()

const nombreDeUsuario = ref('')
const password = ref('')
const confirmPassword = ref('')
const fotoFile = ref(null)
const previewUrl = ref('')
const localError = ref('')
const localSuccess = ref('')

function onFileChange(event) {
  localError.value = ''
  const file = event.target.files?.[0] || null
  if (!file) {
    fotoFile.value = null
    if (previewUrl.value) URL.revokeObjectURL(previewUrl.value)
    previewUrl.value = ''
    return
  }

  const check = validateImageFile(file)
  if (!check.valid) {
    localError.value = check.message
    event.target.value = ''
    return
  }

  if (previewUrl.value) URL.revokeObjectURL(previewUrl.value)
  fotoFile.value = file
  previewUrl.value = URL.createObjectURL(file)
}

async function handleSubmit() {
  localError.value = ''
  localSuccess.value = ''

  if (nombreDeUsuario.value.trim().length < 3) {
    localError.value = 'El nombre de usuario debe tener al menos 3 caracteres.'
    return
  }
  if (password.value.length < 6) {
    localError.value = 'La contraseña debe tener al menos 6 caracteres.'
    return
  }
  if (password.value !== confirmPassword.value) {
    localError.value = 'Las contraseñas no coinciden.'
    return
  }
  if (fotoFile.value) {
    const check = validateImageFile(fotoFile.value)
    if (!check.valid) {
      localError.value = check.message
      return
    }
  }

  const fd = new FormData()
  fd.append('nombre_de_usuario', nombreDeUsuario.value.trim())
  fd.append('password', password.value)
  if (fotoFile.value) {
    fd.append('foto', fotoFile.value)
  }

  const res = await auth.registrar(fd)
  if (res.success) {
    localSuccess.value = res.data?.message || 'Registro exitoso. Redirigiendo al login...'
    setTimeout(() => router.push('/login'), 900)
  }
}

onBeforeUnmount(() => {
  if (previewUrl.value) URL.revokeObjectURL(previewUrl.value)
})
</script>

<template>
  <section class="auth-card">
    <h2>Crear cuenta</h2>

    <p v-if="localError || auth.errorMessage" class="msg error">
      {{ localError || auth.errorMessage }}
    </p>
    <p v-if="localSuccess" class="msg success">{{ localSuccess }}</p>

    <form @submit.prevent="handleSubmit" novalidate>
      <div class="field">
        <label for="reg-user">Nombre de usuario</label>
        <input id="reg-user" v-model="nombreDeUsuario" type="text" required />
      </div>

      <div class="field">
        <label for="reg-pass">Contraseña</label>
        <input id="reg-pass" v-model="password" type="password" required />
      </div>

      <div class="field">
        <label for="reg-pass2">Confirmar contraseña</label>
        <input id="reg-pass2" v-model="confirmPassword" type="password" required />
      </div>

      <div class="field">
        <label for="reg-foto">Foto de perfil (JPG, PNG, WEBP — opcional)</label>
        <input
          id="reg-foto"
          type="file"
          accept="image/jpeg,image/png,image/webp"
          @change="onFileChange"
        />
      </div>

      <img v-if="previewUrl" :src="previewUrl" alt="Vista previa de perfil" class="avatar-preview" />

      <button type="submit" :disabled="auth.loading">
        {{ auth.loading ? 'Registrando...' : 'Registrarse' }}
      </button>
    </form>

    <p class="footer-link">
      ¿Ya tienes cuenta? <RouterLink to="/login">Inicia sesión</RouterLink>
    </p>
  </section>
</template>