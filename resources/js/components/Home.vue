<script setup>  

import axios from 'axios';      
const logout = async () => {
    await axios.post('/logout');
    localStorage.removeItem('authenticated'); // Удаляем метку
    router.push('/login');
};

</script>



<template>
    <div>
        <h2>This is the Home Page</h2>

        <button @click="logout" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">Logout</button>
    </div>
</template>