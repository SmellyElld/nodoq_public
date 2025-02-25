<template>
  <div class="admin-container">
    <h1>Admin vy / ny resurs</h1>
    <div class="panel-container">
      <!-- Användare -->
      <div class="panel">
        <router-link to="NewUser" class="bottom-button">Lägg till ny</router-link>
        <input type="text" v-model="searchUserQuery" placeholder="Sök användare" />
        <button v-for="user in filteredUsers" :key="user.id" class="name-button">
          {{ user.name }}
        </button>
      </div>

      <!-- Resursformulär -->
      <div class="resource-form">
        <h2>Ny Resurs</h2>
        <div class="form-group">
          <label>Namn</label>
          <input v-model="newResource.name" type="text" />
        </div>
        <div class="form-group">
          <label>Pris</label>
          <input v-model="newResource.price" type="number" />
        </div>
        <div class="form-group">
          <label>Beskrivning</label>
          <input v-model="newResource.description" type="text" />
        </div>
        <div class="form-group">
          <label>Bokningstid</label>
          <input v-model="newResource.bookingTime" type="text" />
        </div>
        <div class="form-group">
          <label>Bokningsintervall</label>
          <select v-model="newResource.interval">
            <option>15</option>
            <option>30</option>
            <option>60</option>
            <option>120</option>
          </select>
        </div>
        <div class="form-group">
          <label>Bokningsgräns</label>
          <input v-model="newResource.limit" type="text" />
        </div>
        <div class="form-group">
          <label>Färgkod</label>
          <input type="color" v-model="newResource.color" />
          <div class="color-box" :style="{ backgroundColor: newResource.color }"></div>
        </div>
        <router-link to="NewResource" class="bottom-button">Lägg till ny</router-link>
      </div>

      <!-- Resurser -->
      <div class="panel">
        <h2>Resurser</h2>
        <input type="text" v-model="searchResourceQuery" placeholder="Sök resurs" />
        <router-link 
          v-for="resource in filteredResources" 
          :key="resource.id" 
          :to="{ name: 'ResourceManager', params: { id: resource.id } }"
          class="name-button"
        >
          {{ resource.name }}
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const users = ref([
  { id: 1, name: 'Eric Häggblom' },
  { id: 2, name: 'Johan Andersson' },
  { id: 3, name: 'Anders' },
  { id: 4, name: 'Matilda' },
  { id: 5, name: 'Sean' },
  { id: 6, name: 'Alicia' }
]);

const resources = ref([
  { id: 1, name: 'Bastu 1' },
  { id: 2, name: 'Laddare' },
  { id: 3, name: 'Tvättstuga' },
  { id: 4, name: 'Bastu 2' }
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

const searchUserQuery = ref('');
const searchResourceQuery = ref('');

const filteredUsers = computed(() => {
  return users.value.filter(user => user.name.toLowerCase().includes(searchUserQuery.value.toLowerCase()));
});

const filteredResources = computed(() => {
  return resources.value.filter(resource => resource.name.toLowerCase().includes(searchResourceQuery.value.toLowerCase()));
});

const addUser = () => alert('Lägger till ny användare');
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
    // Återställ formuläret
    newResource.value = {
      name: '',
      price: '',
      description: '',
      bookingTime: '',
      interval: '15',
      limit: '',
      color: '#ffaa00'
    };
  }
};
</script>

<style scoped>
.name-button {
  display: block;
  background-color: white;
  color: black;
  border: 1px solid #ccc;
  padding: 8px;
  text-align: left;
  width: 100%;
  text-decoration: none;
}

.name-button:hover {
  background-color: #f1f1f1;
}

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

.panel, .resource-form {
  flex: 1;
  padding: 20px;
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  max-width: 300px;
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
  padding: 15px;
  margin: 10px 0;
  border: 1px solid #ccc;
  border-radius: 4px;
  font-size: 16px;
}

input::placeholder {
  color: #aaa;
}

.color-box {
  width: 50px;
  height: 20px;
  border: 1px solid black;
  margin: 5px auto;
}

/* Form grouping for labels and inputs */
.form-group {
  display: flex;
  justify-content: space-between;
  margin-bottom: 20px;
}

.form-group label {
  flex: 1;
  text-align: left;
  padding-right: 10px;
}

.form-group input, .form-group select {
  flex: 2;
}
</style>
