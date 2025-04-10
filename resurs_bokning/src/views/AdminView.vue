<template>
  <div class="admin-container">
    <h1 class="admin-title">Adminpanel</h1>
    <div class="panel-container">
      <!-- Användare -->
      <div class="panel side-panel">
        <h2 class="panel-title">Användare</h2>
        <button @click="showUserFormView" class="action-button">Lägg till ny användare</button>
        <button @click="toggleSortOrderUsers" class="sort-button">
          Sortera användare: {{ sortAscendingUsers ? 'A-Ö' : 'Ö-A' }}
        </button>
        <input type="text" v-model="searchUserQuery" class="search-input" placeholder="Sök användare" />
        <div class="item-list">
          <button 
            v-for="user in filteredUsers" 
            :key="user.id" 
            class="item-button" 
            :class="{ 'selected-item': selectedUser && selectedUser.id === user.id }"
            @click="editUser(user)"
          >
            {{ user.firstname || user.lastname ? `${user.firstname} ${user.lastname}` : user.email }}
          </button>
        </div>
      </div>

      <!-- Formulär -->
      <div class="panel middle-panel">
        <div class="form-container">
          <NewUserComponent
            v-if="currentForm === 'user'"
            :selectedUser="selectedUser"
            @save-user="saveUser"
            @delete-user="requestDeleteUser"
            @show-invoice="showInvoice"
          />
          <NewresourceComponent
            v-if="currentForm === 'resource'"
            :newResource="newResource"
            :selectedResourceId="selectedResourceId"
            :availableIntervals="availableIntervals"
            :bookingTimeError="bookingTimeError"
            @update:newResource="updateNewResource"
            @save-resource="saveResource"
            @show-confirmation-dialog="showConfirmationDialog = $event"
          />
        </div>
      </div>

      <!-- Resurser -->
      <div class="panel side-panel">
        <h2 class="panel-title">Resurser</h2>
        <button @click="showResourceFormView" class="action-button">Lägg till ny resurs</button>
        <button @click="toggleSortOrderResources" class="sort-button">
          Sortera resurser: {{ sortAscendingResources ? 'A-Ö' : 'Ö-A' }}
        </button>
        <input type="text" v-model="searchResourceQuery" class="search-input" placeholder="Sök resurs" />
        <div class="item-list">
          <button 
            v-for="resource in filteredResources" 
            :key="resource.id" 
            class="item-button" 
            :class="{ 'selected-item': selectedResourceId === resource.id }"
            @click="editResource(resource)"
          >
            {{ resource.name }}
          </button>
        </div>
      </div>
    </div>

    <!-- Confirmation Dialog for User deletion -->
    <ConfirmationDialog 
      v-if="showUserDeleteConfirmation" 
      :isOpen="showUserDeleteConfirmation"
      message="Är du säker på att du vill radera användaren?"
      @confirm="confirmDeleteUser" 
      @cancel="showUserDeleteConfirmation = false"
    />
    
    <!-- Confirmation Dialog for Resources (unchanged) -->
    <ConfirmationDialog 
      v-if="showConfirmationDialog" 
      :isOpen="showConfirmationDialog"
      @confirm="deleteResource" 
      @cancel="showConfirmationDialog = false"
    />

    <!-- Invoice Modal -->
    <div v-if="showInvoiceModal" class="modal-overlay">
      <div class="modal-content">
        <button class="close-button" @click="closeInvoiceModal">Stäng</button>
        <InvoiceComponent :userId="selectedUserId" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useUserStore } from '@/stores/userStore';
import { useResourcesStore } from '@/stores/resourcesStore';
import ConfirmationDialog from '@/components/ConfirmationDialog.vue';
import NewresourceComponent from '@/components/NewresourceComponent.vue';
import NewUserComponent from '@/components/NewUserComponent.vue';
import InvoiceComponent from '@/components/InvoiceComponent.vue';

const router = useRouter();
const userStore = useUserStore();
const resourcesStore = useResourcesStore();

const users = ref([]); // Säkerställ att detta är en tom array som standard
const resources = ref([]);

const newResource = ref({
  name: '',
  price: '',
  description: '',
  interval: '15',
  limit: '',
  color: '#ffaa00'
});

const selectedResourceId = ref(null);
const selectedUser = ref(null);
const searchUserQuery = ref('');
const searchResourceQuery = ref('');

const sortAscendingUsers = ref(true);
const sortAscendingResources = ref(true);

const bookingTimeError = ref('');
const availableIntervals = ref([]);
const showConfirmationDialog = ref(false);
const currentForm = ref('resource'); 

