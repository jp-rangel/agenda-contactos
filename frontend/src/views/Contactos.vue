<script setup>
import { onMounted, ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useContactosStore } from '../stores/contactos'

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

function obtenerFoto(contacto) {
  return (
    contacto.foto_url ||
    contacto.foto ||
    contacto.imagen ||
    'https://via.placeholder.com/72x72?text=Sin+Foto'
  )
}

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
      <article
        v-for="contacto in contactosFiltrados"
        :key="contacto.id"
        class="contacto-card"
      >
        <div class="contacto-cuerpo">
          <img
            :src="obtenerFoto(contacto)"
            :alt="`Foto de ${contacto.nombre || 'contacto'}`"
            class="contacto-foto"
          />

          <div class="contacto-info">
            <h2 class="contacto-nombre">
              {{ contacto.nombre }} {{ contacto.apellido }}
            </h2>
            <p class="contacto-dato">
              <strong>Teléfono:</strong> {{ contacto.telefono || 'Sin teléfono' }}
            </p>
            <p class="contacto-dato">
              <strong>Correo:</strong> {{ contacto.email || contacto.correo || 'Sin correo' }}
            </p>
          </div>
        </div>

        <div class="contacto-acciones">
          <button
            type="button"
            class="btn-accion btn-ver"
            @click="verContacto(contacto.id)"
          >
            Ver
          </button>
          <button
            type="button"
            class="btn-accion btn-editar"
            @click="editarContacto(contacto.id)"
          >
            Editar
          </button>
          <button
            type="button"
            class="btn-accion btn-eliminar"
            @click="eliminarContacto(contacto.id)"
          >
            Eliminar
          </button>
        </div>
      </article>
    </div>
  </section>
</template>