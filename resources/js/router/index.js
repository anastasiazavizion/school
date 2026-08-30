import { createRouter, createWebHistory } from 'vue-router';
import Home from '../components/Home.vue';
import Register from '../components/Auth/Register.vue';
import Login from '../components/Auth/Login.vue';
import Teachers from '../components/Teachers/Index.vue';
import Students from '../components/Students/Index.vue';

const routes = [
    { path: '/home', component: Home, name: 'home', meta: { requiresAuth: true } },
    { path: '/register', component: Register, name: 'register', meta: { onlyGuests: true } },
    { path: '/login', component: Login, name: 'login', meta: { onlyGuests: true } },
    { path: '/teachers', component: Teachers, name: 'teachers', meta: { requiresAuth: true } },
    { path: '/students', component: Students, name: 'students', meta: { requiresAuth: true } },
    {path: '/buy', component: () => import('../components/Buy.vue'), name: 'buy', meta: { requiresAuth: false } },


];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach((to) => {
    const isAuthenticated = localStorage.getItem('isLoggedIn') === 'true';

    if (to.meta.requiresAuth && !isAuthenticated) {
        return { name: 'login' };
    }

    if (to.meta.onlyGuests && isAuthenticated) {
        return { name: 'home' };
    }

    // Allow navigation
    return true;
    // or simply: return;
});

export default router;