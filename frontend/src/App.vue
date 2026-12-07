
<script setup>
import { RouterLink, RouterView } from 'vue-router'
</script>

<template>
  <div class="app-shell">
    <header class="topbar">
      <RouterLink to="/contactos" class="brand">
        <span class="brand-mark">A</span>
        Agenda Contactos
      </RouterLink>

      <span class="topbar-caption">
        Administración de contactos
      </span>
    </header>

    <main class="main-content">
      <RouterView />
    </main>

    <footer class="footer">
      Agenda de Contactos
    </footer>
  </div>
</template>


