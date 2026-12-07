
<script setup>
import { reactive, ref, watch } from 'vue'

const props = defineProps({
  contacto: {
    type: Object,
    default: null
  },
  cargando: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['guardar', 'cancelar'])

const form = reactive({
  nombre: '',
  apellido: '',
  telefono: '',
  email: '',
  direccion: '',
  notas: ''
})

const foto = ref(null)
const error = ref('')

watch(
  () => props.contacto,
  (contacto) => {
    Object.assign(form, {
      nombre: contacto?.nombre || '',
      apellido: contacto?.apellido || '',
      telefono: contacto?.telefono || '',
      email: contacto?.email || '',
      direccion: contacto?.direccion || '',
      notas: contacto?.notas || ''
    })

    foto.value = null
    error.value = ''
  },
  { immediate: true }
)

function seleccionarFoto(event) {
  const archivo = event.target.files[0]

  if (!archivo) return

  const formatosPermitidos = [
    'image/jpeg',
    'image/png',
    'image/webp'
  ]

  if (!formatosPermitidos.includes(archivo.type)) {
    error.value = 'Solo se permiten imágenes JPG, PNG o WEBP.'
    foto.value = null
    event.target.value = ''
    return
  }

  if (archivo.size > 5 * 1024 * 1024) {
    error.value = 'La fotografía no debe superar los 5 MB.'
    foto.value = null
    event.target.value = ''
    return
  }

  error.value = ''
  foto.value = archivo
}

function enviarFormulario() {
  error.value = ''

  if (!form.nombre.trim()) {
    error.value = 'El nombre es obligatorio.'
    return
  }

  if (!form.telefono.trim()) {
    error.value = 'El teléfono es obligatorio.'
    return
  }

  if (!props.contacto && !foto.value) {
    error.value = 'Debes seleccionar una fotografía para el contacto.'
    return
  }

  if (
    form.email &&
    !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)
  ) {
    error.value = 'Ingresa un correo electrónico válido.'
    return
  }

  emit('guardar', {
    ...form,
    foto: foto.value
  })
}
</script>

<template>
  <form class="contact-form" @submit.prevent="enviarFormulario">
    <div class="form-grid">

      <div class="form-group">
        <label>Nombre *</label>
        <input
          v-model="form.nombre"
          type="text"
          maxlength="100"
          placeholder="Nombre"
          required
        />
      </div>

      <div class="form-group">
        <label>Apellido</label>
        <input
          v-model="form.apellido"
          type="text"
          maxlength="100"
          placeholder="Apellido"
        />
      </div>

      <div class="form-group">
        <label>Teléfono *</label>
        <input
          v-model="form.telefono"
          type="tel"
          maxlength="20"
          placeholder="Número de teléfono"
          required
        />
      </div>

      <div class="form-group">
        <label>Correo electrónico</label>
        <input
          v-model="form.email"
          type="email"
          maxlength="120"
          placeholder="correo@ejemplo.com"
        />
      </div>

      <div class="form-group full-width">
        <label>Dirección</label>
        <input
          v-model="form.direccion"
          type="text"
          maxlength="255"
          placeholder="Dirección del contacto"
        />
      </div>

      <div class="form-group full-width">
        <label>Notas</label>
        <textarea
          v-model="form.notas"
          rows="4"
          placeholder="Información adicional..."
        ></textarea>
      </div>

      <div class="form-group full-width">
        <label>Fotografía {{ contacto ? '(opcional)' : '*' }}</label>
        <input
          type="file"
          accept=".jpg,.jpeg,.png,.webp"
          @change="seleccionarFoto"
        />
        <small>
          Formatos JPG, PNG o WEBP. Máximo 5 MB.
          <span v-if="contacto">Si no seleccionas otra, se conserva la fotografía actual.</span>
        </small>
      </div>

    </div>

    <p v-if="error" class="error-message">
      {{ error }}
    </p>

    <div class="form-actions">
      <button
        type="button"
        class="btn-cancel"
        @click="emit('cancelar')"
      >
        Cancelar
      </button>

      <button
        type="submit"
        class="btn-save"
        :disabled="cargando"
      >
        {{ cargando ? 'Guardando...' : 'Guardar contacto' }}
      </button>
    </div>
  </form>
</template>

<style scoped>
.contact-form {
  background: white;
  padding: 25px;
  border-radius: 14px;
  border: 1px solid #e5e9f1;
}

.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.full-width {
  grid-column: 1 / -1;
}

.form-group label {
  font-weight: bold;
  color: #26334d;
  font-size: 14px;
}

.form-group input,
.form-group textarea {
  width: 100%;
  padding: 12px;
  border: 1px solid #dce2ed;
  border-radius: 8px;
  font-family: inherit;
  font-size: 14px;
}

.form-group input:focus,
.form-group textarea:focus {
  outline: 2px solid #3157d5;
  border-color: transparent;
}

.form-group small {
  color: #8791a6;
}

.form-actions {
  display: flex;
  justify-content: flex-end;
  gap: 12px;
  margin-top: 25px;
}

.btn-save,
.btn-cancel {
  padding: 12px 20px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
}

.btn-save {
  background: #3157d5;
  color: white;
}

.btn-save:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.btn-cancel {
  background: #eef1f7;
  color: #46516a;
}

.error-message {
  color: #c62828;
  font-size: 14px;
}

@media (max-width: 600px) {
  .form-grid {
    grid-template-columns: 1fr;
  }

  .full-width {
    grid-column: auto;
  }
}
</style>
