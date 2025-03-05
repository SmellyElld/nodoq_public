<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();

const users = ref([
  { name: 'Waldemar Nilsson', email: 'waldemar@example.com', apartment: '101', password: 'oldpassword1', id: '6', role: 'user' },
  { name: 'Johan Andersson', email: 'johan@example.com', apartment: '202', password: 'oldpassword2', id: '5', role: 'administrator' },
  { name: 'Johan Andersson', email: 'johan@example.com', apartment: '202', password: 'oldpassword2', id: '5', role: 'kiosk' },
  { name: 'Anders', email: 'anders@example.com', apartment: '303', password: 'oldpassword3', id: '4', role: 'kiosk' },
  { name: 'Melissa', email: 'melissa@example.com', apartment: '404', password: 'oldpassword4', id: '3', role: 'user' },
  { name: 'Sean', email: 'sean@example.com', apartment: '505', password: 'oldpassword5', id: '2', role: 'user' },
  { name: 'Alicia', email: 'alicia@example.com', apartment: '606', password: 'oldpassword6', id: '1', role: 'administrator' }
]);

const resources = ref([
  'Bastu 1', 'Laddare', 'Tvättstuga', 'Bastu 2'
]);

const newUser = ref({
  name: '',
  email: '',
  password: '',
  apartment: '',
  role: 'user'
});

const selectedUser = ref(null);
const searchUserQuery = ref('');
const searchResourceQuery = ref('');
const sortAscendingUsers = ref(true); // Sort order for users
const sortAscendingResources = ref(true); // Sort order for resources

// Sortera användare A-Ö
const sortedUsers = computed(() => {
  // Filtrera användare baserat på sökfråga
  let filteredUsers = users.value.filter(user => 
    user.name.toLowerCase().includes(searchUserQuery.value.toLowerCase())
  );

  // Sortera efter namn
  filteredUsers.sort((a, b) => {
    if (sortAscendingUsers.value) {
      return a.name.localeCompare(b.name); // A-Ö
    } else {
      return b.name.localeCompare(a.name); // Ö-A
    }
  });

  return filteredUsers;
});

// Toggle sorteringsriktning för användare
const toggleSortOrderUsers = () => {
  sortAscendingUsers.value = !sortAscendingUsers.value;
};

// Sortera och filtrera resurser baserat på sökfråga
const sortedResources = computed(() => {
  let filteredResources = resources.value.filter(resource => 
    resource.toLowerCase().includes(searchResourceQuery.value.toLowerCase())
  );

  // Sortera efter namn
  filteredResources.sort((a, b) => {
    if (sortAscendingResources.value) {
      return a.localeCompare(b); // A-Ö
    } else {
      return b.localeCompare(a); // Ö-A
    }
  });

  return filteredResources;
});

// Toggle sorteringsriktning för resurser
const toggleSortOrderResources = () => {
  sortAscendingResources.value = !sortAscendingResources.value;
};

// Validera e-postadress
const validateEmail = (email) => {
  const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return re.test(email);
};

// Lägg till användare
const addUser = () => {
  if (newUser.value.name && validateEmail(newUser.value.email) && newUser.value.password && newUser.value.apartment) {
    const newId = Math.max(...users.value.map(user => parseInt(user.id))) + 1;
    users.value.push({
      name: newUser.value.name,
      email: newUser.value.email,
      apartment: newUser.value.apartment,
      password: newUser.value.password,
      id: newId.toString(),
      role: newUser.value.role
    });

    // Om rollen är "administrator", skapa en dubblett med rollen "kiosk"
    if (newUser.value.role === 'administrator') {
      users.value.push({
        name: newUser.value.name,
        email: newUser.value.email,
        apartment: newUser.value.apartment,
        password: newUser.value.password,
        id: (newId + 1).toString(),
        role: 'kiosk'
      });
    }

    // Töm inputfält efter att en användare lagts till
    newUser.value = { name: '', email: '', password: '', apartment: '', role: 'user' };
  } else {
    alert('Vänligen fyll i alla fält och ange en giltig e-postadress och lösenord.');
  }
};

// Uppdatera användarinfo
const updateUser = () => {
  if (selectedUser.value && selectedUser.value.name && validateEmail(selectedUser.value.email) && selectedUser.value.password && selectedUser.value.apartment) {
    const originalEmail = selectedUser.value.originalEmail || selectedUser.value.email;
    const index = users.value.findIndex(user => user.email === originalEmail);
    if (index !== -1) {
      const updatedUser = { ...selectedUser.value };
      if (updatedUser.email !== users.value[index].email) {
        users.value[index].email = updatedUser.email;
      }
      if (updatedUser.apartment !== users.value[index].apartment) {
        users.value[index].apartment = updatedUser.apartment;
      }
      users.value[index].name = updatedUser.name;
      users.value[index].role = updatedUser.role;

      selectedUser.value = null; // Återställ till "Lägg till ny användare"-läget
    }
  } else {
    alert('Vänligen fyll i alla fält och ange en giltig e-postadress och lösenord.');
  }
};

// Ta bort användare
const deleteUser = () => {
  if (selectedUser.value) {
    const index = users.value.findIndex(user => user.email === selectedUser.value.email);
    if (index !== -1) {
      users.value.splice(index, 1); // Ta bort användaren
      selectedUser.value = null; // Återställ valt användarobjekt
    }
  }
};

