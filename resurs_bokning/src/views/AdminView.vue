<template>
  <div class="admin-container">
    <h1 class="admin-title">Adminpanel</h1>
    <div class="panel-container admin-sections">
      <!-- Användare -->
      <div class="panel side-panel admin-section">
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
      <div class="panel middle-panel admin-section">
        <div class="form-container">
          <NewUserComponent
            v-if="currentForm === 'user'"
            :selectedUser="selectedUser"
            @save-user="handleSaveUser"
            @delete-user="requestDeleteUser"
            @show-invoice="showInvoice"
          />
          <NewresourceComponent
            v-if="currentForm === 'resource'"
            :newResource="newResource"
            :selectedResourceId="selectedResourceId"
            @update:newResource="updateNewResource"
            @save-resource="saveResource"
            @show-confirmation-dialog="showConfirmationDialog = $event"
          />
        </div>
      </div>

      <!-- Resurser -->
      <div class="panel side-panel admin-section">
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

    <WaveBackground />

    <!-- Confirmation Dialog for User deletion -->
    <ConfirmationDialog 
      v-if="showUserDeleteConfirmation" 
      :isOpen="showUserDeleteConfirmation"
      message="Är du säker på att du vill radera användaren?"
      @confirm="confirmDeleteUser" 
      @cancel="showUserDeleteConfirmation = false"
    />
    
    <!-- Confirmation Dialog for Resources -->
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
import { useUserStore } from '@/stores/userStore';
import { useResourcesStore } from '@/stores/resourcesStore';
import ConfirmationDialog from '@/components/ConfirmationDialog.vue';
import NewresourceComponent from '@/components/NewResourceComponent.vue';
import NewUserComponent from '@/components/NewUserComponent.vue';
import InvoiceComponent from '@/components/InvoiceComponent.vue';
import WaveBackground from '@/components/WaveBackground.vue';

// Skapar instanser av användar- och resursbutiker
const userStore = useUserStore();
const resourcesStore = useResourcesStore();

// Lista med alla användare
const users = ref([]);

// Lista med alla resurser
const resources = ref([]);

// Objekt för ny eller redigerad resurs
const newResource = ref({
  name: '',
  price: 0,
  description: '',
  color: '#ffaa00'
});

// ID för vald resurs
const selectedResourceId = ref(null);

// Objekt för vald användare
const selectedUser = ref(null);

// Sökfilter för användare
const searchUserQuery = ref('');

// Sökfilter för resurser
const searchResourceQuery = ref('');

// Sorteringsordning för användare
const sortAscendingUsers = ref(true);

// Sorteringsordning för resurser
const sortAscendingResources = ref(true);

// Visar bekräftelsedialog för borttagning av resurs
const showConfirmationDialog = ref(false);

// Aktuellt formulär som visas
const currentForm = ref('resource');

// Visar bekräftelsedialog för borttagning av användare
const showUserDeleteConfirmation = ref(false);

// ID för användare som ska tas bort
const userToDelete = ref(null);

// Visar fakturamodal
const showInvoiceModal = ref(false);

// ID för användare i faktura
const selectedUserId = ref(null);

// ---- LIFECYCLE HOOKS ----
// Hämtar data när komponenten monteras
onMounted(async () => {
  await fetchInitialData();
});

// ---- DATA FETCHING ----
// Hämtar initial data för användare och resurser
async function fetchInitialData() {
  try {
    users.value = await userStore.getUsers();
    resources.value = await resourcesStore.getResources();
  } catch (error) {
    console.error('Error fetching data:', error);
  }
}

// ---- UI NAVIGATION ----
// Visar formulär för att skapa/redigera användare
const showUserFormView = () => {
  selectedUser.value = null;
  currentForm.value = 'user';
};

// Visar formulär för att skapa/redigera resurs
const showResourceFormView = () => {
  selectedResourceId.value = null;
  newResource.value = {
    name: '',
    price: 0,
    description: '',
    color: '#ffaa00'
  };
  currentForm.value = 'resource';
};

