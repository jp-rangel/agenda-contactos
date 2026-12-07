import { createRouter, createWebHashHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

import Login from '../views/Login.vue'
import Registro from '../views/Registro.vue'
import Perfil from '../views/Perfil.vue'
import Contactos from '../views/Contactos.vue'
import CrearContacto from '../views/CrearContacto.vue'
import EditarContacto from '../views/EditarContacto.vue'
import DetalleContacto from '../views/DetalleContacto.vue'

const routes = [
  {
    path: '/',
    redirect: '/login'
  },
  {
    path: '/login',
    name: 'login',
    component: Login,
    meta: { guestOnly: true }
  },
  {
    path: '/registro',
    name: 'registro',
    component: Registro,
    meta: { guestOnly: true }
  },
  {
    path: '/perfil',
    name: 'perfil',
    component: Perfil,
    meta: { requiresAuth: true }
  },
  {
    path: '/contactos',
    name: 'contactos',
    component: Contactos,
    meta: { requiresAuth: true }
  },
  {
    path: '/contactos/nuevo',
    name: 'crear-contacto',
    component: CrearContacto,
    meta: { requiresAuth: true }
  },
  {
    path: '/contactos/:id/editar',
    name: 'editar-contacto',
    component: EditarContacto,
    props: true,
    meta: { requiresAuth: true }
  },
  {
    path: '/contactos/:id',
    name: 'detalle-contacto',
    component: DetalleContacto,
    props: true,
    meta: { requiresAuth: true }
  }
]

const router = createRouter({
  history: createWebHashHistory(),
  routes
})

router.beforeEach((to) => {
  const auth = useAuthStore()
  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    return { name: 'login' }
  }
  if (to.meta.guestOnly && auth.isAuthenticated) {
    return { name: 'contactos' }
  }
  return true
})

export default router