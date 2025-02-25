<template>
    <div class="admin-container">
      <h1>Admin vy / ny resurs</h1>
      <div class="panel-container">
        <!-- Användare -->
        <div class="panel">
          <h2>Användare</h2>
          <router-link to="ManageUser" class="bottom-button">Lägg till ny användare</router-link>
          <input type="text" v-model="searchUserQuery" placeholder="Sök användare" />
          <button v-for="user in filteredUsers" :key="user.id" class="name-button" @click="goToManageUser(user.id)">
            {{ user.name }}
          </button>
        </div>
  
        <!-- Resursformulär -->
        <div class="resource-form">
          <h2>{{ selectedResourceId ? "Redigera Resurs" : "Ny Resurs" }}</h2>
          <label>Namn</label>
          <input v-model="newResource.name" type="text" />
          <label>Pris</label>
          <input v-model="newResource.price" type="number" />
          <label>Beskrivning</label>
          <input v-model="newResource.description" type="text" />
          <label>Bokningstid</label>
          <input v-model="newResource.bookingTime" type="text" />
          <label>Bokningsintervall</label>
          <select v-model="newResource.interval">
            <option>15</option>
            <option>30</option>
            <option>60</option>
            <option>120</option>
          </select>
          <label>Bokningsgräns</label>
          <input v-model="newResource.limit" type="text" />
          <label>Färgkod</label>
          <input type="color" v-model="newResource.color" />
          <div class="color-box" :style="{ backgroundColor: newResource.color }"></div>
          <button @click="saveResource">
            {{ selectedResourceId ? "Spara ändringar" : "Lägg till resurs" }}
          </button>
        </div>
  
        <!-- Resurser -->
        <div class="panel">
          <h2>Resurser</h2>
          <input type="text" v-model="searchResourceQuery" placeholder="Sök resurs" />
          <button v-for="resource in filteredResources" 
                  :key="resource.id" 
                  class="name-button"
                  @click="editResource(resource)">
            {{ resource.name }}
          </button>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  import { ref, computed } from 'vue';
  import { useRouter } from 'vue-router';
  
  const router = useRouter();
  
  const users = ref([
    { id: 1, name: 'Eric Häggblom' },
    { id: 2, name: 'Johan Andersson' },
    { id: 3, name: 'Anders' },
    { id: 4, name: 'Matilda' },
    { id: 5, name: 'Sean' },
    { id: 6, name: 'Alicia' }
  ]);
  
  const resources = ref([
    { id: 1, name: 'Bastu 1', price: 100, description: "Bastu i källaren", bookingTime: "60 min", interval: "60", limit: "2", color: "#ffaa00" },
    { id: 2, name: 'Laddare', price: 50, description: "Elbilsladdare", bookingTime: "30 min", interval: "30", limit: "1", color: "#ff0000" },
    { id: 3, name: 'Tvättstuga', price: 0, description: "Tvättmaskiner", bookingTime: "120 min", interval: "120", limit: "3", color: "#00ff00" },
    { id: 4, name: 'Bastu 2', price: 120, description: "Nyrenoverad bastu", bookingTime: "90 min", interval: "90", limit: "2", color: "#0000ff" }
  ]);
  
  const newResource = ref({
    name: '',
    price: '',
    description: '',
    bookingTime: '',
    interval: '15',
    limit: '',
    color: '#ffaa00'
  });
  
  const selectedResourceId = ref(null);
  const searchUserQuery = ref('');
  const searchResourceQuery = ref('');
  
  const filteredUsers = computed(() => {
    return users.value.filter(user => user.name.toLowerCase().includes(searchUserQuery.value.toLowerCase()));
  });
  
  const filteredResources = computed(() => {
    return resources.value.filter(resource => resource.name.toLowerCase().includes(searchResourceQuery.value.toLowerCase()));
  });
  
  const addUser = () => alert('Lägger till ny användare');
  
  // Navigera till ManageUser sidan för en specifik användare
  const goToManageUser = (userId) => {
    router.push({ name: 'ManageUser', params: { userId } });
  };
  
  const editResource = (resource) => {
    selectedResourceId.value = resource.id;
    newResource.value = { ...resource }; // Kopierar den valda resursens data till formuläret
  };
  
  const saveResource = () => {
    if (selectedResourceId.value !== null) {
      // Uppdatera existerande resurs
      const index = resources.value.findIndex(r => r.id === selectedResourceId.value);
      if (index !== -1) {
        resources.value[index] = { ...newResource.value };
      }
      selectedResourceId.value = null; // Återställ val
      resetForm(); // Återställ formuläret efter att resursen sparats
    } else {
      // Skapa ny resurs
      addResource();
    }
  };
  
  const addResource = () => {
    if (newResource.value.name.trim()) {
      resources.value.push({
        id: resources.value.length + 1,
        name: newResource.value.name,
        price: newResource.value.price,
        description: newResource.value.description,
        bookingTime: newResource.value.bookingTime,
        interval: newResource.value.interval,
        limit: newResource.value.limit,
        color: newResource.value.color
      });
      resetForm();
    }
  };
  
  const resetForm = () => {
    newResource.value = {
      name: '',
      price: '',
      description: '',
      bookingTime: '',
      interval: '15',
      limit: '',
      color: '#ffaa00'
    };
  };
  </script>
  
  <style scoped>
  .name-button {
    background-color: white;
    color: black;
    border: 1px solid #ccc;
    padding: 8px;
    text-align: left;
    width: 100%;
  }
  
  .name-button:hover {
    background-color: #f1f1f1;
  }
  
  .admin-container {
    text-align: center;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
  }
  
  .panel-container {
    display: flex;
    justify-content: space-between;
    gap: 20px;
  }
  
  .panel, .resource-form {
    flex: 1;
    padding: 20px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    max-width: 250px;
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
  }
  
  button:hover {
    background-color: #2563eb;
  }
  
  input, select {
    width: 100%;
    padding: 10px;
    margin: 5px 0;
    border: 1px solid #ccc;
    border-radius: 4px;
  }
  
  .color-box {
    width: 50px;
    height: 20px;
    border: 1px solid black;
    margin: 5px auto;
  }
  </style>
  