<script setup>
import { useAuthStore } from '@/stores/authStore';
import { ref, watch } from 'vue';
import { RouterLink } from 'vue-router';
import { useRouter } from 'vue-router';
import InvoiceComponent from '@/components/InvoiceComponent.vue';
import ConfirmationDialog from './ConfirmationDialog.vue';
import { useUserStore } from '@/stores/userStore';

const router = useRouter();

const isMenuOpen = ref(false);
const showInvoiceModal = ref(false);
const isLogoutDialogOpen = ref(false);

// Hämta inloggad användare från localStorage
const user = useUserStore().getCurrentUser();
const userId = user?.id;

watch(isMenuOpen, () => {
  user.value = JSON.parse(localStorage.getItem('user'));
})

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
  <div class="menu-container">
    <!-- Bakgrund som blir suddig när menyn är aktiv -->
    <div v-if="isMenuOpen" class="menu-overlay" @click="toggleMenu"></div>

    <!-- Menyknapp -->
    <div class="menu-button" @click="toggleMenu" v-if="router.currentRoute.value.meta.hasMenu" :class="{open: isMenuOpen}">
      <div></div>
      <div></div>
      <div></div>
    </div>

    <!-- Menyn -->
    <div class="menu" :class="{open: isMenuOpen}">
      <ul>
        <li v-if="user?.role == 'administrator'"><RouterLink to="/adminDashBoard" @click="toggleMenu">Admin meny</RouterLink></li>
        <li v-if="user?.role == 'administrator'"><RouterLink to="/admin" @click="toggleMenu">Admin panel</RouterLink></li>
        <li><RouterLink to="/home" @click="toggleMenu">Hem</RouterLink></li>
        <li><RouterLink to="/BookingsOversight" @click="toggleMenu">Bokningar</RouterLink></li>
        <li><RouterLink to="/PickResource" @click="toggleMenu">Resurser</RouterLink></li>
        <li><RouterLink to="" @click="openInvoiceModal">Faktura</RouterLink></li>
        <li><RouterLink to="/changePassword" @click="toggleMenu">Byt lösenord</RouterLink></li>
        <li><button @click="isLogoutDialogOpen = true">Logga ut</button></li>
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

  <ConfirmationDialog 
    title="Logga ut?"
    message="Är du säker att du vill logga ut?"
    confirm-text="Logga ut"
    :isOpen="isLogoutDialogOpen"
    @confirm="() => {useAuthStore().logout(); toggleMenu(); isLogoutDialogOpen = false}"
    @cancel="isLogoutDialogOpen = false"
  />
</template>

<style scoped>
.menu-container {
  z-index: 1000;
}
/* Bakgrund som blir suddig när menyn är aktiv */
.menu-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5); /* Halvtransparent svart */
  backdrop-filter: blur(5px); /* Suddig effekt */
  z-index: 1000; /* Ser till att bakgrunden är ovanpå sidan */
}

/* Menyknapp (hamburgermeny) */
.menu-button {
  padding: 0.4rem 1rem 1rem 0.4rem;
  background-color: white;
  border-radius: 0 0 100% 0;
  position: fixed;
  width: 3rem;
  aspect-ratio: 1/1;
  font-size: 30px;
  cursor: pointer;
  z-index: 1000; /* För att vara ovanpå innehållet */
  box-shadow: 2px 2px 5px rgba(128, 128, 128, 0.226);
}
.menu-button div {
  background-color: black;
  border-radius: 0.2rem;
  width: 100%;
  height: 20%;
  transition: all 0.4s ease;
}
.menu-button div:nth-child(2) {
  margin-top: 0.3rem;
  margin-bottom: 0.3rem;
}

.menu-button.open div:nth-child(1) {
  transform-origin: center;
  transform: translateY(calc(100% + 0.3rem)) rotate(45deg);
}
.menu-button.open div:nth-child(2) {
  opacity: 0;
}
.menu-button.open div:nth-child(3) {
  transform-origin: center;
  transform: translateY(calc((100% + 0.3rem) * -1)) rotate(-45deg);
}


/* Själva menyn */
.menu {
  position: fixed;
  top: 15%;
  right: 150%;
  width: 50%;
  height: 60%;
  min-height: fit-content;
  max-width: 25rem;
  min-width: fit-content;
  transform: translateX(50%); /* Centrerar menyn */
  background-color: #fff;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  z-index: 1000; /* För att vara ovanpå overlayn */
  transition: all 1s cubic-bezier(0.19, 1, 0.22, 1);
}

.menu.open {
  right: 50%;
}


.menu ul {
  display: flex;
  height: 100%;
  flex-direction: column;
  align-items: center;
  list-style-type: none;
  padding: 0;
  margin: 0;
}

.menu ul li {
  margin-bottom: 2rem;
}
.menu ul li:last-child {
  margin-top: auto;
  margin-bottom: 0.5rem;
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