const showUserDeleteConfirmation = ref(false);
const userToDelete = ref(null);

const showInvoiceModal = ref(false);
const selectedUserId = ref(null);

// Hämta användare och resurser vid montering
onMounted(async () => {
  try {
    users.value = await userStore.getUsers();
    resources.value = await resourcesStore.getResources();
  } catch (error) {
    console.error('Error fetching data:', error);
    users.value = []; // Fallback till tom array om API-anropet misslyckas
  }
});

// Visa användarformulär
const showUserFormView = () => {
  selectedUser.value = null; // Återställ användarformäret
  currentForm.value = 'user'; // Visa användarformuläret
};

// Visa resursformulär
const showResourceFormView = () => {
  selectedResourceId.value = null; // Återställ resursformuläret
  newResource.value = {
    name: '',
    price: '',
    description: '',
    interval: '15',
    limit: '',
    color: '#ffaa00'
  };
  currentForm.value = 'resource'; // Visa resursformuläret
};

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
  if (!users.value || users.value.length === 0) return []; // Kontrollera att users.value inte är tomt
  const filtered = users.value.filter(user =>
    `${user.firstname} ${user.lastname}`.toLowerCase().includes(searchUserQuery.value.toLowerCase()) ||
    user.email.toLowerCase().includes(searchUserQuery.value.toLowerCase())
  );
  return filtered.sort((a, b) => {
    const nameA = `${a.firstname || ''} ${a.lastname || ''}`.trim() || a.email;
    const nameB = `${b.firstname || ''} ${b.lastname || ''}`.trim() || b.email;
    if (sortAscendingUsers.value) {
      return nameA.localeCompare(nameB);
    } else {
      return nameB.localeCompare(nameA);
    }
  });
});

// Filtrering och sortering av resurser
const filteredResources = computed(() => {
  if (!resources.value || resources.value.length === 0) return []; // Kontrollera att resources.value inte är tomt
  const filtered = resources.value.filter(resource =>
    resource.name?.toLowerCase().includes(searchResourceQuery.value.toLowerCase())
  );
  return filtered.sort((a, b) => {
    if (sortAscendingResources.value) {
      return a.name.localeCompare(b.name);
    } else {
      return b.name.localeCompare(a.name);
    }
  });
});

// Skapa ny användare
const createNewUser = () => {
  selectedUser.value = null; // Återställ formuläret
  showUserForm.value = true; // Visa formuläret
};

// Redigera användare
const editUser = (user) => {
  selectedUser.value = { ...user }; // Ladda användarens data
  currentForm.value = 'user'; // Visa användarformuläret
};

// Spara användare
const saveUser = async (user) => {
  try {
    if (user.id) {
      // Uppdatera användare
      await userStore.updateUser(user, user.id);
    } else {
      // Skapa ny användare
      await userStore.newUser(user);
    }
    users.value = await userStore.getUsers(); // Uppdatera användarlistan
    currentForm.value = null; // Dölj formuläret
  } catch (error) {
    console.error('Error saving user:', error);
  }
};

// Ta bort användare
const deleteUser = async (userId) => {
  try {
    await userStore.deleteUser(userId);
    users.value = await userStore.getUsers(); // Uppdatera användarlistan
    currentForm.value = null; // Dölj formuläret
  } catch (error) {
    console.error('Error deleting user:', error);
  }
};

// Navigera till ManageUser sidan för en specifik användare
const goToManageUser = (userId) => {
  router.push({ name: 'ManageUser', params: { userId } });
};

// Redigera resurs
const editResource = async (resource) => {
  try {
    selectedResourceId.value = resource.id;
    const fetchedResource = await resourcesStore.getResources(resource.id); // Hämta uppdaterad data från API
    newResource.value = { ...fetchedResource }; // Uppdatera `newResource` med den hämtade datan
    currentForm.value = 'resource'; // Visa resursformuläret
  } catch (error) {
    console.error('Error fetching resource:', error);
  }
};

// Spara resurs
const saveResource = async (updatedResource) => {
  try {
    if (selectedResourceId.value !== null) {
      // Uppdatera resurs
      await resourcesStore.updateResource(selectedResourceId.value, updatedResource);
      const index = resources.value.findIndex(resource => resource.id === selectedResourceId.value);
      if (index !== -1) {
        resources.value[index] = { ...updatedResource, id: selectedResourceId.value };
      }
    } else {
      // Skapa ny resurs
      const createdResource = await resourcesStore.newResource(updatedResource);
      resources.value.push(createdResource);
    }
    selectedResourceId.value = null;
    resetForm();
  } catch (error) {
    console.error('Error saving resource:', error);
  }
};

