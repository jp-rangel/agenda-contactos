
<script setup>
import { onMounted, ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useContactosStore } from '../stores/contactos'
import ContactoCard from '../components/contactos/ContactoCard.vue'

const router = useRouter()
const contactosStore = useContactosStore()

const busqueda = ref('')

const contactosFiltrados = computed(() => {
  const texto = busqueda.value.trim().toLowerCase()

  if (!texto) {
    return contactosStore.contactos
  }

  return contactosStore.contactos.filter(contacto => {
    const nombreCompleto =
      `${contacto.nombre || ''} ${contacto.apellido || ''}`.toLowerCase()

    return nombreCompleto.includes(texto)
  })
})

onMounted(() => {
  contactosStore.cargarContactos()
})

function verContacto(id) {
  router.push(`/contactos/${id}`)
}

function editarContacto(id) {
  router.push(`/contactos/${id}/editar`)
}

async function eliminarContacto(id) {
  const confirmar = window.confirm(
    '¿Estás segura de que deseas eliminar este contacto?'
  )

  if (!confirmar) return

  try {
    await contactosStore.eliminarContacto(id)
  } catch (error) {
    alert(error.message || 'No se pudo eliminar el contacto.')
  }
}

function nuevoContacto() {
  router.push('/contactos/nuevo')
}
</script>

<template>
  <section class="contactos-page">
    <div class="page-header">
      <div>
        <h1>Mis contactos</h1>
        <p>Administra tu agenda de contactos.</p>
      </div>

      <button class="btn-new" @click="nuevoContacto">
        + Nuevo contacto
      </button>
    </div>

    <div class="buscador">
      <input
        v-model="busqueda"
        type="search"
        placeholder="Buscar por nombre o apellido..."
        aria-label="Buscar contactos por nombre o apellido"
      />
    </div>

    <p v-if="contactosStore.cargando" class="mensaje">
      Cargando contactos...
    </p>

    <p v-else-if="contactosStore.error" class="mensaje error">
      {{ contactosStore.error }}
    </p>

    <div
      v-else-if="contactosStore.contactos.length === 0"
      class="empty-state"
    >
      <h2>Aún no tienes contactos</h2>
      <p>Agrega tu primer contacto para comenzar.</p>
      <button class="btn-new" @click="nuevoContacto">
        Agregar contacto
      </button>
    </div>

    <div v-else-if="contactosFiltrados.length === 0" class="empty-state">
      <h2>No se encontraron contactos</h2>
      <p>Intenta buscar con otro nombre o apellido.</p>
    </div>

    <div v-else class="contactos-grid">
      <ContactoCard
        v-for="contacto in contactosFiltrados"
        :key="contacto.id"
        :contacto="contacto"
        @ver="verContacto"
        @editar="editarContacto"
        @eliminar="eliminarContacto"
      />
    </div>
  </section>
</template>

<style scoped>
.contactos-page {
  max-width: 1100px;
  margin: 0 auto;
  padding: 30px 20px;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
  margin-bottom: 30px;
}

.page-header h1 {
  color: #26334d;
  margin: 0 0 8px;
}

.page-header p {
  color: #8791a6;
  margin: 0;
}

.btn-new {
  background: #3157d5;
  color: white;
  border: none;
  border-radius: 8px;
  padding: 12px 18px;
  cursor: pointer;
  font-weight: bold;
}

.buscador {
  margin-bottom: 25px;
}

.buscador input {
  width: 100%;
  padding: 14px 16px;
  border: 1px solid #dce2ed;
  border-radius: 9px;
  font-size: 15px;
  outline: none;
}

.buscador input:focus {
  border-color: #3157d5;
  box-shadow: 0 0 0 3px rgba(49, 87, 213, 0.12);
}

.contactos-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: 20px;
}

.mensaje {
  text-align: center;
  padding: 30px;
  color: #46516a;
}

.error {
  color: #c62828;
}

.empty-state {
  text-align: center;
  padding: 60px 20px;
  background: white;
  border: 1px solid #e5e9f1;
  border-radius: 14px;
}

.empty-state h2 {
  color: #26334d;
}

.empty-state p {
  color: #8791a6;
  margin-bottom: 20px;
}

@media (max-width: 600px) {
  .page-header {
    flex-direction: column;
    align-items: flex-start;
  }

  .btn-new {
    width: 100%;
  }
}
</style>
