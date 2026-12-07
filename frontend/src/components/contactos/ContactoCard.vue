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
