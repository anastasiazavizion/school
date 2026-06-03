import axios from 'axios';
window.axios = axios;

// This is the "magic" that makes SPA Auth work
window.axios.defaults.withCredentials = true;
window.axios.defaults.withXSRFToken = true; 

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

window.axios.interceptors.response.use(
    response => response,
    error => {
        if (error.response.status === 401) {
            // If the API says we aren't authorized, clear local storage and redirect
            localStorage.removeItem('isLoggedIn');
            window.location.href = '/login';
        }
        return Promise.reject(error);
    }
);