// Ta bort resurs
const deleteResource = async () => {
  try {
    if (selectedResourceId.value !== null) {
      await resourcesStore.deleteResource(selectedResourceId.value);
      resources.value = await resourcesStore.getResources(); // Uppdatera resurslistan
      selectedResourceId.value = null;
      resetForm();
      showConfirmationDialog.value = false;
    }
  } catch (error) {
    console.error('Error deleting resource:', error);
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
    price: 0,
    description: '',
    bookingTimeMin: '00:30:00',
    bookingTimeMax: '03:00:00',
    bookingInterval: '00:15:00',
    color: '#ffaa00',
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

// Uppdatera newResource från barnkomponenten
const updateNewResource = (updatedResource) => {
  newResource.value = updatedResource;
};

function requestDeleteUser(userId) {
  userToDelete.value = userId;
  showUserDeleteConfirmation.value = true;
}

async function confirmDeleteUser() {
  try {
    await userStore.deleteUser(userToDelete.value);
    users.value = await userStore.getUsers();
  } catch (error) {
    console.error('Error deleting user:', error);
  } finally {
    showUserDeleteConfirmation.value = false;
  }
}

// Function to open the invoice modal
const openInvoiceModal = (userId) => {
  selectedUserId.value = userId;
  showInvoiceModal.value = true;
};

// Function to close the invoice modal
const closeInvoiceModal = () => {
  showInvoiceModal.value = false;
  selectedUserId.value = null;
};

// Function to show invoice
const showInvoice = (userId) => {
  selectedUserId.value = userId;
  showInvoiceModal.value = true;
};
</script>

<style scoped>
.admin-container {
  background: none; /* Ta bort grå bakgrund */
  padding: 20px;
  min-height: 90vh; /* Behåll minsta höjd */
  font-family: 'Arial', sans-serif;
  max-width: 1200px; /* Begränsa bredden till admin-blockens bredd */
  margin: 0 auto; /* Centrera innehållet */
  width: 100%; /* Ta upp hela bredden inom max-width */
  box-sizing: border-box;
}

.admin-title {
  text-align: center;
  font-size: 2rem; 
  font-weight: bold;
  color: #2c3e50;
  margin-bottom: 20px; 
}

.panel-container {
  display: flex;
  gap: 20px;
  justify-content: center;
}

.side-panel {
  flex: 1;
  min-width: 400px; 
  max-width: 600px; 
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  padding: 20px;
  display: flex;
  flex-direction: column;
  align-items: stretch;
  height: 700px;
  overflow-y: auto;
}

.middle-panel {
  flex: 2;
  min-width: 800px; 
  max-width: 1200px;
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  padding: 20px;
  display: flex;
  flex-direction: column;
  align-items: stretch;
  height: 700px;
  overflow-y: auto;
}

.panel-title {
  font-size: 2rem;
  font-weight: bold;
  color: #34495e;
  margin-bottom: 20px;
  text-align: center;
}

.action-button {
  background-color: #3498db;
  color: white;
  padding: 15px 20px;
  border: none;
  border-radius: 8px;
  font-size: 1.2rem;
  cursor: pointer;
  margin-bottom: 15px;
  transition: background-color 0.3s ease;
}

.action-button:hover {
  background-color: #2980b9;
}

.sort-button {
  background-color: #95a5a6;
  color: white;
  padding: 12px 16px;
  border: none;
  border-radius: 8px;
  font-size: 1rem;
  cursor: pointer;
  margin-bottom: 15px;
  transition: background-color 0.3s ease;
}

.sort-button:hover {
  background-color: #7f8c8d;
}

.search-input {
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 1.2rem;
  margin-bottom: 15px;
  width: 100%;
  box-sizing: border-box;
}

.item-list {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.item-button {
  background-color: #ecf0f1;
  color: #2c3e50;
  padding: 15px;
  border: 1px solid #bdc3c7;
  border-radius: 8px;
  text-align: left;
  font-size: 1.2rem;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.item-button:hover {
  background-color: #dfe6e9;
}

.selected-item {
  background-color: #7f8c8d;
  color: white;
}

.form-container {
  flex: 1;
  display: flex;
  flex-direction: column;
  overflow-y: auto;
}

.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal-content {
  background: white;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  width: 80%;
  max-width: 800px;
  position: relative;
}

.close-button {
  position: absolute;
  top: 10px;
  right: 10px;
  background: #ff4d4d;
  color: white;
  border: none;
  border-radius: 4px;
  padding: 5px 10px;
  cursor: pointer;
}

.close-button:hover {
  background: #e60000;
}
</style>