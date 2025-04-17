<template>
  <div class="user-form">
    <h2>{{ selectedUser ? "Redigera Användare" : "Skapa Användare" }}</h2>
    
    <label>Förnamn</label>
    <input v-model="user.firstname" type="text" placeholder="Ange förnamn" />
    
    <label>Efternamn</label>
    <input v-model="user.lastname" type="text" placeholder="Ange efternamn" />
    
    <label>E-post</label>
    <input v-model="user.email" type="email" placeholder="Ange e-post" />
    
    <div v-if="!selectedUser" class="Temp label">
      <label>Temporärt Lösenord</label>
      <input v-model="user.password" type="password" placeholder="Ange lösenord" class="password-input" />
    </div>
    
    <label>Lägenhet</label>
    <input v-model="user.apartment" type="text" placeholder="Ange lägenhet" />
    
    <label>Roll</label>
    <select v-model="user.role">
      <option value="user">User</option>
      <option value="administrator">Administrator</option>
    </select>
    
    <div class="action-buttons">
      <button @click="saveUser">{{ selectedUser ? "Spara ändringar" : "Lägg till användare" }}</button>
      <button v-if="selectedUser" @click="$emit('delete-user', user.id)">Ta bort</button>
    </div>
    
    <!-- Nya knappar -->
    <div class="extra-buttons" v-if="selectedUser">
      <button @click="goToInvoice">Fakturera</button>
      <button @click="showResetPasswordModal">Återställ lösenord</button>
      <button @click="deactivateUser">Avaktivera/aktivera</button>
      <button @click="openBookingsOversight">Visa bokningsöversikt</button>
    </div>

    <div class="centered-booking-button" v-if="selectedUser">
      <button @click="navigateToPickResource" class="book-button">Boka</button>
    </div>

    <!-- Modal för ResetPasswordComponent -->
    <div v-if="showResetPassword" class="modal">
      <div class="modal-content">
        <ResetPasswordComponent :userId="user.id" />
        <button @click="closeResetPasswordModal">Stäng</button>
      </div>
    </div>

    <!-- Modal for BookingsOversightComponent -->
    <div v-if="showBookingsOversight" class="modal">
      <div class="modal-content">
        <BookingsOversightComponent :isAdmin="true" />
        <button @click="closeBookingsOversight" class="close-button">Stäng</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch, defineProps, defineEmits, computed } from 'vue';
import { useRouter } from 'vue-router';
import ResetPasswordComponent from "@/components/ResetPasswordComponent.vue";
import BookingsOversightComponent from "@/components/BookingsOversightComponent.vue";

const props = defineProps({
  selectedUser: Object
});

const emit = defineEmits(['save-user', 'delete-user', 'show-invoice']);

const router = useRouter();

const user = ref({
  firstname: '',
  lastname: '',
  email: '',
  password: '',
  apartment: '',
  role: 'user'
});

const originalEmail = ref('');
const showResetPassword = ref(false);
const showBookingsOversight = ref(false);

watch(
  () => props.selectedUser,
  (newVal) => {
    if (newVal) {
      // Om en användare är vald, fyll formuläret med användarens data
      user.value = { ...newVal, password: '' };
      originalEmail.value = newVal.email;
    } else {
      // Om ingen användare är vald, återställ formuläret
      resetForm();
      originalEmail.value = '';
    }
  },
  { immediate: true }
);

const saveUser = () => {
  if (!user.value.firstname.trim() || !user.value.lastname.trim()) {
    alert("Förnamn och efternamn är obligatoriska.");
    return;
  }
  if (!user.value.email.trim()) {
    alert("E-post är obligatoriskt.");
    return;
  }

  const userData = { ...user.value };

  // Skicka endast lösenord om det har angetts
  if (!userData.password.trim()) {
    delete userData.password;
  }

  // Skicka endast e-post om den har ändrats
  if (user.value.email === originalEmail.value) {
    delete userData.email;
  }

  emit('save-user', userData);

  // Återställ formuläret efter att användaren har sparats
  resetForm();
};

const resetForm = () => {
  user.value = {
    firstname: '',
    lastname: '',
    email: '',
    password: '',
    apartment: '',
    role: 'user'
  };
};

const goToInvoice = () => {
  if (!user.value.id) {
    alert("Användar-id saknas");
    return;
  }
  emit('show-invoice', user.value.id);
};

const showResetPasswordModal = () => {
  showResetPassword.value = true;
};

const closeResetPasswordModal = () => {
  showResetPassword.value = false;
};

const navigateToPickResource = () => {
  router.push({ name: 'PickResource', query: { userId: user.value.id, returnTo: 'Admin' } });
};

const deactivateUser = () => {
  console.log("Avaktivera/aktivera-knappen klickad");
};

const openBookingsOversight = () => {
  showBookingsOversight.value = true;
};

const closeBookingsOversight = () => {
  showBookingsOversight.value = false;
};
</script>

<style scoped>
.user-form {
  padding: 20px;
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  width: 90%;
  max-width: 800px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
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
  width: 100%;
}

button:hover {
  background-color: #2563eb;
}

input, select {
  width: 55%;
  padding: 10px;
  margin: 5px 0;
  border: 1px solid #ccc;
  border-radius: 4px;
  font-size: 1rem;
  box-sizing: border-box;
}

.password-input {
  width: 100% !important;
  padding: 10px !important;
  margin: 5px 0 !important;
  border: 1px solid #ccc !important;
  border-radius: 4px !important;
  font-size: 1rem !important;
  box-sizing: border-box !important;
}

.action-buttons {
  display: flex;
  justify-content: space-between;
  margin-top: 20px;
}

.action-buttons button {
  flex: 1;
  margin: 0 5px;
}

.extra-buttons {
  display: flex;
  justify-content: space-between;
  margin-top: 20px;
}

.extra-buttons button {
  flex: 1;
  margin: 0 5px;
}

.modal {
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
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  width: 90%;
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

.centered-booking-button {
  display: flex;
  justify-content: center;
  margin-top: 20px;
}

.book-button {
  background-color: #10b981;
  padding: 10px 20px;
  font-size: 1rem;
  font-weight: bold;
  border-radius: 8px;
}

.book-button:hover {
  background-color: #059669;
}

.Temp label {
  text-align: center; 
  display: inline-block;
  width: 100%; 
  margin-bottom: 5px; 
}
</style>