// Växlar sorteringsordning för användare
const toggleSortOrderUsers = () => {
  sortAscendingUsers.value = !sortAscendingUsers.value;
};

// Växlar sorteringsordning för resurser
const toggleSortOrderResources = () => {
  sortAscendingResources.value = !sortAscendingResources.value;
};

// ---- USER MANAGEMENT ----
// Hanterar redigering av användare
const editUser = (user) => {
  selectedUser.value = { ...user };
  currentForm.value = 'user';
};

// Sparar eller skapar en användare
const handleSaveUser = async (userData) => {
  try {
    if (selectedUser.value) {
      await userStore.updateUser(userData, selectedUser.value.id);
    } else {
      await userStore.newUser(userData);
    }
    users.value = await userStore.getUsers();
    selectedUser.value = null;
    currentForm.value = 'user';
  } catch (error) {
    console.error('Error saving user:', error);
  }
};

// Begär bekräftelse för borttagning av användare
const requestDeleteUser = (userId) => {
  userToDelete.value = userId;
  showUserDeleteConfirmation.value = true;
};

// Bekräftar och utför borttagning av användare
const confirmDeleteUser = async () => {
  try {
    await userStore.deleteUser(userToDelete.value);
    users.value = await userStore.getUsers();
    selectedUser.value = null;
    currentForm.value = 'user';
  } catch (error) {
    console.error('Error deleting user:', error);
  } finally {
    showUserDeleteConfirmation.value = false;
  }
};

// ---- RESOURCE MANAGEMENT ----
// Hanterar redigering av resurs
const editResource = async (resource) => {
  try {
    selectedResourceId.value = resource.id;
    const fetchedResource = await resourcesStore.getResources(resource.id);
    newResource.value = { ...fetchedResource };
    currentForm.value = 'resource';
  } catch (error) {
    console.error('Error fetching resource:', error);
  }
};

// Sparar eller skapar en resurs
const saveResource = async (updatedResource) => {
  try {
    if (selectedResourceId.value !== null) {
      await resourcesStore.updateResource(selectedResourceId.value, updatedResource);
    } else {
      await resourcesStore.newResource(updatedResource);
    }
    resources.value = await resourcesStore.getResources();
    selectedResourceId.value = null;
    resetForm();
  } catch (error) {
    console.error('Error saving resource:', error);
  }
};

// Raderar en resurs
const deleteResource = async () => {
  try {
    if (selectedResourceId.value !== null) {
      await resourcesStore.deleteResource(selectedResourceId.value);
      resources.value = await resourcesStore.getResources();
      selectedResourceId.value = null;
      resetForm();
      showConfirmationDialog.value = false;
    }
  } catch (error) {
    console.error('Error deleting resource:', error);
  }
};

// Återställer formulärdata
const resetForm = () => {
  newResource.value = {
    name: '',
    price: 0,
    description: '',
    color: '#ffaa00'
  };
};

// Uppdaterar resursdata från barnkomponent
const updateNewResource = (updatedResource) => {
  newResource.value = updatedResource;
};

// ---- INVOICE MANAGEMENT ----
// Visar faktura för vald användare
const showInvoice = (userId) => {
  selectedUserId.value = userId;
  showInvoiceModal.value = true;
};

// Stänger fakturamodal
const closeInvoiceModal = () => {
  showInvoiceModal.value = false;
  selectedUserId.value = null;
};

