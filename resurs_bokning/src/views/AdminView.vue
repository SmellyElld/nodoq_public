<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import { useUserStore } from '@/stores/userStore';
import { useResourcesStore } from '@/stores/resourcesStore';
import ConfirmationDialog from '@/components/ConfirmationDialog.vue';
import NewresourceComponent from '@/components/admin/NewResourceComponent.vue';
import NewUserComponent from '@/components/admin/NewUserComponent.vue';
import BookingsOversightComponent from '@/components/BookingsOversightComponent.vue';
import AdminIntro from '@/components/admin/AdminIntro.vue';
import MessageComponent from '@/components/MessageComponent.vue';

// Skapar instanser av användar- och resursbutiker
const userStore = useUserStore();
const resourcesStore = useResourcesStore();

const currentUser = ref(userStore.getCurrentUser()); 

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
const selectedResource = ref(null);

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
const currentForm = ref(localStorage.getItem('defaultAdminForm') ?? 'intro');

// Visar bekräftelsedialog för borttagning av användare
const showUserDeleteConfirmation = ref(false);

// ID för användare som ska tas bort
const userToDelete = ref(null);

//Message for message component
const message = ref('');

//Reasign selectedUser
watch(users, () => {
  selectedUser.value = users.value.find((user) => user.id == selectedUser.value?.id) ?? null;
});

watch(currentForm, () => {
  if (currentForm.value == 'user') {
    selectedResource.value = null;
  } else if(currentForm.value == 'resource') {
    selectedUser.value = null;
  } else {
    selectedResource.value = null;
    selectedUser.value = null;
  }
});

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
    message.value = error;
    console.error('Error fetching data:', error);
  }
}

// ---- UI NAVIGATION ----
// Visar formulär för att skapa/redigera användare
const showUserFormView = () => {
  currentForm.value = 'user';
  selectedUser.value = null;
};

// Visar formulär för att skapa/redigera resurs
const showResourceFormView = () => {
  currentForm.value = 'resource';
  selectedResource.value = null;
  newResource.value = {
    name: '',
    price: 0,
    description: '',
    color: '#ffaa00'
  };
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
  currentForm.value = 'user';
  selectedUser.value = { ...user };
};

// Sparar eller skapar en användare
const handleSaveUser = (userData) => {
  if (selectedUser.value) {
    if(selectedUser.value.id == currentUser.value.id) {
      delete userData.role;
    }
    userStore.updateUser(userData, selectedUser.value.id)
      .then(() => handlePostRequest(selectedUser.value.id))
      .catch((err) => {console.error(err); message.value = err;});
  } else {
    userStore.newUser(userData)
      .then((data) => handlePostRequest(data.id))
      .catch((err) => {console.error(err); message.value = err;});

  }

  function handlePostRequest(id) {
    userStore.getUsers()
      .then((data) => {
        users.value = data
        selectedUser.value = users.value.find((user) => user?.id == id)
      })
      .catch((err) => {console.error(err); message.value = err;});
  }
}

const enableUser = (userId) => {
  userStore.enableUser(userId)
    .then(() => {
      userStore.getUsers().then((data) => users.value = data);
    })
    .catch((err) => {console.error(err); message.value = err;});
}

const disableUser = (userId) => {
  userStore.disableUser(userId)
    .then(() => {
        userStore.getUsers().then((data) => users.value = data);
      })
      .catch((err) => {console.error(err); message.value = err;});

}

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
    currentForm.value = 'user';
    selectedUser.value = null;
  } catch (error) {
    console.error('Error deleting user:', error);
    message.value = error;
  } finally {
    showUserDeleteConfirmation.value = false;
  }
};

// ---- RESOURCE MANAGEMENT ----
// Hanterar redigering av resurs
const editResource = (resource) => {
  currentForm.value = 'resource'
  selectedResource.value = {...resource};
};

// Sparar eller skapar en resurs
const saveResource = (updatedResource) => {
  if (selectedResource.value !== null) {
    resourcesStore.updateResource(selectedResource.value?.id, updatedResource)
      .then(() => handlePostRequest(selectedResource.value.id))
      .catch((err) => {console.error(err); message.value = err;});

  } else {
    resourcesStore.newResource(updatedResource)
      .then((data) => handlePostRequest(data.id))
      .catch((err) => {console.error(err); message.value = err;});
  }

  function handlePostRequest(id) {
    resourcesStore.getResources()
      .then((data) => {
        resources.value = data;
        selectedResource.value = resources.value.find((resource) => resource.id == id);
      })
      .catch((err) => {console.error(err); message.value = err;});
  }
};

