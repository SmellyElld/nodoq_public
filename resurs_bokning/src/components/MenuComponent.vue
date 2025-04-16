<script setup>
import { useAuthStore } from '@/stores/authStore';
import { ref } from 'vue';
import { RouterLink } from 'vue-router';
import { useRouter } from 'vue-router';
import InvoiceComponent from '@/components/InvoiceComponent.vue';

const router = useRouter();

// State för att hålla reda på om menyn är öppen eller stängd
const isMenuOpen = ref(false);

// State for invoice modal
const showInvoiceModal = ref(false);

// Hämta inloggad användare från localStorage
const user = JSON.parse(localStorage.getItem('user'));
const userId = user ? user.id : null;

// Funktion för att toggla menyn (öppna/stänga)
const toggleMenu = () => {
  isMenuOpen.value = !isMenuOpen.value;
};

// Open the invoice modal
const openInvoiceModal = () => {
  showInvoiceModal.value = true;
  toggleMenu(); // Close the menu
};

// Close the invoice modal
const closeInvoiceModal = () => {
  showInvoiceModal.value = false;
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
        <li><button @click="openInvoiceModal">Faktura</button></li>
        <li><button @click="() => {useAuthStore().logout(); toggleMenu()}">Logga ut</button></li>
      </ul>
    </div>

    <!-- Invoice Modal -->
    <div v-if="showInvoiceModal" class="modal-overlay">
      <div class="modal-content mobile-invoice">
        <button class="close-button" @click="closeInvoiceModal">Stäng</button>
        <InvoiceComponent :userId="userId" :hidePrintButton="true" />
      </div>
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

.menu ul li a,
.menu ul li button {
  text-decoration: none;
  color: #333;
  font-size: 18px;
  background: none;
  border: none;
  cursor: pointer;
}

.menu ul li a:hover,
.menu ul li button:hover {
  color: #007BFF;
}

/* Modal styles */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal-content {
  background: white;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  width: 80%;
  max-width: 800px;
  position: relative;
}

/* Mobile-specific styling for the invoice */
.mobile-invoice {
  width: 100%;
  height: 100%;
  max-width: none;
  max-height: none;
  border-radius: 0;
  padding: 10px;
  overflow-y: auto;
}

.close-button {
  position: absolute;
  top: 10px;
  right: 10px;
  background: #ff4d4d;
  color: white;
  border: none;
  border-radius: 4px;
  padding: 5px 10px;
  cursor: pointer;
}

.close-button:hover {
  background: #e60000;
}
</style>