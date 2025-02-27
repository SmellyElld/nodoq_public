<template>
    <div class="admin-dashboard">
      <h1>Admin Dashboard</h1>
      <div class="button-group">
        <button @click="goToAdminPanel">Admin Panel</button>
        <button @click="goToKioskView">Kiosk View</button>
        <button @click="goToUserPage">User Page</button>
      </div>
    </div>
  </template>
  
  <script setup>
  import { useRouter } from 'vue-router'
  const router = useRouter()
  
  const goToAdminPanel = () => {
    // Logik för att navigera till adminpanelen
    router.push('/ManageUser') // Uppdatera vägen efter behov
  }
  
  const goToKioskView = () => {
    // Logik för att logga ut och byta till kioskvy
    console.log('Loggar ut från admin och byter till kioskvy...') // Logga till konsolen
    localStorage.removeItem('user'); // Ta bort nuvarande användare från localStorage
    localStorage.setItem('user', JSON.stringify({
      name: 'Kiosk Användare', 
      email: 'kiosk@example.com', 
      password: 'kioskpassword', 
      role: 'kiosk'
    })); // Sätt kiosk-användardata i localStorage
    router.push('/KioskView'); // Byter till hemsidan för kiosk-användare
  }
  
  const goToUserPage = () => {
    // Logik för att navigera till användarsidan
    router.push('/home') // Uppdatera vägen efter behov
  }
  </script>
  
  <style scoped>
  .admin-dashboard {
    padding: 20px;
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