<script setup>
import { reactive, ref } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router';

const form = reactive({
    name: '',
    email: '',
    password: '',
    password_confirmation: ''
});
const errors = ref({});

const router = useRouter();

const register = async () => {
    try {
        await axios.get('/sanctum/csrf-cookie');
        await axios.post('/api/register', form);

        localStorage.setItem('isLoggedIn', 'true');


        router.push({name: 'home'});
       } catch (e) {
        if (e.response?.status === 422) errors.value = e.response.data.errors;
    }
};
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full bg-white p-8 rounded-lg shadow-md">
            <h2 class="text-2xl font-bold text-center mb-6">Create Account</h2>
            <form @submit.prevent="register" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input v-model="form.name" type="text" class="w-full border rounded-md p-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input v-model="form.email" type="email" class="w-full border rounded-md p-2">
                    <p v-if="errors.email" class="text-red-500 text-xs">{{ errors.email[0] }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input v-model="form.password" type="password" class="w-full border rounded-md p-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
                    <input v-model="form.password_confirmation" type="password" class="w-full border rounded-md p-2">
                </div>
                <button type="submit" class="w-full py-2 px-4 bg-green-600 text-white rounded-md hover:bg-green-700">Register</button>
            </form>
        </div>
    </div>
</template>