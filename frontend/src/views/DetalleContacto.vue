<script setup>
import { onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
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

function volver() {
  router.push('/contactos')
}

function editar() {
  router.push(`/contactos/${id}/editar`)
}
</script>

<template>
  <section class="detalle-page">
    <button class="btn-back" @click="volver">
      ← Volver a contactos
    </button>

    <p v-if="contactosStore.cargando" class="mensaje">
      Cargando información...
    </p>

    <p v-else-if="contactosStore.error" class="mensaje error">
      {{ contactosStore.error }}
    </p>

    <article
      v-else-if="contactosStore.contactoActual"
      class="detalle-card"
    >
      <div class="detalle-header">
        <img
          v-if="contactosStore.contactoActual.foto"
          :src="contactosStore.contactoActual.foto"
          alt="Fotografía del contacto"
          class="foto-contacto"
        />

        <div
          v-else
          class="foto-placeholder"
        >
          Sin foto
        </div>

        <div>
          <h1>
            {{ contactosStore.contactoActual.nombre }}
            {{ contactosStore.contactoActual.apellido }}
          </h1>
          <p>Información del contacto</p>
        </div>
      </div>

      <div class="detalle-info">
        <div class="dato">
          <strong>Teléfono</strong>
          <span>{{ contactosStore.contactoActual.telefono || 'No registrado' }}</span>
        </div>

        <div class="dato">
          <strong>Correo electrónico</strong>
          <span>{{ contactosStore.contactoActual.email || 'No registrado' }}</span>
        </div>

        <div class="dato">
          <strong>Dirección</strong>
          <span>{{ contactosStore.contactoActual.direccion || 'No registrada' }}</span>
        </div>

        <div class="dato">
          <strong>Notas</strong>
          <span>{{ contactosStore.contactoActual.notas || 'Sin notas' }}</span>
        </div>

        <div class="dato">
          <strong>Fecha de creación</strong>
          <span>{{ contactosStore.contactoActual.fecha_creacion || 'No disponible' }}</span>
        </div>
      </div>

      <div class="detalle-actions">
        <button class="btn-edit" @click="editar">
          Editar contacto
        </button>

        <button class="btn-back" @click="volver">
          Regresar
        </button>
      </div>
    </article>
  </section>
</template>
