<script setup>
import { useAuthStore } from '@/stores/authStore'
import { useRouter } from 'vue-router'
import ConfirmationDialog from '@/components/ConfirmationDialog.vue';
import { ref } from 'vue';
const router = useRouter()

const kioskDialogOpen = ref(false);

const goToAdminPanel = () => {
  // Logik för att navigera till adminpanelen
  router.push('/admin') // Uppdatera vägen efter behov
}

const goToKioskView = () => {
  useAuthStore().loginKiosk('kiosk@kiosk.kiosk')
    .then(() => {
      kioskDialogOpen.value = false;
      router.push('/kiosk');
    });

  // Logik för att logga ut och byta till kioskvy
// Byter till hemsidan för kiosk-användare
}

const goToUserPage = () => {
  // Logik för att navigera till användarsidan
  router.push('/home') // Uppdatera vägen efter behov
}
</script>

<template>
    <ConfirmationDialog
      :is-open="kioskDialogOpen"
      message="Är du säker att du vill logga in på ett kiosk konto, ditt administrator konto kommer att loggas ut"
      confirm-text="Logga in"
      title="Logga in på kiosk konto"
      confirm-button-class="warning-button"
      @confirm="goToKioskView"
      @cancel="kioskDialogOpen = false"
    />
    <div class="admin-dashboard">
      <h1>Admin Dashboard</h1>
      <div class="button-group">
        <button @click="goToAdminPanel">Admin Panel</button>
        <button @click="() => kioskDialogOpen = true">Kiosk</button>
        <button @click="goToUserPage">Hem</button>
      </div>
    </div>
  </template>
  
  <style scoped>
  .admin-dashboard {
    background-color: white;
    padding: 2rem;
    padding-top: 1rem;
    max-width: 500px;
    margin: 0 auto;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
    font-family: 'Inter', sans-serif;
    color: #333;
    margin-top: 50vh;
    transform: translateY(calc(130%/2 * -1));
  }
  
  .button-group {
    display: flex;
    flex-direction: column;
  }
  
  button {
    margin: 10px 0;
    padding: 10px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }
  
  button:hover {
    background-color: #0056b3;
  }
  </style>