<template>
    <div class="admin-container">
      <h1>Admin vy / Redigera resurs</h1>
      <div class="panel-container">
        <!-- Användare -->
        <div class="panel">
          <h2>Användare</h2>
          <!-- Lägg till ny användare länk -->
          <router-link to="NewUser" class="bottom-button">Lägg till ny</router-link>
          
          <input type="text" v-model="searchUserQuery" placeholder="Sök användare" />
          <button 
            v-for="user in filteredUsers" 
            :key="user.id" 
            class="name-button"
            @click="goToManageUser(user.id)">
            {{ user.name }}
          </button>
        </div>
  
        <!-- Resursformulär -->
        <div class="resource-form" v-if="selectedResourceId">
          <h2>Redigera Resurs</h2>
          <div class="form-group">
            <label for="name">Namn</label>
            <input id="name" v-model="newResource.name" type="text" />
          </div>
          <div class="form-group">
            <label for="price">Pris</label>
            <input id="price" v-model="newResource.price" type="number" />
          </div>
          <div class="form-group">
            <label for="description">Beskrivning</label>
            <input id="description" v-model="newResource.description" type="text" />
          </div>
          <div class="form-group">
            <label for="bookingTime">Bokningstid</label>
            <input id="bookingTime" v-model="newResource.bookingTime" type="text" />
          </div>
          <div class="form-group">
            <label for="interval">Bokningsintervall</label>
            <select id="interval" v-model="newResource.interval">
              <option>15</option>
              <option>30</option>
              <option>60</option>
              <option>120</option>
            </select>
          </div>
          <div class="form-group">
            <label for="limit">Bokningsgräns</label>
            <input id="limit" v-model="newResource.limit" type="text" />
          </div>
          <div class="form-group">
            <label for="color">Färgkod</label>
            <input id="color" type="color" v-model="newResource.color" />
            <div class="color-box" :style="{ backgroundColor: newResource.color }"></div>
          </div>
          <button @click="saveResource">Spara ändringar</button>
        </div>
  
        <!-- Resurser -->
        <div class="panel">
          <h2>Resurser</h2>
          <router-link to="NewResource" class="bottom-button">Lägg till ny</router-link>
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
  
  const newResource = ref(null);
  const selectedResourceId = ref(null);
  const searchUserQuery = ref('');
  const searchResourceQuery = ref('');
  
  const filteredUsers = computed(() => {
    return users.value.filter(user => user.name.toLowerCase().includes(searchUserQuery.value.toLowerCase()));
  });
  
  const filteredResources = computed(() => {
    return resources.value.filter(resource => resource.name.toLowerCase().includes(searchResourceQuery.value.toLowerCase()));
  });
  
  const editResource = (resource) => {
    selectedResourceId.value = resource.id;
    newResource.value = { ...resource }; // Kopierar den valda resursens data till formuläret
  };
  
  const saveResource = () => {
    if (selectedResourceId.value !== null) {
      const index = resources.value.findIndex(r => r.id === selectedResourceId.value);
      if (index !== -1) {
        resources.value[index] = { ...newResource.value };
      }
    }
  };
  
  // Function to navigate to the user management page
  const goToManageUser = (userId) => {
    router.push({ name: 'ManageUser', params: { userId } });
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
  
  /* New styles for side-by-side form layout */
  .form-group {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
  }
  
  .form-group label {
    flex: 1;
    text-align: left;
    padding-right: 10px;
  }
  
  .form-group input,
  .form-group select {
    flex: 2;
  }
  

  </style>
  