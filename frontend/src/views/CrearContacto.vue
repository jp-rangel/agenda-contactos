
<script setup>
import { useRouter } from 'vue-router'
import ContactoForm from '../components/contactos/ContactoForm.vue'
import { useContactosStore } from '../stores/contactos'

const router = useRouter()
const contactosStore = useContactosStore()

async function guardarContacto(datos) {
  try {
    await contactosStore.crearContacto(datos)
    alert('Contacto creado correctamente.')
    router.push('/contactos')
  } catch (error) {
    alert(error.message || 'No se pudo crear el contacto.')
  }
}

function cancelar() {
  router.push('/contactos')
}
</script>

<template>
  <section class="crear-page">
    <div class="page-header">
      <h1>Agregar contacto</h1>
      <p>Completa los datos para registrar un nuevo contacto.</p>
    </div>

    <ContactoForm
      :cargando="contactosStore.cargando"
      @guardar="guardarContacto"
      @cancelar="cancelar"
    />
  </section>
</template>

<style scoped>
.crear-page {
  max-width: 850px;
  margin: 0 auto;
  padding: 30px 20px;
}

.page-header {
  margin-bottom: 25px;
}

.page-header h1 {
  color: #26334d;
  margin-bottom: 8px;
}

.page-header p {
  color: #8791a6;
  margin: 0;
}
</style>
