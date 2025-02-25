<script setup>
import { ref } from 'vue';

const users = ref([
  'Waldemar Nilsson', 'Johan Andersson', 'Anders', 'Melissa', 'Sean', 'Alicia'
]);

const resources = ref([
  'Bastu 1', 'Laddare', 'Tvättstuga', 'Bastu 2', 'Sean', 'Alicia'
]);

const newUser = ref({
  name: '',
  email: '',
  password: '',
  apartment: ''
});

const addUser = () => {
  console.log('Ny användare:', newUser.value);
};
</script>

<template>
  <div class="admin-container">
    <h1>Admin vy / ny användare</h1>
    <div class="admin-layout">
      <!-- Användare -->
      <div class="user-list">
        <button>Lägg till ny</button>
        <button>Sök</button>
        <button v-for="user in users" :key="user">{{ user }}</button>
      </div>

      <!-- Formulär för ny användare -->
      <div class="user-form">
        <label>Namn</label>
        <input v-model="newUser.name" type="text" />
        <label>E-post</label>
        <input v-model="newUser.email" type="email" />
        <label>Temporärt lösenord</label>
        <input v-model="newUser.password" type="password" />
        <label>Lägenhet</label>
        <input v-model="newUser.apartment" type="text" />
        <button @click="addUser">Lägg till användare</button>
      </div>

      <!-- Resurser -->
      <div class="resource-list">
        <button>Lägg till ny</button>
        <button>Sök</button>
        <button v-for="resource in resources" :key="resource">{{ resource }}</button>
      </div>
    </div>
  </div>
</template>

<style scoped>
.admin-container {
  text-align: center;
}

.admin-layout {
  display: flex;
  justify-content: space-between;
  padding: 20px;
}

.user-list, .resource-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.user-form {
  display: flex;
  flex-direction: column;
  gap: 10px;
  border: 1px solid black;
  padding: 20px;
  max-width: 300px;
}
</style>
