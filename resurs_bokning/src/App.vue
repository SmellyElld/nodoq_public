<script setup>
import { RouterLink, RouterView } from 'vue-router'

</script>

<template>
      <nav>
        <RouterLink to="/">Home</RouterLink>
        <RouterLink to="/Login">Login</RouterLink>
        <RouterLink to="/ChangePass">Change Password</RouterLink>
        <RouterLink to="/Exemple">test</RouterLink>
      </nav>
  <RouterView />
</template>

<style scoped>

</style>
