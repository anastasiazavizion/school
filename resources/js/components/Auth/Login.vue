<script setup>
import { reactive, ref } from 'vue';
import axios from 'axios';

const form = reactive({ email: '', password: '' });
const errors = ref({});

const login = async () => {
    try {
        // 1. Initialize CSRF protection
        await axios.get('/sanctum/csrf-cookie');
        // 2. Perform Login
        await axios.post('/api/login', form);
        localStorage.setItem('isLoggedIn', 'true');
        window.location.href = '/home';
    } catch (e) {
        if (e.response?.status === 422) errors.value = e.response.data.errors;
    }
};
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full bg-white p-8 rounded-lg shadow-md">
            <h2 class="text-2xl font-bold text-center mb-6">Login</h2>
            <form @submit.prevent="login" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input v-model="form.email" type="email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 border">
                    <p v-if="errors.email" class="text-red-500 text-xs mt-1">{{ errors.email[0] }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input v-model="form.password" type="password" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 border">
                </div>
                <button type="submit" class="w-full py-2 px-4 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Sign In</button>
            </form>
        </div>
    </div>
</template>