// Raderar en resurs
const deleteResource = () => {
  if (selectedResource.value !== null) {
    resourcesStore.deleteResource(selectedResource.value?.id)
      .then(() => {
        resourcesStore.getResources().then((data) => resources.value = data);
        selectedResource.value = null;
        resetForm();
        showConfirmationDialog.value = false;
      })
      .catch((err) => {console.error(err); message.value = err;});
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

// ---- COMPUTED PROPERTIES ----
// Filtrerad och sorterad lista av användare
const filteredUsers = computed(() => {
  if (!users.value.length) return [];
  const filtered = users.value.filter(user => 
    user.role !== 'kiosk' && (`${user.firstname} ${user.lastname}`.toLowerCase().includes(searchUserQuery.value.toLowerCase()) ||
    user.email.toLowerCase().includes(searchUserQuery.value.toLowerCase()))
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

function setDefaultForm(form, changeImmediately) {
  localStorage.setItem('defaultAdminForm', form);
  if (changeImmediately) {
    currentForm.value = form;
  }
}

</script>

<template>
  <div class="admin-container">
    <div class="panel-container admin-sections">
      <!-- Användare -->
      <div class="panel side-panel admin-section">
        <h2 class="panel-title">Användare</h2>
        <button @click="showUserFormView" class="action-button">Lägg till ny användare</button>
        <button @click="toggleSortOrderUsers" class="sort-button">
          Sortera användare: {{ sortAscendingUsers ? 'A-Ö' : 'Ö-A' }}
        </button>
        <input type="text" v-model="searchUserQuery" class="search-input" placeholder="Sök användare" autocomplete="off"/>
        <div class="item-list">
          <button 
            v-for="user in filteredUsers" 
            :key="user.id" 
            class="item-button" 
            :class="{ 'selected-item': selectedUser && selectedUser.id === user.id, 'is-inactive': !user.isActive }"
            @click="editUser(user)"
          >
            {{ user.firstname || user.lastname ? `${user.firstname} ${user.lastname}` : user.email }} {{ user.id == currentUser?.id ? '(Du)' : ''}}
          </button>
        </div>
      </div>

      <!-- Formulär -->
      <div class="panel middle-panel admin-section">
        <button v-if="currentForm != 'oversight'" @click="currentForm = 'oversight'" class="bookingoversight-button">Bokningsöversikt</button>
        <div class="form-container">
          <div v-if="currentForm === ''" class="emptyform-container">
            <h2 style="text-align: center;">Välkommen igen</h2>
            <p>Du kan välja vilken sida du kommer till först nedan</p>
            <div>
              <button @click="setDefaultForm('user', true)">Ny användare</button>
              <button @click="setDefaultForm('resource', true)">Ny resurs</button>
              <button @click="setDefaultForm('oversight', true)">Bokningsöversikt</button>
            </div>
          </div>
          <div v-if="currentForm === 'intro'" class="intro-container">
            <AdminIntro />
            <br>
            <div style="margin: auto; max-width: 40rem;">
              <button @click="setDefaultForm('', true)" style="font-size: smaller; width: 100%;">Visa inte igen</button><br>
              <small>Notera att detta kommer att visas om du tömer cachminnet på webbläsaren eller använder en annan webbläsare</small>
            </div>
          </div>
          <NewUserComponent
            v-if="currentForm === 'user'"
            :selectedUser="selectedUser"
            @save-user="handleSaveUser"
            @delete-user="requestDeleteUser"
            @enable-user="enableUser"
            @disable-user="disableUser"
          />
          <NewresourceComponent
            v-if="currentForm === 'resource'"
            :newResource="selectedResource ?? newResource"
            :selectedResourceId="selectedResource?.id"
            @update:newResource="updateNewResource"
            @save-resource="saveResource"
            @show-confirmation-dialog="showConfirmationDialog = $event"
          />
          <BookingsOversightComponent 
            v-if="currentForm === 'oversight'"
            :is-admin="true"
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
        <input type="text" v-model="searchResourceQuery" class="search-input" placeholder="Sök resurs" autocomplete="off"/>
        <div class="item-list">
          <button 
            v-for="resource in filteredResources" 
            :key="resource.id" 
            class="item-button" 
            :class="{ 'selected-item': selectedResource?.id === resource.id }"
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
      title="Ta bort Användare?"
      message="Är du säker att du vill radera användaren? Alla bokningar gjorda av användaren tas bort."
      confirm-text="Ta bort"
      @confirm="confirmDeleteUser" 
      @cancel="showUserDeleteConfirmation = false"
    />
    
    <!-- Confirmation Dialog for Resources -->
    <ConfirmationDialog 
      v-if="showConfirmationDialog" 
      :isOpen="showConfirmationDialog"
      title="Ta bort resurs?"
      message="Är du säker att du vill radera resursen? Alla bokningar som använder resursen tas bort."
      confirm-text="Ta bort"
      @confirm="deleteResource" 
      @cancel="showConfirmationDialog = false"
    />

    <MessageComponent v-model="message" />
  </div>
</template>

<style scoped>
.admin-container {
  background: none; /* Ta bort grå bakgrund */
  padding: 20px;
  height: 100vh;
  font-family: 'Arial', sans-serif;
  margin: auto; /* Centrera innehållet */
  width: 100%; /* Ta upp hela bredden inom max-width */
  box-sizing: border-box;
}

.admin-title {
  text-align: center;
  font-size: 2rem; 
  font-weight: bold;
  color: #2c3e50;
}

.panel-container {
  position: absolute;
  display: flex;
  gap: 1rem;
  justify-content: center;
  top: 1rem;
  bottom: 1rem;
  left: 1rem;
  right: 1rem;
  overflow: hidden;
}

.admin-section {
  flex: 1;
  background-color: #ffffff;
  border-radius: 8px;
  padding: 20px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.side-panel {
  width: 20vw;
  max-width: 20rem;
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  padding: 20px;
  display: flex;
  flex-direction: column;
  align-items: stretch;
  overflow-y: auto;
}

.middle-panel {
  width: 40vw;
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  padding: 20px;
  display: flex;
  flex-direction: column;
  align-items: stretch;
  overflow-y: auto;
}

.panel-title {
  font-weight: bold;
  color: #34495e;
  margin-bottom: 20px;
  text-align: center;
}

.emptyform-container {
  display: flex;
  flex-direction: column;
  height: 50%;
  max-width: 40rem;
  margin: 0 auto;
}
.emptyform-container p {
  margin-top: 2rem;
  margin-bottom: 0.5rem;
}
.emptyform-container div {
  display: flex;
  width: 100%;
  gap: 0.3rem;
}
.emptyform-container div button {
  flex: 1;
}

button {
  border: none;
  padding: 0.5rem 1rem;
}

.bookingoversight-button {
  position: absolute;
  height: 2rem;
}

.action-button {
  color: white;
  padding: clamp(10px, 2vw, 15px) clamp(15px, 3vw, 20px);
  border: none;
  border-radius: 8px;
  cursor: pointer;
  margin-bottom: 15px;
  width: 100%;
}

.sort-button {
  background-color: #95a5a6;
  color: white;
  padding: clamp(8px, 1.5vw, 12px) clamp(12px, 2vw, 16px);
  border: none;
  border-radius: 8px;
  cursor: pointer;
  margin-bottom: 15px;
  width: 100%;
}

.sort-button:hover {
  background-color: #7f8c8d;
}

.search-input {
  padding: clamp(8px, 1.5vw, 12px);
  border: 1px solid #ccc;
  border-radius: 8px;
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
  cursor: pointer;
  width: 100%;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.item-button.is-inactive {
  background-color: #c2c2c2;
}

.selected-item {
  background-color: #7f8c8d;
  color: white;
}

.item-button.is-inactive.selected-item {
  background-color: #8c8c8c;
}

.item-button:hover {
  background-color: #dfe6e9;
}

.selected-item:hover {
  background-color: #7f8c8d;
}

.item-button.is-inactive:hover {
  background-color: #b4b4b4;
}

.item-button.is-inactive.selected-item:hover {
  background-color: #8c8c8c;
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

@media (max-width: 750px) {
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
</style>