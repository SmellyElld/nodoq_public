<script setup>
import { useAuthStore } from '@/stores/authStore';
import { ref } from 'vue';
import { RouterLink } from 'vue-router';
import { useRouter } from 'vue-router';

const router = useRouter();

// State för att hålla reda på om menyn är öppen eller stängd
const isMenuOpen = ref(false);

// Hämta inloggad användare från localStorage
const user = JSON.parse(localStorage.getItem('user'));
const userId = user ? user.id : null;

// Funktion för att toggla menyn (öppna/stänga)
const toggleMenu = () => {
  isMenuOpen.value = !isMenuOpen.value;
};

</script>

<template>
  <div>
    <!-- Bakgrund som blir suddig när menyn är aktiv -->
    <div v-if="isMenuOpen" class="menu-overlay" @click="toggleMenu"></div>

    <!-- Menyknapp -->
    <div class="menu-button" @click="toggleMenu" v-if="router.currentRoute.value.fullPath !== '/login'">
      ☰
    </div>

    <!-- Menyn -->
    <div v-if="isMenuOpen" class="menu">
      <ul>
        <li><RouterLink to="/home" @click="toggleMenu">Hem</RouterLink></li>
        <li><RouterLink to="/BookingsOversight" @click="toggleMenu">Bokningar</RouterLink></li>
        <li><RouterLink to="/PickResource" @click="toggleMenu">Resurser</RouterLink></li>
        <li><RouterLink :to="`/Invoice/${userId}`" @click="toggleMenu">Faktura</RouterLink></li>
        <li><button @click="() => {useAuthStore().logout(); toggleMenu()}">Logga ut</button></li>
      </ul>
    </div>
  </div>
</template>

<style scoped>
/* Bakgrund som blir suddig när menyn är aktiv */
.menu-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5); /* Halvtransparent svart */
  backdrop-filter: blur(5px); /* Suddig effekt */
  z-index: 999; /* Ser till att bakgrunden är ovanpå sidan */
}

/* Menyknapp (hamburgermeny) */
.menu-button {
  position: fixed;
  top: 20px;
  left: 20px;
  font-size: 30px;
  cursor: pointer;
  z-index: 1000; /* För att vara ovanpå innehållet */
}

/* Själva menyn */
.menu {
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%); /* Centrerar menyn */
  background-color: #fff;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  z-index: 1001; /* För att vara ovanpå overlayn */
}

.menu ul {
  list-style-type: none;
  padding: 0;
  margin: 0;
}

.menu ul li {
  margin-bottom: 15px;
}

.menu ul li a {
  text-decoration: none;
  color: #333;
  font-size: 18px;
}

.menu ul li a:hover {
  color: #007BFF;
}
</style>