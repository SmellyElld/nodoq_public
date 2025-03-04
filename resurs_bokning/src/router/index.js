import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import LoginView from '@/views/LoginView.vue'
import ChangePassView from '@/views/ChangePassView.vue'
import CalenderView from '@/views/CalenderView.vue'
import ConfirmationExample from '@/views/ConfirmationExample.vue'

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
      path: '/CalenderView',
      name: 'CalenderView',
      component: CalenderView,
    },
    {
      path: '/Exemple',
      name: 'Exemple',
      component: ConfirmationExample,
    },
  ],
})

export default router
