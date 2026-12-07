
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

<style scoped>
.detalle-page {
  max-width: 850px;
  margin: 0 auto;
  padding: 30px 20px;
}

.btn-back,
.btn-edit {
  border: none;
  border-radius: 8px;
  padding: 12px 18px;
  cursor: pointer;
  font-weight: bold;
}

.btn-back {
  background: #eef1f7;
  color: #46516a;
}

.btn-edit {
  background: #3157d5;
  color: white;
}

.detalle-card {
  margin-top: 25px;
  padding: 30px;
  background: white;
  border: 1px solid #e5e9f1;
  border-radius: 14px;
}

.detalle-header {
  display: flex;
  align-items: center;
  gap: 20px;
  padding-bottom: 25px;
  border-bottom: 1px solid #e5e9f1;
}

.detalle-header h1 {
  color: #26334d;
  margin: 0 0 8px;
}

.detalle-header p {
  color: #8791a6;
  margin: 0;
}

.foto-contacto,
.foto-placeholder {
  width: 110px;
  height: 110px;
  border-radius: 50%;
  object-fit: cover;
}

.foto-placeholder {
  display: flex;
  align-items: center;
  justify-content: center;
  background: #eef1f7;
  color: #8791a6;
  font-size: 13px;
}

.detalle-info {
  display: grid;
  gap: 20px;
  padding: 25px 0;
}

.dato {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.dato strong {
  color: #26334d;
  font-size: 14px;
}

.dato span {
  color: #667085;
  overflow-wrap: anywhere;
}

.detalle-actions {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
}

.mensaje {
  text-align: center;
  padding: 30px;
  color: #46516a;
}

.error {
  color: #c62828;
}

@media (max-width: 600px) {
  .detalle-card {
    padding: 20px;
  }

  .detalle-header {
    flex-direction: column;
    align-items: flex-start;
  }
}
</style>
