<script setup>
import { useAuthStore } from '@/stores/authStore';
import { useUserStore } from '@/stores/userStore';
import { ref } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();
const authStore = useAuthStore();
const userStore = useUserStore();
const isLogin = ref(true);

const email = ref('');
const password = ref('');
const errorMessage = ref('');
const newPwd = ref(['', '']);

function login() {
    authStore.login(email.value, password.value)
        .then((user) => {
            if (!user.temporaryPassword) {
                if (user.role === 'administrator') {
                    router.push('/adminDashboard');
                } else if (user.role === 'kiosk') {
                    router.push('/kiosk');
                } else {
                    router.push('/home');
                }
            } else {
                isLogin.value = false;
            }
            errorMessage.value = '';
        })
        .catch((err) => {
            errorMessage.value = err;
        });
};

function newPassword() {
    if (newPwd.value[0].trim() == '') {
        errorMessage.value = 'Lösenordet får inte vara tomt';
    }
    if (newPwd.value[0] !== newPwd.value[1]) {
        errorMessage.value = 'Lösenorden är inte samma';
    }
    userStore.setCurrentUserPassword(newPwd.value[0])
        .then(() => {
            isLogin.value = true;
            password.value = '';
        })
        .catch(() => {
            errorMessage.value = 'Kunde inte sätta lösenord';
        });
}
</script>

<template>
    <div class="login-container" v-if="isLogin">
        <h1>Logga in</h1>
        <form @submit.prevent="login" >
            <label for="email">E-post</label>
            <input id="email" v-model="email" type="email" autocomplete="username" required />
            <label for="password">Lösenord</label>
            <input id="password" v-model="password" type="password" autocomplete="current-password" required />
            <button type="submit">Logga in</button>
        </form>
        <p v-if="errorMessage" class="error">{{ errorMessage }}</p>
    </div>
    <div class="new-password-container" v-if="!isLogin">
        <h1>Ange nytt lösenord</h1>    
        <form @submit.prevent="newPassword">
            <label for="password1">Nytt Lösenord</label>
            <input id="password1" v-model="newPwd[0]" type="password" autocomplete="new-password" required>
            <label for="password2">Nytt Lösenord igen</label>
            <input id="password2" v-model="newPwd[1]" type="password" autocomplete="off" required>
            <button type="submit">Bekräfta</button>
        </form>
        <p v-if="errorMessage" class="error">{{ errorMessage }}</p>
    </div>
</template>

<style scoped>
.login-container, .new-password-container{
    max-width: 400px;
    margin: auto;
    margin-top: 50vh;
    transform: translateY(calc(130%/2 * -1));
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