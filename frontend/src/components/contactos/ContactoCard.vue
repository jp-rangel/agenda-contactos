
<script setup>
defineProps({
  contacto: {
    type: Object,
    required: true
  }
})

defineEmits(['ver', 'editar', 'eliminar'])
</script>

<template>
  <article class="contact-card">

    <div class="contact-photo">
      <img
        v-if="contacto.foto"
        :src="contacto.foto"
        :alt="contacto.nombre"
      />

      <div v-else class="photo-placeholder">
        {{ contacto.nombre?.charAt(0)?.toUpperCase() || '?' }}
      </div>
    </div>

    <div class="contact-info">
      <h3>
        {{ contacto.nombre }}
        {{ contacto.apellido }}
      </h3>

      <p>
        <strong>Teléfono:</strong>
        {{ contacto.telefono || 'No registrado' }}
      </p>

      <p>
        <strong>Correo:</strong>
        {{ contacto.email || 'No registrado' }}
      </p>
    </div>

    <div class="contact-actions">
      <button
        class="action-btn view-btn"
        @click="$emit('ver', contacto.id)"
      >
        Ver
      </button>

      <button
        class="action-btn edit-btn"
        @click="$emit('editar', contacto.id)"
      >
        Editar
      </button>

      <button
        class="action-btn delete-btn"
        @click="$emit('eliminar', contacto.id)"
      >
        Eliminar
      </button>
    </div>

  </article>
</template>

<style scoped>
.contact-card {
  background: white;
  border: 1px solid #e5e9f1;
  border-radius: 14px;
  padding: 20px;
  display: flex;
  align-items: center;
  gap: 20px;
  box-shadow: 0 3px 12px rgba(0, 0, 0, 0.04);
}

.contact-photo img,
.photo-placeholder {
  width: 75px;
  height: 75px;
  border-radius: 50%;
  object-fit: cover;
}

.photo-placeholder {
  background: #3157d5;
  color: white;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 28px;
  font-weight: bold;
}

.contact-info {
  flex: 1;
  min-width: 0;
}

.contact-info h3 {
  margin: 0 0 10px;
  color: #172033;
}

.contact-info p {
  margin: 5px 0;
  color: #647089;
  font-size: 14px;
  overflow-wrap: anywhere;
}

.contact-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 7px;
}

.action-btn {
  padding: 9px 12px;
  border: none;
  border-radius: 7px;
  cursor: pointer;
  font-weight: bold;
}

.view-btn {
  background: #e8efff;
  color: #3157d5;
}

.edit-btn {
  background: #fff3d9;
  color: #9b6900;
}

.delete-btn {
  background: #ffe8e8;
  color: #c62828;
}

@media (max-width: 650px) {
  .contact-card {
    flex-direction: column;
    align-items: flex-start;
  }

  .contact-actions {
    width: 100%;
  }
}
</style>
