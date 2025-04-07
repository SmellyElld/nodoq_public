import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import LoginView from '@/views/LoginView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  //history: createWebHistory('~60914/resursbokning'),
  routes: [
    {
      path: '/home',
      name: 'home',
      component: HomeView,
      meta: { requiresAuth: true, roles: ['user', 'administrator'] }
    },
    {
      path: '/login',
      name: 'login',
      component: LoginView,
    },
    {
      path: '/ChangePass',
      name: 'ChangePass',
      component: () => import('@/views/ChangePassView.vue'),
      meta: { requiresAuth: true, roles: ['user', 'administrator'] }
    },
    {
      path: '/kiosk',
      name: 'kiosk',
      component: () => import('@/views/KioskView.vue'),
      meta: { requiresAuth: true, roles: ['kiosk'] }
    },
    {
      path: '/invoice',
      name: 'invoice',
      component: () => import('@/views/InvoiceView.vue'),
      meta: { requiresAuth: true, roles: ['user', 'administrator', 'kiosk'] }
    },
    {
      path: '/book',
      name: 'book',
      component: () => import('@/views/BookingView.vue'),
      meta: { requiresAuth: true, roles: ['user', 'administrator'] }
    },
    {
      path: '/admin',
      name: 'admin',
      component: () => import('@/views/AdminView.vue'),
      meta: { requiresAuth: true, roles: ['administrator'] }
    },
    {
      path: '/adminFaktura/:id',
      name: 'adminFaktura',
      component: () => import('@/views/AdminFakturaView.vue'),
      meta: { requiresAuth: true, roles: ['administrator'] }
    },
    {
      path: '/bookingsOversight',
      name: 'bookingsOversight',
      component: () => import('@/views/BookingsOversightView.vue'),
      meta: { requiresAuth: true, roles: ['administrator'] }
    },

    {
      path: '/adminDashboard',
      name: 'adminDashboard',
      component: () => import('@/components/AdminDashBoard.vue'),
      meta: { requiresAuth: true, roles: ['administrator'] }
    },
    {
      path: '/test',
      name: 'test',
      component: () => import('@/views/TestView.vue')
    }
  ],
})

export default router