import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import LoginView from '@/views/LoginView.vue'

const appName = 'Nodoq';
const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  //history: createWebHistory('~60914/resursbokning'),
  routes: [
    {
      path: '/home',
      name: 'home',
      component: HomeView,
      meta: { 
        requiresAuth: true, 
        roles: ['user', 'administrator'],
        title: 'Hem',
      },
    },
    {
      path: '/login',
      name: 'login',
      component: LoginView,
      meta: {
        title: 'Inloggning'
      }
    },
    {
      path: '/ChangePass',
      name: 'ChangePass',
      component: () => import('@/views/ChangePassView.vue'),
      meta: { 
        requiresAuth: true, 
        roles: ['user', 'administrator'],
      }
    },
    {
      path: '/kiosk',
      name: 'kiosk',
      component: () => import('@/views/KioskView.vue'),
      meta: { 
        requiresAuth: true,
        roles: ['kiosk'],
        title: 'Kiosk'
      }
    },
    {
      path: '/invoice',
      name: 'invoice',
      component: () => import('@/views/InvoiceView.vue'),
      meta: { 
        requiresAuth: true,
        roles: ['user', 'administrator', 'kiosk'],
      }
    },
    {
      path: '/book',
      name: 'book',
      component: () => import('@/views/BookingView.vue'),
      meta: { 
        requiresAuth: true, 
        roles: ['user', 'administrator'],
        title: 'Booka'
      }
    },
    {
      path: '/admin',
      name: 'admin',
      component: () => import('@/views/AdminView.vue'),
      meta: {
        requiresAuth: true, 
        roles: ['administrator'],
        title: 'Adminpanel'
      }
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
      meta: {
        requiresAuth: true,
        roles: ['administrator'],
        title: 'Boknings översikt'
      }
    },

    {
      path: '/adminDashboard',
      name: 'adminDashboard',
      component: () => import('@/components/AdminDashBoard.vue'),
      meta: {
        requiresAuth: true, 
        roles: ['administrator'],
      }
    },
    {
      path: '/test',
      name: 'test',
      component: () => import('@/views/TestView.vue')
    }
  ],
});

router.beforeEach((to, from, next) => {
  const pageTitle = to.meta.title ? ' | ' + to.meta.title : ''
  document.title = appName + pageTitle;
  next();
});

export default router