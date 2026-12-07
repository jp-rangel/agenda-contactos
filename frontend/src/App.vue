<script setup>
import { RouterLink, RouterView, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const auth = useAuthStore()

async function handleLogout() {
  await auth.logout()
  router.push('/login')
}
</script>

<template>
  <div class="app-shell">
    <header class="topbar">
      <RouterLink to="/login" class="brand">
        <span class="brand-mark">AC</span>
        <span>Agenda de Contactos</span>
      </RouterLink>

      <nav class="nav">
        <template v-if="!auth.isAuthenticated">
          <RouterLink to="/login">Iniciar sesión</RouterLink>
          <RouterLink to="/registro">Registrarse</RouterLink>
        </template>

        <template v-else>
          <RouterLink to="/contactos">Contactos</RouterLink>
          <RouterLink to="/perfil">Perfil</RouterLink>
          <span class="topbar-caption">{{ auth.usuario?.nombre_de_usuario || '' }}</span>
          <button type="button" class="btn btn-secondary" @click="handleLogout">
            Cerrar sesión
          </button>
        </template>
      </nav>
    </header>

    <main class="main-content">
      <RouterView />
    </main>

    <footer class="footer">
      Agenda de Contactos Full Stack · Vue 3 + PHP &amp; MySQL
    </footer>
  </div>
</template>