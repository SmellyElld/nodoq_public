<template>
    <div class="admin-container">
      <h1>Admin vy / hantera resurs</h1>
      <div class="panel-container">
        <!-- Användare -->
        <div class="panel">
          <h2>Användare</h2>
          <button @click="addUser">Lägg till ny</button>
          <input type="text" placeholder="Sök" v-model="searchUser" />
          <ul>
            <li v-for="user in filteredUsers" :key="user.id" @click="selectUser(user)">
              {{ user.name }}
            </li>
          </ul>
        </div>
        
        <!-- Resurser -->
        <div class="panel">
          <h2>Resurser</h2>
          <button @click="addResource">Lägg till ny</button>
          <input type="text" placeholder="Sök" v-model="searchResource" />
          <ul>
            <li v-for="resource in filteredResources" :key="resource.id">
              {{ resource.name }} - {{ resource.price }}€
            </li>
          </ul>
        </div>
        
        <!-- Resursinformation -->
        <div class="resource-info">
          <h2>Detaljer</h2>
          <p><strong>Namn:</strong> {{ selectedResource?.name || 'Ingen vald' }}</p>
          <p><strong>Pris / h:</strong> {{ selectedResource?.price || 'Ingen vald' }}€</p>
          <p><strong>Beskrivning:</strong> {{ selectedResource?.description || 'Ingen vald' }}</p>
          <p><strong>Bokningsintervall:</strong> {{ selectedResource?.interval || 'Ingen vald' }} min</p>
          <p><strong>Bokning per vecka:</strong> {{ selectedResource?.bookingsPerWeek || 'Ingen vald' }}</p>
          <button @click="updateResource">Uppdatera resurs</button>
          <button @click="deleteResource">Ta bort resurs</button>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  import { ref, computed } from 'vue';
  
  const users = ref([
    { id: 1, name: 'Waldemar Nilsson' },
    { id: 2, name: 'Johan' },
    { id: 3, name: 'Anders' },
    { id: 4, name: 'Mailda' },
    { id: 5, name: 'Sean' }
  ]);
  
  const resources = ref([
    { id: 1, name: 'Bastu 1', price: 30, description: 'Beskrivning', interval: 60, bookingsPerWeek: 4 },
    { id: 2, name: 'Tvättstuga', price: 20, description: 'Beskrivning', interval: 120, bookingsPerWeek: 2 },
    { id: 3, name: 'Laddare', price: 10, description: 'Beskrivning', interval: 30, bookingsPerWeek: 1 }
  ]);
  
  const selectedResource = ref(null);
  const searchUser = ref('');
  const searchResource = ref('');
  
  const filteredUsers = computed(() => {
    return users.value.filter(user => user.name.toLowerCase().includes(searchUser.value.toLowerCase()));
  });
  
  const filteredResources = computed(() => {
    return resources.value.filter(resource => resource.name.toLowerCase().includes(searchResource.value.toLowerCase()));
  });
  
  const selectResource = (resource) => {
    selectedResource.value = resource;
  };
  
  const addUser = () => alert('Lägg till användare - Funktion finns ej');
  const addResource = () => alert('Lägg till resurs - Funktion finns ej');
  const updateResource = () => alert('Uppdatera resurs - Funktion finns ej');
  const deleteResource = () => alert('Ta bort resurs - Funktion finns ej');
  </script>
  
  <style scoped>
  .admin-container {
    padding: 20px;
  }
  .panel-container {
    display: flex;
    justify-content: space-between;
  }
  .panel {
    width: 30%;
    padding: 10px;
    border: 1px solid #ccc;
  }
  .resource-info {
    width: 30%;
    padding: 10px;
    border: 1px solid #ccc;
  }
  button {
    display: block;
    margin: 5px 0;
  }
  ul {
    list-style-type: none;
    padding: 0;
  }
  li {
    padding: 5px;
    border-bottom: 1px solid #ccc;
    cursor: pointer;
  }
  li:hover {
    background-color: #f1f1f1;
  }
  input {
    width: 100%;
    padding: 5px;
    margin-bottom: 10px;
  }
  </style>