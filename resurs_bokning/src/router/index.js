import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import LoginView from '@/views/LoginView.vue'
import ChangePassView from '@/views/ChangePassView.vue'
import KioskView from '@/views/KioskView.vue'
import InvoiceView from '@/views/InvoiceView.vue'
import BookingsView from '@/views/BookingsView.vue'
import PickResourceView from '@/views/PickResourceView.vue'
import AdminView from '@/views/AdminView.vue' // Uppdaterad import
import BookResourceView from '@/views/BookResourceView.vue'
import AdminFakturaView from '@/views/AdminFakturaView.vue'
import BookingsOversightView from '@/views/BookingsOversightView.vue'
import AdminDashBoard from '@/components/AdminDashBoard.vue'
import ConfirmationExample from '@/views/ConfirmationExample.vue'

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
      path: '/Login',
      name: 'Login',
      component: LoginView,
    },
    {
      path: '/ChangePass',
      name: 'ChangePass',
      component: ChangePassView,
      meta: { requiresAuth: true, roles: ['user', 'administrator'] }
    },
    {
      path: '/KioskView',
      name: 'KioskView',
      component: KioskView,
      meta: { requiresAuth: true, roles: ['kiosk'] }
    },
    {
      path: '/Invoice/:id',
      name: 'Invoice',
      component: InvoiceView,
      meta: { requiresAuth: true, roles: ['user', 'administrator', 'kiosk'] }
    },
   
    {
      path: '/Bookings',
      name: 'Bookings',
      component: BookingsView,
      meta: { requiresAuth: true, roles: ['user', 'administrator'] }
    },
    {
      path: '/PickResource',
      name: 'PickResource',
      component: PickResourceView,
      meta: { requiresAuth: true, roles: ['user', 'administrator'] }
    },
    {
      path: '/Admin',
      name: 'Admin',
      component: AdminView, // Uppdaterad komponent
      meta: { requiresAuth: true, roles: ['administrator'] }
    },
    {
      path: '/BookResource/:id',
      name: 'BookResource',
      component: BookResourceView,
      meta: { requiresAuth: true, roles: ['user', 'administrator'] }
    },
    {
      path: '/AdminFaktura/:id',
      name: 'AdminFaktura',
      component: AdminFakturaView,
      meta: { requiresAuth: true, roles: ['administrator'] }
    },
    {
      path: '/BookingsOversight',  // Removed the ":id" parameter
      name: 'BookingsOversight',
      component: BookingsOversightView,
      // Remove props: true since no param is needed
      meta: { requiresAuth: true, roles: ['administrator'] }
    },

    {
      path: '/AdminDashboard',
      name: 'AdminDashboard',
      component: AdminDashBoard,
      meta: { requiresAuth: true, roles: ['administrator'] }
    },
    {
      path: '/ConfirmationExample',
      name: 'ConfirmationExample',
      component: ConfirmationExample,
    },
    {
      path: '/test',
      name: 'test',
      component: () => import('@/views/TestView.vue')
    }
  ],
})

/*
router.beforeEach((to, from, next) => {
  if (to.matched.some(record => record.meta.requiresAuth)) {
    if (!currentUser.value) {
      next('/login');
    } else if (to.meta.roles && !to.meta.roles.includes(currentUser.role)) {
      next('/login');
    } else {
      next();
    }
  } else {
    next();
  }
});
*/

export default router