<script setup>
import { RouterView } from 'vue-router'
import Menu from './components/MenuComponent.vue' // Importera menyn
</script>

<template>
  <div>
    <!-- Menyn är här -->
    <Menu />

    <!-- Här visas innehållet för olika sidor -->
    <RouterView />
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
