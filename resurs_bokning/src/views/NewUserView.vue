<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router'; // Importera useRouter

const router = useRouter(); // Initiera router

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

const newUser = ref({
  name: '',
  email: '',
  password: '',
  apartment: ''
});

const searchQuery = ref('');

const addUser = () => {
  if (newUser.value.name && newUser.value.email && newUser.value.apartment) {
    users.value.push({
      name: newUser.value.name,
      email: newUser.value.email,
      apartment: newUser.value.apartment
    });
    
    // Töm inputfälten efter tillägg
    newUser.value = { name: '', email: '', password: '', apartment: '' };
  }
};

const filteredUsers = computed(() => {
  return users.value.filter(user => 
    user.name.toLowerCase().includes(searchQuery.value.toLowerCase())
  );
});

// Navigera till "ManageUser" när en användare klickas
const goToManageUser = (userEmail) => {
  router.push({ name: 'ManageUser', params: { email: userEmail } });
};

// Navigera till "ResourceManager" när en resurs klickas
const goToResourceManager = (resourceName) => {
  router.push({ name: 'ResourceManager', params: { resourceName } });
};
</script>

<template>
  <div class="admin-container">
    <h1>Admin vy / ny användare</h1>
    <div class="panel-container">
      
      <!-- Användarlista -->
      <div class="panel">
        <router-link to="NewUser" class="bottom-button">Lägg till ny</router-link>
        <input v-model="searchQuery" placeholder="Sök användare..." />
        <button v-for="user in filteredUsers" :key="user.email" class="name-button" @click="goToManageUser(user.email)">
          {{ user.name }}
        </button>
      </div>

      <!-- Formulär för ny användare -->
      <div class="user-info">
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
      <div class="panel">
        <router-link to="NewResource" class="bottom-button">Lägg till ny</router-link>
        <input v-model="searchQuery" placeholder="Sök resurser..." />
        <button v-for="resource in resources" :key="resource" class="name-button" @click="goToResourceManager(resource)">
          {{ resource }}
        </button>
      </div>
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

.panel-container {
  display: flex;
  justify-content: space-between;
  gap: 20px;
}

.panel, .user-info {
  flex: 1;
  padding: 20px;
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.panel {
  max-width: 300px;
}

.user-info {
  flex: 2;
}

button {
  display: block;
  margin: 10px 0;
  padding: 10px;
  background-color: #3b82f6;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  transition: background 0.3s;
}

button:hover {
  background-color: #2563eb;
}

.name-button {
  background-color: white;
  color: black;
  border: 1px solid #ccc;
}

.name-button:hover {
  background-color: #f1f1f1;
}

input {
  width: 100%;
  padding: 10px;
  margin: 10px 0;
  border: 1px solid #ccc;
  border-radius: 4px;
}

input::placeholder {
  color: #aaa;
}
</style>