// ---- COMPUTED PROPERTIES ----
// Filtrerad och sorterad lista av användare
const filteredUsers = computed(() => {
  if (!users.value.length) return [];
  const filtered = users.value.filter(user =>
    `${user.firstname} ${user.lastname}`.toLowerCase().includes(searchUserQuery.value.toLowerCase()) ||
    user.email.toLowerCase().includes(searchUserQuery.value.toLowerCase())
  );
  return filtered.sort((a, b) => {
    const nameA = `${a.firstname || ''} ${a.lastname || ''}`.trim() || a.email;
    const nameB = `${b.firstname || ''} ${b.lastname || ''}`.trim() || b.email;
    return sortAscendingUsers.value ? nameA.localeCompare(nameB) : nameB.localeCompare(nameA);
  });
});

// Filtrerad och sorterad lista av resurser
const filteredResources = computed(() => {
  if (!resources.value.length) return [];
  const filtered = resources.value.filter(resource =>
    resource.name?.toLowerCase().includes(searchResourceQuery.value.toLowerCase())
  );
  return filtered.sort((a, b) => {
    return sortAscendingResources.value ? a.name.localeCompare(b.name) : b.name.localeCompare(a.name);
  });
});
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
  font-size: clamp(1.5rem, 3vw, 2rem);
  font-weight: bold;
  color: #34495e;
  margin-bottom: 20px;
  text-align: center;
}

.action-button {
  background-color: #3498db;
  color: white;
  padding: clamp(10px, 2vw, 15px) clamp(15px, 3vw, 20px);
  border: none;
  border-radius: 8px;
  font-size: clamp(0.9rem, 1.5vw, 1.2rem);
  cursor: pointer;
  margin-bottom: 15px;
  width: 100%;
  transition: background-color 0.3s ease;
}

.action-button:hover {
  background-color: #2980b9;
}

.sort-button {
  background-color: #95a5a6;
  color: white;
  padding: clamp(8px, 1.5vw, 12px) clamp(12px, 2vw, 16px);
  border: none;
  border-radius: 8px;
  font-size: clamp(0.8rem, 1.2vw, 1rem);
  cursor: pointer;
  margin-bottom: 15px;
  width: 100%;
  transition: background-color 0.3s ease;
}

.sort-button:hover {
  background-color: #7f8c8d;
}

.search-input {
  padding: clamp(8px, 1.5vw, 12px);
  border: 1px solid #ccc;
  border-radius: 8px;
  
  font-size: clamp(0.9rem, 1.5vw, 1.2rem);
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
  padding: clamp(10px, 2vw, 15px);
  border: 1px solid #bdc3c7;
  border-radius: 8px;
  text-align: left;
  font-size: clamp(0.9rem, 1.5vw, 1.2rem);
  cursor: pointer;
  transition: background-color 0.3s ease;
  width: 100%;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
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

@media (max-width: 1400px) {
  .side-panel {
    min-width: 280px;
    max-width: 350px;
  }

  .panel-title {
    font-size: clamp(1.3rem, 2.5vw, 1.8rem);
  }

  .item-button {
    padding: clamp(8px, 1.5vw, 12px);
  }
}

@media (max-width: 1200px) {
  .side-panel {
    min-width: 250px;
    max-width: 300px;
  }
}

@media (max-width: 768px) {
  .side-panel {
    min-width: 200px;
    max-width: 100%;
  }

  .panel-title {
    font-size: clamp(1.2rem, 2vw, 1.5rem);
  }

  .action-button, .sort-button {
    padding: 8px 12px;
    font-size: clamp(0.8rem, 1.2vw, 1rem);
  }

  .search-input {
    padding: 8px;
    font-size: clamp(0.8rem, 1.2vw, 1rem);
  }

  .item-button {
    padding: 8px;
    font-size: clamp(0.8rem, 1.2vw, 1rem);
  }
}

.admin-sections {
  display: flex;
  gap: 20px;
  justify-content: space-between;
}

.admin-section {
  flex: 1;
  background-color: #ffffff;
  border-radius: 8px;
  padding: 20px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

/* Responsive styles for small screens */
@media (max-width: 768px) {
  .admin-sections {
    flex-direction: column;
  }
  
  .admin-section {
    margin-bottom: 20px;
  }
}
</style>