
<script setup>
import { onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import ContactoForm from '../components/contactos/ContactoForm.vue'
import { useContactosStore } from '../stores/contactos'

const route = useRoute()
const router = useRouter()
const contactosStore = useContactosStore()

const id = route.params.id

onMounted(async () => {
  try {
    await contactosStore.cargarContacto(id)
  } catch (error) {
    alert(error.message || 'No se pudo cargar el contacto.')
    router.push('/contactos')
  }
})

async function guardarContacto(datos) {
  try {
    await contactosStore.actualizarContacto({
      ...datos,
      id
    })

    alert('Contacto actualizado correctamente.')
    router.push('/contactos')
  } catch (error) {
    alert(error.message || 'No se pudo actualizar el contacto.')
  }
}

function cancelar() {
  router.push('/contactos')
}
</script>

<template>
  <section class="editar-page">
    <div class="page-header">
      <h1>Editar contacto</h1>
      <p>Modifica la información del contacto.</p>
    </div>

    <p v-if="contactosStore.cargando" class="mensaje">
      Cargando información del contacto...
    </p>

    <ContactoForm
      v-else-if="contactosStore.contactoActual"
      :contacto="contactosStore.contactoActual"
      :cargando="contactosStore.cargando"
      @guardar="guardarContacto"
      @cancelar="cancelar"
    />
  </section>
</template>

<style scoped>
.editar-page {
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

.mensaje {
  text-align: center;
  padding: 30px;
  color: #46516a;
}
</style>
