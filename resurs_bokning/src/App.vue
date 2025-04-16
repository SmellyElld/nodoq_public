<script setup>
import { RouterView, useRoute, useRouter } from 'vue-router';
import Menu from './components/MenuComponent.vue'; // Importera menyn
import { watch } from 'vue';
import WaveBackground from './components/WaveBackground.vue'; // Ändra till standardimport

const route = useRoute();
const router = useRouter();

watch(route, () => {
    if (route.fullPath !== '/login') {
        const user = localStorage.getItem('user');
        if (user == null || JSON.parse(user).tokenExp.refresh * 1000 < Date.now()) {
            router.replace('/login');
        }
    }
});
</script>

<template>
    <div class="app-container">
        <!-- Menyn är här -->
        <Menu />

        <!-- Här visas innehållet för olika sidor -->
        <RouterView />

        <WaveBackground />
    </div>
</template>

<style scoped>
/* Stilar för att centrera innehållet och navigeringen om det behövs */
nav {
    margin-top: 60px; /* För att ge plats åt menyn */
}

nav a {
    margin-right: 15px;
    text-decoration: none;
    color: #333;
}

nav a:hover {
    color: #007BFF;
}
</style>
