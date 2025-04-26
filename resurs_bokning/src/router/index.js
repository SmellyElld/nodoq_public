import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import LoginView from '@/views/LoginView.vue'

const appName = 'Nodoq';
const router = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    //history: createWebHistory('~60914/resursbokning'),
    routes: [
        {
            path: '/:pathMatch(.*)*',
            redirect: '/home',
        },
        {
            path: '/home',
            name: 'home',
            component: HomeView,
            meta: { 
                requiresAuth: true, 
                roles: ['user', 'administrator'],
                title: 'Hem',
                hasMenu: true,
            },
        },
        {
            path: '/login',
            name: 'login',
            component: LoginView,
            meta: {
                requiresAuth: false,
                title: 'Inloggning',
                hasMenu: false,
            }
        },
        {
            path: '/kiosk',
            name: 'kiosk',
            component: () => import('@/views/KioskView.vue'),
            meta: { 
                requiresAuth: true,
                roles: ['kiosk'],
                title: 'Kiosk',
                hasMenu: false,
            }
        },
        {
            path: '/invoice',
            name: 'invoice',
            component: () => import('@/views/InvoiceView.vue'),
            meta: { 
                requiresAuth: true,
                roles: ['user', 'administrator'],
                hasMenu: true,
            }
        },
        {
            path: '/book',
            name: 'book',
            component: () => import('@/views/BookingView.vue'),
            meta: { 
                requiresAuth: true, 
                roles: ['user', 'administrator'],
                title: 'Boka',
                hasMenu: true,
            }
        },
        {
            path: '/changePassword',
            name: 'changePassword',
            component: () => import('@/views/NewPassword.vue'),
            meta: {
                requiresAuth: true, 
                roles: ['user', 'administrator'],
                title: 'Byt lösenord',
                hasMenu: true,
            }
        },
        {
            path: '/admin',
            name: 'admin',
            component: () => import('@/views/AdminView.vue'),
            meta: {
                requiresAuth: true, 
                roles: ['administrator'],
                title: 'Adminpanel',
                hasMenu: true,
            }
        },
        {
            path: '/bookingsOversight',
            name: 'bookingsOversight',
            component: () => import('@/views/BookingsOversightView.vue'),
            meta: {
                requiresAuth: true,
                roles: ['administrator'],
                title: 'Boknings översikt',
                hasMenu: true,
            }
        },

        {
            path: '/adminDashboard',
            name: 'adminDashboard',
            component: () => import('@/views/AdminDashBoard.vue'),
            meta: {
                requiresAuth: true, 
                roles: ['administrator'],
                hasMenu: true,
            }
        },
        {
            path: '/test',
            name: 'test',
            component: () => import('@/views/TestView.vue'),
            meta: {
                requiresAuth: true, 
                roles: ['administrator'],
                hasMenu: true,
            }
        }
    ],
});

router.beforeEach((to, from, next) => {
    const user = JSON.parse(localStorage.getItem('user'));

    if (to.meta.requiresAuth) {
        //Check if use is authenticated
        if (user == null || user.tokenExp.refresh*1000 < Date.now()) {
            next('/login');
            return;
        }
        //Check if user has priviliges to access view
        if (to.meta?.roles && !to.meta.roles.includes(user.role)) {
            next(false);
            return;
        }
    }

    //handle page title
    const pageTitle = to.meta.title ? ' | ' + to.meta.title : ''
    document.title = appName + pageTitle;
    next();

    });

export default router