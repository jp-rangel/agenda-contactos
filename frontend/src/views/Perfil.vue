<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { validateImageFile } from '@/utils/imageValidation'

const router = useRouter()
const auth = useAuthStore()

const nombreDeUsuario = ref('')
const password = ref('')
const fotoFile = ref(null)
const previewUrl = ref('')
const localError = ref('')
const localSuccess = ref('')

onMounted(async () => {
  const res = await auth.fetchPerfil()
  if (res.success && res.data) {
    nombreDeUsuario.value = res.data.nombre_de_usuario || ''
  } else if (auth.usuario?.nombre_de_usuario) {
    nombreDeUsuario.value = auth.usuario.nombre_de_usuario
  }

  if (!auth.isAuthenticated) {
    router.push('/login')
  }
})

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

async function handleUpdate() {
  localError.value = ''
  localSuccess.value = ''

  if (!nombreDeUsuario.value.trim()) {
    localError.value = 'El nombre de usuario no puede ir vacío.'
    return
  }
  if (password.value && password.value.length < 6) {
    localError.value = 'La nueva contraseña debe tener al menos 6 caracteres.'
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
  if (password.value) {
    fd.append('password', password.value)
  }
  if (fotoFile.value) {
    fd.append('foto', fotoFile.value)
  }

  const res = await auth.editarPerfil(fd)
  if (res.success) {
    localSuccess.value = auth.successMessage || 'Perfil actualizado'
    password.value = ''
    fotoFile.value = null
    if (previewUrl.value) {
      URL.revokeObjectURL(previewUrl.value)
      previewUrl.value = ''
    }
    await auth.fetchPerfil()
    if (auth.usuario?.nombre_de_usuario) {
      nombreDeUsuario.value = auth.usuario.nombre_de_usuario
    }
  }
}

async function handleLogout() {
  await auth.logout()
  router.push('/login')
}

onBeforeUnmount(() => {
  if (previewUrl.value) URL.revokeObjectURL(previewUrl.value)
})
</script>

<template>
  <section class="auth-card">
    <div class="perfil-header">
      <h2>Perfil de usuario</h2>
      <button type="button" class="btn-secondary" @click="handleLogout" :disabled="auth.loading">
        Cerrar sesión
      </button>
    </div>

    <div class="perfil-actual">
      <img
        v-if="previewUrl || auth.usuario?.foto"
        :src="previewUrl || auth.usuario?.foto"
        alt="Foto de usuario"
        class="avatar"
      />
      <div>
        <p><strong>ID:</strong> {{ auth.usuario?.id ?? '—' }}</p>
        <p><strong>Usuario:</strong> {{ auth.usuario?.nombre_de_usuario ?? '—' }}</p>
      </div>
    </div>

    <p v-if="localError || auth.errorMessage" class="msg error">
      {{ localError || auth.errorMessage }}
    </p>
    <p v-if="localSuccess" class="msg success">{{ localSuccess }}</p>

    <form @submit.prevent="handleUpdate" novalidate>
      <div class="field">
        <label for="prof-user">Nombre de usuario</label>
        <input id="prof-user" v-model="nombreDeUsuario" type="text" required />
      </div>

      <div class="field">
        <label for="prof-pass">Nueva contraseña (opcional)</label>
        <input id="prof-pass" v-model="password" type="password" />
      </div>

      <div class="field">
        <label for="prof-foto">Cambiar foto (JPG, PNG, WEBP — opcional)</label>
        <input
          id="prof-foto"
          type="file"
          accept="image/jpeg,image/png,image/webp"
          @change="onFileChange"
        />
      </div>

      <button type="submit" :disabled="auth.loading">
        {{ auth.loading ? 'Guardando...' : 'Guardar cambios' }}
      </button>
    </form>
  </section>
</template>