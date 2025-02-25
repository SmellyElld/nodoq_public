<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();

const users = ref([
  { name: 'Waldemar Nilsson', email: 'waldemar@example.com', apartment: '101', password: 'oldpassword1' },
  { name: 'Johan Andersson', email: 'johan@example.com', apartment: '202', password: 'oldpassword2' },
  { name: 'Anders', email: 'anders@example.com', apartment: '303', password: 'oldpassword3' },
  { name: 'Melissa', email: 'melissa@example.com', apartment: '404', password: 'oldpassword4' },
  { name: 'Sean', email: 'sean@example.com', apartment: '505', password: 'oldpassword5' },
  { name: 'Alicia', email: 'alicia@example.com', apartment: '606', password: 'oldpassword6' }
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

const selectedUser = ref(null);
const searchQuery = ref('');

// Lägg till användare
const addUser = () => {
  if (newUser.value.name && newUser.value.email && newUser.value.apartment) {
    users.value.push({
      name: newUser.value.name,
      email: newUser.value.email,
      apartment: newUser.value.apartment,
      password: newUser.value.password
    });

    // Töm inputfält efter att en användare lagts till
    newUser.value = { name: '', email: '', password: '', apartment: '' };
  }
};

// Uppdatera användarinfo
const updateUser = () => {
  if (selectedUser.value && selectedUser.value.name && selectedUser.value.email && selectedUser.value.apartment) {
    const originalEmail = selectedUser.value.originalEmail || selectedUser.value.email;
    const index = users.value.findIndex(user => user.email === originalEmail);
    if (index !== -1) {
      // Vi gör en säker kopiering så att Vue kan detektera alla ändringar
      const updatedUser = { ...selectedUser.value };
      
      // Om e-postfältet har ändrats, sätt den till den nya värdet
      if (updatedUser.email !== users.value[index].email) {
        users.value[index].email = updatedUser.email;
      }

      // Om lägenheten har ändrats, sätt den till den nya värdet
      if (updatedUser.apartment !== users.value[index].apartment) {
        users.value[index].apartment = updatedUser.apartment;
      }

      // Uppdatera andra fält om de är ändrade
      users.value[index].name = updatedUser.name;

      selectedUser.value = null; // Återställ till "Lägg till ny användare"-läget
    }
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

const filteredUsers = computed(() => {
  return users.value.filter(user => 
    user.name.toLowerCase().includes(searchQuery.value.toLowerCase())
  );
});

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
          <input v-model="searchQuery" placeholder="Sök användare..." />
          <button v-for="user in filteredUsers" :key="user.email" class="name-button" @click="selectedUser = { ...user, originalEmail: user.email }">
            {{ user.name }}
          </button>
        </div>
  
        <!-- User Info Form for Editing -->
        <div v-if="selectedUser" class="user-info">
          <div class="top-edit-buttons">
            <!-- Bokningsläge button inside edit mode -->
            <router-link :to="'BookingsOversight/' + selectedUser.email" class="top-button">Bokningsläge</router-link>
          </div>
          
          <h3>Redigera användare</h3>
          <label for="userName">Namn</label>
          <input id="userName" v-model="selectedUser.name" type="text" />
          <label for="userEmail">E-post</label>
          <input id="userEmail" v-model="selectedUser.email" type="email" />
          <label for="userApartment">Lägenhet</label>
          <input id="userApartment" v-model="selectedUser.apartment" type="text" />
          <button @click="updateUser">Uppdatera användare</button>
  
          <!-- Bottom Buttons in Edit Mode -->
          <div class="bottom-box">
            <router-link to="AdminFaktura" class="bottom-button">Fakturera</router-link>
            <button @click="resetPassword" class="bottom-button">Återställ lösenord</button>
            <router-link to="BookResource" class="bottom-button">Boka resurs</router-link>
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
          <input id="newUserEmail" v-model="newUser.email" type="email" />
          <label for="newUserPassword">Temporärt lösenord</label>
          <input id="newUserPassword" v-model="newUser.password" type="password" />
          <label for="newUserApartment">Lägenhet</label>
          <input id="newUserApartment" v-model="newUser.apartment" type="text" />
          <button @click="addUser">Lägg till användare</button>
        </div>
  
        <!-- Right Panel with Resources -->
        <div class="panel">
          <router-link to="ResourceManager" class="bottom-button">Lägg till ny resurs</router-link>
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

input {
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
