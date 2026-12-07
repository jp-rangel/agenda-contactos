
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

<style>
.app-shell {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.topbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 18px 35px;
  background: white;
  border-bottom: 1px solid #e5e9f1;
}

.brand {
  display: flex;
  align-items: center;
  gap: 10px;
  color: #26334d;
  font-weight: bold;
  font-size: 20px;
  text-decoration: none;
}

.brand-mark {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 35px;
  height: 35px;
  background: #3157d5;
  color: white;
  border-radius: 9px;
}

.topbar-caption {
  color: #8791a6;
  font-size: 14px;
}

.main-content {
  flex: 1;
}

.footer {
  padding: 20px;
  text-align: center;
  color: #8791a6;
  background: white;
  border-top: 1px solid #e5e9f1;
}

@media (max-width: 600px) {
  .topbar {
    padding: 15px;
    flex-direction: column;
    gap: 10px;
  }
}
</style>
