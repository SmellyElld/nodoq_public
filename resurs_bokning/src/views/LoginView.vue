<script setup>
import { useAuthStore } from '@/stores/authStore';
import { ref } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();
const authStore = useAuthStore();

const email = ref('');
const password = ref('');
const errorMessage = ref('');

function login() {
    authStore.login(email.value, password.value)
        .then((user) => {
            if (user.role === 'administrator') {
                router.push('/AdminDashboard');
            } else if (user.role === 'kiosk') {
                router.push('/KioskView');
            } else {
                router.push('/home');
            }
        })
        .catch((err) => {
            errorMessage.value = err;
        });
};
</script>

<template>
    <div class="login-container">
      <h1>Logga in</h1>
      <form @submit.prevent="login">
        <label for="email">E-post</label>
        <input id="email" v-model="email" type="email" required />
        <label for="password">Lösenord</label>
        <input id="password" v-model="password" type="password" required />
        <button type="submit">Logga in</button>
      </form>
      <p v-if="errorMessage" class="error">{{ errorMessage }}</p>
    </div>
</template>

<style scoped>
.login-container {
    max-width: 400px;
    margin: auto;
    padding: 20px;
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    font-family: Arial, sans-serif;
}

h1 {
    text-align: center;
}

form {
    display: flex;
    flex-direction: column;
}

label {
    margin-top: 10px;
}

input {
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

button {
    margin-top: 20px;
    padding: 10px;
    background-color: #3b82f6;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

button:hover {
    background-color: #2563eb;
}

.error {
    color: red;
    margin-top: 10px;
    text-align: center;
}
</style>