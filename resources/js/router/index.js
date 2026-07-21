import { createRouter, createWebHistory } from 'vue-router';
import Home from '../components/Home.vue';
import Register from '../components/Auth/Register.vue';
import Login from '../components/Auth/Login.vue';
import Teachers from '../components/Teachers/Index.vue';

const routes = [
    { path: '/home', component: Home, name: 'home', meta: { requiresAuth: true } },
    { path: '/register', component: Register, name: 'register', meta: { onlyGuests: true } },
    { path: '/login', component: Login, name: 'login', meta: { onlyGuests: true } },
    { path: '/teachers', component: Teachers, name: 'teachers', meta: { requiresAuth: true } },

];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach((to, from, next) => {
    // Check if user is logged in (example using localStorage)
    const isAuthenticated = localStorage.getItem('isLoggedIn') === 'true';

    console.log(isAuthenticated)

    if (to.meta.requiresAuth && !isAuthenticated) {
        // If page requires auth and user isn't logged in, send to login
        next({ name: 'login' });
    } else if (to.meta.onlyGuests && isAuthenticated) {
        // If user is logged in and tries to go to login/register, send home
        next({ name: 'home' });
    } else {
        next();
    }
});


export default router;