// Återställ lösenord
const resetPassword = () => {
  if (selectedUser.value) {
    const index = users.value.findIndex(user => user.email === selectedUser.value.email);
    if (index !== -1) {
      users.value[index].password = 'abc123'; // Sätt lösenordet till "abc123"
    }
  }
};

// Navigera till hantera användare
const goToManageUser = (userEmail) => {
  router.push({ name: 'ManageUser', params: { email: userEmail } });
};

// Navigera till hantera resurser
const goToResourceManager = (resourceName) => {
  router.push({ name: 'ResourceManager', params: { resourceName } });
};
</script>

<template>
  <div class="admin-container">
    <h1>Admin vy / hantera användare</h1>
    
    <div class="panel-container">
      <!-- Left Panel with User Management -->
      <div class="panel">
        <h2>Användare</h2>
        <router-link to="ManageUser" class="bottom-button">Lägg till ny användare</router-link>
        <input v-model="searchUserQuery" placeholder="Sök användare..." />
        <button @click="toggleSortOrderUsers" class="sort-button">
          Sortera: {{ sortAscendingUsers ? 'A-Ö' : 'Ö-A' }}
        </button>
        <button v-for="user in sortedUsers" :key="user.email" class="name-button" @click="selectedUser = { ...user, originalEmail: user.email }">
          {{ user.name }}
        </button>
      </div>

      <!-- User Info Form for Editing -->
      <div v-if="selectedUser" class="user-info">
        <div class="top-edit-buttons">
          <!-- Bokningsläge button inside edit mode -->
          <router-link :to="'BookingsOversight/' + selectedUser.id" class="top-button">Bokningsläge</router-link>
        </div>
        
        <h3>Redigera användare</h3>
        <label for="userName">Namn</label>
        <input id="userName" v-model="selectedUser.name" type="text" />
        <label for="userEmail">E-post</label>
        <input id="userEmail" v-model="selectedUser.email" type="email" />
        <label for="userPassword">Lösenord</label>
        <input id="userPassword" v-model="selectedUser.password" type="password" required />
        <label for="userApartment">Lägenhet</label>
        <input id="userApartment" v-model="selectedUser.apartment" type="text" />
        <label for="userRole">Roll</label>
        <select id="userRole" v-model="selectedUser.role">
          <option value="user">User</option>
          <option value="administrator">Administrator</option>
        </select>
        <button @click="updateUser">Uppdatera användare</button>

        <!-- Bottom Buttons in Edit Mode -->
        <div class="bottom-box">
          <router-link :to="'AdminFaktura/' + selectedUser.id" class="bottom-button">Fakturera</router-link>
          <button @click="resetPassword" class="bottom-button">Återställ lösenord</button>
          <router-link :to="'BookResource/' + selectedUser.id" class="bottom-button">Boka resurs</router-link>
          <router-link to="#" class="bottom-button">Avaktivera / Aktivera</router-link>
          <button @click="deleteUser" class="bottom-button">Ta bort användare</button>
        </div>
      </div>

      <!-- Formulär för ny användare -->
      <div v-if="!selectedUser" class="user-info">
        <h3>Lägg till ny användare</h3>
        <label for="newUserName">Namn</label>
        <input id="newUserName" v-model="newUser.name" type="text" />
        <label for="newUserEmail">E-post</label>
        <input id="newUserEmail" v-model="newUser.email" type="email" required />
        <label for="newUserPassword">Temporärt lösenord</label>
        <input id="newUserPassword" v-model="newUser.password" type="password" required />
        <label for="newUserApartment">Lägenhet</label>
        <input id="newUserApartment" v-model="newUser.apartment" type="text" />
        <label for="newUserRole">Roll</label>
        <select id="newUserRole" v-model="newUser.role">
          <option value="user">User</option>
          <option value="administrator">Administrator</option>
        </select>
        <button @click="addUser">Lägg till användare</button>
      </div>
      
      <!-- Right Panel with Resources -->
      <div class="panel">
        <h2>Resurser</h2>
        <router-link to="ResourceManager" class="bottom-button">Lägg till ny resurs</router-link>
        <input v-model="searchResourceQuery" placeholder="Sök resurser..." />
        <button @click="toggleSortOrderResources" class="sort-button">
          Sortera: {{ sortAscendingResources ? 'A-Ö' : 'Ö-A' }}
        </button>
        <button v-for="resource in sortedResources" :key="resource" class="name-button" @click="goToResourceManager(resource)">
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

h1 {
  text-align: center;
}

.top-box, .bottom-box {
  display: flex;
  justify-content: space-around;
  gap: 10px;
  margin-bottom: 20px;
  background-color: #e0e0e0;
  padding: 15px 0;
  border-radius: 8px;
}

.top-box .top-button, .bottom-box .bottom-button {
  display: block;
  margin: 12px 0;
  padding: 12px 20px;
  background-color: #3b82f6;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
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
  padding: 25px;
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.panel {
  max-width: 350px;
}

.user-info {
  flex: 2;
}

button, .name-button {
  display: block;
  margin: 12px 0;
  padding: 12px 20px;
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

input, select {
  width: 100%;
  padding: 12px 15px;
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