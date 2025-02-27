<template>
    <div class="admin-container">
      <h1>Admin vy / ny resurs</h1>
      <div class="panel-container">
        <!-- Användare -->
        <div class="panel">
          <h2>Användare</h2>
          <router-link to="ManageUser" class="bottom-button">Lägg till ny användare</router-link>
  
          <button @click="toggleSortOrderUsers" class="sort-button">
            Sortera användare: {{ sortAscendingUsers ? 'A-Ö' : 'Ö-A' }}
          </button>
  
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
          
          <label>Bokningstid (HH:MM:SS)</label>
          <input 
            v-model="newResource.bookingTime" 
            type="text" 
            placeholder="HH:MM:SS" 
            @input="updateBookingTime" 
            @keydown="preventInvalidInput" 
          />
          <span v-if="bookingTimeError" class="error">{{ bookingTimeError }}</span>
  
          <label>Bokningsintervall</label>
          <select v-model="newResource.interval" :disabled="!availableIntervals.length">
            <option v-for="option in availableIntervals" :key="option" :value="option">{{ option }} min</option>
          </select>
          
          <label>Bokningsgräns</label>
          <input v-model="newResource.limit" type="text" />
          
          <label>Färgkod</label>
          <input type="color" v-model="newResource.color" />
          <div class="color-box" :style="{ backgroundColor: newResource.color }"></div>
          
          <button @click="saveResource">
            {{ selectedResourceId ? "Spara ändringar" : "Lägg till resurs" }}
          </button>
          <button v-if="selectedResourceId" @click="deleteResource">
            Ta bort
          </button>
        </div>
  
        <!-- Resurser -->
        <div class="panel">
          <h2>Resurser</h2>
          <router-link to="ResourceManager" class="bottom-button">Lägg till ny resurs</router-link>
  
          <button @click="toggleSortOrderResources" class="sort-button">
            Sortera resurser: {{ sortAscendingResources ? 'A-Ö' : 'Ö-A' }}
          </button>
  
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
    { id: 1, name: 'Bastu 1', price: 100, description: "Bastu i källaren", bookingTime: "00:60:00", interval: "60", limit: "2", color: "#ffaa00" },
    { id: 2, name: 'Laddare', price: 50, description: "Elbilsladdare", bookingTime: "00:30:00", interval: "30", limit: "1", color: "#ff0000" },
    { id: 3, name: 'Tvättstuga', price: 0, description: "Tvättmaskiner", bookingTime: "02:00:00", interval: "120", limit: "3", color: "#00ff00" },
    { id: 4, name: 'Bastu 2', price: 120, description: "Nyrenoverad bastu", bookingTime: "01:30:00", interval: "90", limit: "2", color: "#0000ff" }
  ]);
  
  const newResource = ref({
    name: '',
    price: '',
    description: '',
    bookingTime: '00:30:00', // Standardvärde
    interval: '15',
    limit: '',
    color: '#ffaa00'
  });
  
  const selectedResourceId = ref(null);
  const searchUserQuery = ref('');
  const searchResourceQuery = ref('');
  
  const sortAscendingUsers = ref(true);
  const sortAscendingResources = ref(true);
  
  // Felmeddelande för bokningstid
  const bookingTimeError = ref('');
  const availableIntervals = ref([]);
  
  // Funktion för att toggla sorteringsriktningen för användare
  const toggleSortOrderUsers = () => {
    sortAscendingUsers.value = !sortAscendingUsers.value;
  };
  
  // Funktion för att toggla sorteringsriktningen för resurser
  const toggleSortOrderResources = () => {
    sortAscendingResources.value = !sortAscendingResources.value;
  };
  
  // Filtrering och sortering av användare
  const filteredUsers = computed(() => {
    const filtered = users.value.filter(user =>
      user.name.toLowerCase().includes(searchUserQuery.value.toLowerCase())
    );
    return filtered.sort((a, b) => {
      if (sortAscendingUsers.value) {
        return a.name.localeCompare(b.name);
      } else {
        return b.name.localeCompare(a.name);
      }
    });
  });
  
  // Filtrering och sortering av resurser
  const filteredResources = computed(() => {
    const filtered = resources.value.filter(resource =>
      resource.name.toLowerCase().includes(searchResourceQuery.value.toLowerCase())
    );
    return filtered.sort((a, b) => {
      if (sortAscendingResources.value) {
        return a.name.localeCompare(b.name);
      } else {
        return b.name.localeCompare(a.name);
      }
    });
  });
  
  // Navigera till ManageUser sidan för en specifik användare
  const goToManageUser = (userId) => {
    router.push({ name: 'ManageUser', params: { userId } });
  };
  
  // Redigera resurs
  const editResource = (resource) => {
    selectedResourceId.value = resource.id;
    newResource.value = { ...resource };
  };
  
  // Spara resurs
  const saveResource = () => {
    if (selectedResourceId.value !== null) {
      const index = resources.value.findIndex(r => r.id === selectedResourceId.value);
      if (index !== -1) {
        resources.value[index] = { ...newResource.value };
      }
      selectedResourceId.value = null;
      resetForm();
    } else {
      addResource();
    }
  };
  
  // Ta bort resurs
  const deleteResource = () => {
    if (selectedResourceId.value !== null) {
      const index = resources.value.findIndex(r => r.id === selectedResourceId.value);
      if (index !== -1) {
        resources.value.splice(index, 1);
      }
      selectedResourceId.value = null;
      resetForm();
    }
  };
  
  // Lägga till ny resurs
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
  
  // Återställ formulär
  const resetForm = () => {
    newResource.value = {
      name: '',
      price: '',
      description: '',
      bookingTime: '00:30:00',
      interval: '15',
      limit: '',
      color: '#ffaa00'
    };
  };
  
  // Validera bokningstid
  const isValidBookingTime = (time) => {
    const regex = /^([01]\d|2[0-3]):([0-5]\d):([0-5]\d)$/;
    return regex.test(time);
  };
  
  // Uppdatera bokningstid och tillgängliga intervaller
  const updateBookingTime = () => {
    if (!isValidBookingTime(newResource.value.bookingTime)) {
      bookingTimeError.value = 'Ange en giltig tid i formatet HH:MM:SS.';
      availableIntervals.value = []; // Rensa tillgängliga intervaller om tiden är ogiltig
      return;
    } else {
      bookingTimeError.value = ''; // Rensa felmeddelande
    }
  
    const bookingMinutes = convertToMinutes(newResource.value.bookingTime);
    availableIntervals.value = generateAvailableIntervals(bookingMinutes);
  };
  
  // Prevent invalid input
  const preventInvalidInput = (event) => {
    // Tillåt endast siffror och kolon
    const allowedKeys = ['Backspace', 'ArrowLeft', 'ArrowRight', 'Tab'];
    if (!allowedKeys.includes(event.key) && !/^[0-9:]$/.test(event.key)) {
      event.preventDefault(); // Förhindra inmatning av ogiltiga tecken
    }
  };
  
  // Konvertera HH:MM:SS till minuter
  const convertToMinutes = (time) => {
    const parts = time.split(':');
    return (parseInt(parts[0]) * 60) + parseInt(parts[1]);
  };
  
  // Generera tillgängliga bokningsintervall
  const generateAvailableIntervals = (bookingMinutes) => {
    const intervals = [];
    if (bookingMinutes >= 15) intervals.push(15);
    if (bookingMinutes >= 30) intervals.push(30);
    if (bookingMinutes >= 60) intervals.push(60);
    if (bookingMinutes >= 90) intervals.push(90);
    if (bookingMinutes >= 120) intervals.push(120);
    return intervals;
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
    width: 100%;
  }
  
  .panel, .resource-form {
    flex: 1;
    padding: 20px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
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
    width: 100px;
    height: 30px;
    border: 1px solid #ccc;
    margin-top: 5px;
  }
  .error {
    color: red;
    font-size: 0.9em;
  }
  </style>
  