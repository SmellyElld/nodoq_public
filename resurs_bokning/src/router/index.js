import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import LoginView from '@/views/LoginView.vue'
import ChangePassView from '@/views/ChangePassView.vue'
import KioskView from '@/views/KioskView.vue'
import InvoiceView from '@/views/InvoiceView.vue'
import ManageUserView from '@/views/ManageUserView.vue'
import NewUserView from '@/views/NewUserView.vue'
import BookingsView from '@/views/BookingsView.vue'
import PickResourceView from '@/views/PickResourceView.vue'
import ResourceManagerView from '@/views/ResourceManagerView.vue'
import BookResourceView from '@/views/BookResourceView.vue'
import AdminFakturaView from '@/views/AdminFakturaView.vue'
import BookingsOversightView from '@/views/BookingsOversightView.vue'
import NewResourceView from '@/views/NewResourceView.vue'


const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: HomeView,
    },
    {
      path: '/Login',
      name: 'Login',
      component: LoginView,
    },
    {
      path: '/ChangePass',
      name: 'ChangePass',
      component: ChangePassView,
    },
    {
      path: '/KioskView',
      name: 'KioskView',
      component: KioskView,
    },
    {
      path: '/Invoice',
      name: 'Invoice',
      component: InvoiceView,
    },
    {
      path: '/ManageUser',
      name: 'ManageUser',
      component: ManageUserView,
    },
    {
      path: '/NewUser',
      name: 'NewUser',
      component: NewUserView,
    },
    {
      path: '/Bookings',
      name: 'Bookings',
      component: BookingsView,
    },
    {
      path: '/PickResource',
      name: 'PirckResource',
      component: PickResourceView,
    },
    {
      path: '/ResourceManager',
      name: 'ResourceManager',
      component: ResourceManagerView,
    },
    {
      path: '/BookResource/:id',
      name: 'BookResource',
      component: BookResourceView,
    },
    {
      path: '/AdminFaktura/:id',
      name: 'AdminFaktura',
      component: AdminFakturaView,
    },
    {
      path: '/BookingsOversight/:id',
      name: 'BookingsOversight',
      component: BookingsOversightView,
      props: true // Skickar parametern som prop till komponenten
    },
    {
      path: '/NewResource',
      name: 'NewResource',
      component: NewResourceView,
    },

 
  ],
})

export default router
