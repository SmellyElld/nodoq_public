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
        <Menu />
        <div class="content-container">
            <RouterView />
        </div>
        <WaveBackground />
    </div>
</template>

<style scoped>
/* Global reset för att ta bort alla standardmarginaler och padding */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Ta bort alla borders och begränsningar */
html, body {
    height: 100%;
    width: 100%;
    overflow: hidden; /* Ändrat från auto till hidden */
    position: fixed; /* Lägg till position fixed */
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
}

.app-container {
    min-height: 100vh;
    width: 100%;
    display: flex;
    flex-direction: column;
    position: absolute; /* Ändrat från relative till absolute */
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    overflow: hidden; /* Ändrat från auto till hidden */
}

.content-container {
    flex: 1;
    width: 100%;
    position: relative;
    padding: 0; /* Ta bort padding */
    margin: 0; /* Ta bort margin */
    overflow-y: auto; /* Tillåt scroll endast i content */
    -webkit-overflow-scrolling: touch; /* Bättre scroll på iOS */
}

/* Ta bort eventuella borders från Router-View */
:deep(router-view) {
    border: none;
    margin: 0;
    padding: 0;
    width: 100%;
    height: 100%;
    overflow: visible;
}
</style>
