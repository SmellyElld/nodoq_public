<template>
    <div class="admin-container">
      <h1>Admin vy / hantera användare</h1>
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
        
        <!-- Användarinformation -->
        <div class="user-info">
          <h2>Detaljer</h2>
          <p><strong>Namn:</strong> {{ selectedUser?.name || 'Ingen vald' }}</p>
          <p><strong>E-post:</strong> {{ selectedUser?.email || 'Ingen vald' }}</p>
          <p><strong>Lägenhet:</strong> {{ selectedUser?.apartment || 'Ingen vald' }}</p>
          <button @click="updateUser">Uppdatera användare</button>
          <button @click="resetPassword">Återställ lösenord</button>
          <button @click="toggleActive">Avaktivera/aktivera</button>
          <button @click="deleteUser">Ta bort</button>
        </div>
        
        <!-- Resurser -->
        <div class="panel">
          <h2>Resurser</h2>
          <button @click="addResource">Lägg till ny</button>
          <input type="text" placeholder="Sök" v-model="searchResource" />
          <ul>
            <li v-for="resource in filteredResources" :key="resource.id">
              {{ resource.name }}
            </li>
          </ul>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  import { ref, computed } from 'vue';
  
  const users = ref([
    { id: 1, name: 'Waldemar Nilsson', email: 'Waldemar@Waldemar.mail', apartment: 'Lägenhet 1' },
    { id: 2, name: 'Johan Andersson', email: 'johan@mail.mail', apartment: 'Lägenhet 2' },
    { id: 3, name: 'Melissa', email: 'melissa@mail.mail', apartment: 'Lägenhet 3' }
  ]);
  
  const resources = ref([
    { id: 1, name: 'Bastu 1' },
    { id: 2, name: 'Tvättstuga' },
    { id: 3, name: 'Laddare' }
  ]);
  
  const selectedUser = ref(null);
  const searchUser = ref('');
  const searchResource = ref('');
  
  const filteredUsers = computed(() => {
    return users.value.filter(user => user.name.toLowerCase().includes(searchUser.value.toLowerCase()));
  });
  
  const filteredResources = computed(() => {
    return resources.value.filter(resource => resource.name.toLowerCase().includes(searchResource.value.toLowerCase()));
  });
  
  const selectUser = (user) => {
    selectedUser.value = user;
  };
  
  const addUser = () => alert('Lägg till användare - Funktion finns ej');
  const updateUser = () => alert('Uppdatera användare - Funktion finns ej');
  const resetPassword = () => alert('Återställ lösenord - Funktion finns ej');
  const toggleActive = () => alert('Aktivera/avaktivera användare - Funktion finns ej');
  const deleteUser = () => alert('Ta bort användare - Funktion finns ej');
  const addResource = () => alert('Lägg till resurs - Funktion finns ej');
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
  .user-info {
    width: 30%;
    padding: 10px;
    border: 1px solid #ccc;
  }
  button {
    display: block;
    margin: 5px 0;
  }
  </style>
  