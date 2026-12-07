
import { createRouter, createWebHistory } from 'vue-router'

import Contactos from '../views/Contactos.vue'
import CrearContacto from '../views/CrearContacto.vue'
import EditarContacto from '../views/EditarContacto.vue'
import DetalleContacto from '../views/DetalleContacto.vue'

const routes = [
  {
    path: '/',
    redirect: '/contactos'
  },
  {
    path: '/contactos',
    name: 'contactos',
    component: Contactos
  },
  {
    path: '/contactos/nuevo',
    name: 'crear-contacto',
    component: CrearContacto
  },
  {
    path: '/contactos/:id/editar',
    name: 'editar-contacto',
    component: EditarContacto,
    props: true
  },
  {
    path: '/contactos/:id',
    name: 'detalle-contacto',
    component: DetalleContacto,
    props: true
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router
