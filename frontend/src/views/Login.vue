<script setup>
import { ref } from 'vue'
import { useRouter, RouterLink } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const auth = useAuthStore()

const nombreDeUsuario = ref('')
const password = ref('')
const localError = ref('')

async function handleSubmit() {
  localError.value = ''
  if (!nombreDeUsuario.value.trim() || !password.value.trim()) {
    localError.value = 'Ingresa tu nombre de usuario y contraseña.'
    return
  }

  const res = await auth.login(nombreDeUsuario.value.trim(), password.value)
  if (res.success) {
    router.push('/contactos')
  }
}
</script>

<template>
  <section class="auth-card">
    <h2>Iniciar sesión</h2>

    <p v-if="localError || auth.errorMessage" class="msg error">
      {{ localError || auth.errorMessage }}
    </p>
    <p v-if="auth.successMessage" class="msg success">
      {{ auth.successMessage }}
    </p>

    <form @submit.prevent="handleSubmit" novalidate>
      <div class="field">
        <label for="login-user">Nombre de usuario</label>
        <input id="login-user" v-model="nombreDeUsuario" type="text" required />
      </div>

      <div class="field">
        <label for="login-pass">Contraseña</label>
        <input id="login-pass" v-model="password" type="password" required />
      </div>

      <button type="submit" :disabled="auth.loading">
        {{ auth.loading ? 'Ingresando...' : 'Entrar' }}
      </button>
    </form>

    <p class="footer-link">
      ¿No tienes cuenta? <RouterLink to="/registro">Regístrate aquí</RouterLink>
    </p>
  </section>
</template>