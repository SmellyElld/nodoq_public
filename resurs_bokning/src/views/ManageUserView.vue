<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();

const users = ref([
  { name: 'Waldemar Nilsson', email: 'waldemar@example.com', apartment: '101' },
  { name: 'Johan Andersson', email: 'johan@example.com', apartment: '202' },
  { name: 'Anders', email: 'anders@example.com', apartment: '303' },
  { name: 'Melissa', email: 'melissa@example.com', apartment: '404' },
  { name: 'Sean', email: 'sean@example.com', apartment: '505' },
  { name: 'Alicia', email: 'alicia@example.com', apartment: '606' }
]);

const resources = ref([
  'Bastu 1', 'Laddare', 'Tvättstuga', 'Bastu 2'
]);

const selectedUser = ref(null);
const searchQuery = ref('');

// Function to update user info
const updateUser = () => {
  if (selectedUser.value && selectedUser.value.name && selectedUser.value.email && selectedUser.value.apartment) {
    const index = users.value.findIndex(user => user.email === selectedUser.value.email);
    if (index !== -1) {
      users.value[index] = { ...selectedUser.value };
    }
  }
};

// Function to delete a user
const deleteUser = () => {
  if (selectedUser.value) {
    const index = users.value.findIndex(user => user.email === selectedUser.value.email);
    if (index !== -1) {
      users.value.splice(index, 1); // Remove user from the list
      selectedUser.value = null; // Deselect user after deletion
    }
  }
};

// Navigate to the Resource Manager page when a resource is clicked
const goToResourceManager = (resource) => {
  router.push({ name: 'ResourceManager', params: { resourceName: resource } });
};

const filteredUsers = computed(() => {
  return users.value.filter(user => 
    user.name.toLowerCase().includes(searchQuery.value.toLowerCase())
  );
});
</script>

<template>
  <div class="admin-container">
    <h1>Admin vy / hantera användare</h1>
    
    <!-- Top Box with Navigation Buttons -->
    <div class="top-box">
      <router-link to="BookingsOversight" class="top-button">Boknings läge</router-link>
    </div>

    <div class="panel-container">
      <!-- Left Panel with User Management -->
      <div class="panel">
        <router-link to="NewUser" class="bottom-button">Lägg till ny</router-link>
        <input v-model="searchQuery" placeholder="Sök användare..." />
        <button v-for="user in filteredUsers" :key="user.email" class="name-button" @click="selectedUser = { ...user }">
          {{ user.name }}
        </button>
      </div>

      <!-- User Info Form for Editing -->
      <div v-if="selectedUser" class="user-info">
        <h3>Redigera användare</h3>
        <label for="userName">Namn</label>
        <input id="userName" v-model="selectedUser.name" type="text" />
        <label for="userEmail">E-post</label>
        <input id="userEmail" v-model="selectedUser.email" type="email" />
        <label for="userApartment">Lägenhet</label>
        <input id="userApartment" v-model="selectedUser.apartment" type="text" />
        <button @click="updateUser">Uppdatera användare</button>
      </div>

      <!-- Right Panel with Resources -->
      <div class="panel">
        <router-link to="NewResource" class="bottom-button">Lägg till ny</router-link>
        <input v-model="searchQuery" placeholder="Sök resurser..." />
        <button v-for="resource in resources" :key="resource" class="name-button" @click="goToResourceManager(resource)">
          {{ resource }}
        </button>
      </div>
    </div>

    <!-- Bottom Box with Action Buttons -->
    <div class="bottom-box">
      <router-link to="AdminFaktura" class="bottom-button">Fakturera</router-link>
      <router-link to="#" class="bottom-button">Återställ lösenord</router-link>
      <router-link to="BookResource" class="bottom-button">Boka resurs</router-link>
      <router-link to="#" class="bottom-button">Avaktivera / Aktivera</router-link>
      <!-- Now it's a button that triggers deleteUser function -->
      <button @click="deleteUser" class="bottom-button">Ta bort</button>
    </div>
  </div>
</template>

<style scoped>
.admin-container {
  padding: 20px;
  background: #f8f9fa;
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

h1 {
  text-align: center;
}

.top-box, .bottom-box {
  display: flex;
  justify-content: space-around;
  gap: 10px;
  margin-bottom: 20px;
  background-color: #e0e0e0;
  padding: 15px 0; /* Justering av padding för tjockare top- och bottenbox */
  border-radius: 8px;
}

.top-box .top-button, .bottom-box .bottom-button {
  padding: 12px 25px; /* Ökad padding för att göra knapparna tjockare */
  background-color: #3b82f6;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  text-align: center;
  text-decoration: none;
  transition: background 0.3s;
}

.top-box .top-button:hover, .bottom-box .bottom-button:hover {
  background-color: #2563eb;
}

.panel-container {
  display: flex;
  justify-content: space-between;
  gap: 20px;
}

.panel, .user-info {
  flex: 1;
  padding: 25px; /* Ökad padding för panelerna */
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.panel {
  max-width: 350px; /* Justering av max bredd för panelen */
}

.user-info {
  flex: 2;
}

button, .name-button {
  display: block;
  margin: 12px 0; /* Lite större avstånd mellan knappar */
  padding: 12px 20px; /* Ökad padding för tjockare knappar */
  background-color: #3b82f6;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  transition: background 0.3s;
}

button:hover, .name-button:hover {
  background-color: #2563eb;
}

input {
  width: 100%;
  padding: 12px 15px; /* Ökad padding för tjockare inputfält */
  margin: 12px 0;
  border: 1px solid #ccc;
  border-radius: 4px;
}

input::placeholder {
  color: #aaa;
}

.name-button {
  background-color: white;
  color: black;
  border: 1px solid #ccc;
}

.name-button:hover {
  background-color: #f1f1f1;
}

</style>
