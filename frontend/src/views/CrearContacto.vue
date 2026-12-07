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
