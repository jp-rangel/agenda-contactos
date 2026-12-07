const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp']
const MAX_BYTES = 5 * 1024 * 1024

export function validateImageFile(file) {
  if (!file) return { valid: true }
  if (!ALLOWED_TYPES.includes(file.type)) {
    return { valid: false, message: 'Solo se permiten imágenes JPG, PNG o WEBP.' }
  }
  if (file.size > MAX_BYTES) {
    return { valid: false, message: 'La imagen no debe superar los 5 MB.' }
  }
  return { valid: true }
}