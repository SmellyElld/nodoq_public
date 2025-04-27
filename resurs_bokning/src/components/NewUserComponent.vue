<script setup>
import { ref, watch, defineProps, defineEmits, computed } from 'vue';
import ResetPasswordComponent from "@/components/ResetPasswordComponent.vue";
import ModalComponent from './ModalComponent.vue';
import InvoiceComponent from './InvoiceComponent.vue';
import AdminBookingComponent from './AdminBookingComponent.vue';
import ListBookingsComponent from './ListBookingsComponent.vue';
import { useUserStore } from '@/stores/userStore';

// Definierar props för att ta emot vald användare
const props = defineProps({
  selectedUser: Object
});

// Definierar emits för att skicka händelser till föräldrakomponenten
const emit = defineEmits(['save-user', 'delete-user', 'enable-user', 'disable-user']);

const isCurrentUser = ref(false);
// Flagga för att avgöra om det är en ny användare eller en redigering
const isNewUser = ref(true);
// Användarobjektet som ska redigeras eller skapas
const user = ref(createEmptyUser());
// Spara ursprunglig e-post för att upptäcka ändringar
const originalEmail = ref('');
// Kontrollera om lösenordsmodalen ska visas
const showResetPassword = ref(false);
// Kontrollera om bokningsöversiktsmodalen ska visas
const showInvoice = ref(false);

const showBookingComp = ref(false);

const showBookingsList = ref(false);

// Beräkna formulärets titel baserat på om det är en ny användare eller redigering
const formTitle = computed(() => {
  return isNewUser.value ? "Skapa Användare" : "Redigera Användare";
});

// Skapa ett tomt användarobjekt för nya användare
function createEmptyUser() {
  return {
    firstname: '',
    lastname: '',
    email: '',
    password: '',
    apartment: '',
    isActive: true,
    role: 'user'
  };
}

// Övervaka ändringar i vald användare
watch(() => props.selectedUser, (newVal) => {
  if (newVal && (newVal.id == useUserStore().getCurrentUser()?.id)) {
    isCurrentUser.value = true;
  } else {
    isCurrentUser.value = false;
  }

  if (newVal) {
    // Redigera befintlig användare
    isNewUser.value = false;
    user.value = { ...newVal, password: '' };
    originalEmail.value = newVal.email;
  } else {
    // Skapa ny användare
    isNewUser.value = true;
    user.value = createEmptyUser();
    originalEmail.value = '';
  }
},{ immediate: true });

// Spara användaren (ny eller uppdaterad)
const saveUser = () => {
  // Validera att obligatoriska fält är ifyllda
  if (!user.value.firstname.trim() || !user.value.lastname.trim()) {
    alert("Förnamn och efternamn är obligatoriska.");
    return;
  }
  if (!user.value.email.trim()) {
    alert("E-post är obligatoriskt.");
    return;
  }

  delete user.value.isActive;
  const userData = { ...user.value };

  // Skicka endast lösenord om det har angetts
  if (!userData.password.trim()) {
    delete userData.password;
  }

  // Skicka endast e-post om den har ändrats
  if (user.value.email === originalEmail.value) {
    delete userData.email;
  }

  // Skicka användardata till föräldrakomponenten
  emit('save-user', userData);

  // Återställ endast om det var en ny användare
  if (isNewUser.value) {
    user.value = createEmptyUser();
  }
};

// Begär bekräftelse för borttagning av användare
const requestDeleteUser = () => {
  emit('delete-user', user.value.id);
};

// Visar modal för lösenordsåterställning
const showResetPasswordModal = () => {
  showResetPassword.value = true;
};

const showInvoiceModal = () => {
  showInvoice.value = true;
}

const showBookingCompModal = () => {
  showBookingComp.value = true;
}

const showBookingsListModal = () => {
  showBookingsList.value = true;
}

// ---- USER STATUS MANAGEMENT ----
const userActivation = (active) => {
  if (active) {
    emit('enable-user', props.selectedUser.id);
  } else {
    emit('disable-user', props.selectedUser.id);
  }
}
</script>

<template>
  <div class="user-form">
    <div class="header-container">
      <h2 class="form-title">{{ formTitle }}</h2>
    </div>
    
    <label>Förnamn</label>
    <input v-model="user.firstname" type="text" placeholder="Ange förnamn" />
    
    <label>Efternamn</label>
    <input v-model="user.lastname" type="text" placeholder="Ange efternamn" />
    
    <label>E-post</label>
    <input v-model="user.email" type="email" placeholder="Ange e-post" />
    
    <div v-if="isNewUser" class="temp-password-container">
      <label>Temporärt Lösenord</label>
      <input v-model="user.password" type="password" placeholder="Ange lösenord" class="password-input" />
    </div>
    
    <label>Lägenhet</label>
    <input v-model="user.apartment" type="text" placeholder="Ange lägenhet" />
    
    <label v-if="!isCurrentUser">Roll</label>
    <select v-model="user.role" v-if="!isCurrentUser">
      <option value="user">User</option>
      <option value="administrator">Administrator</option>
    </select>
    
    <div class="buttons-container">
      <div class="extra-buttons" v-if="!isNewUser">
        <button @click="showInvoiceModal">Fakturera</button>
        <button @click="showResetPasswordModal" v-if="!isCurrentUser">Återställ lösenord</button>
        <button @click="userActivation(!user.isActive)" v-if="!isCurrentUser">{{ props.selectedUser.isActive ? 'Avaktivera' : 'Aktivera' }}</button>
        <button @click="showBookingCompModal" class="book-button" v-if="!isCurrentUser">Boka</button>
        <button @click="showBookingsListModal">Visa bokningar</button>
      </div>
      <div class="action-buttons">
        <button @click="saveUser">{{ isNewUser ? "Lägg till användare" : "Spara ändringar" }}</button>
        <button v-if="!isNewUser && !isCurrentUser" @click="requestDeleteUser">Ta bort</button>
      </div>
    </div>

    <!--Reset password modal-->
    <ModalComponent v-model="showResetPassword" modalTitle="Återställ lösenord">
      <ResetPasswordComponent :userId="user.id" />
    </ModalComponent>

    <!-- Invoice Modal -->
    <ModalComponent v-model="showInvoice" modalTitle="Faktura">
        <InvoiceComponent :userId="user.id" :is-admin="true"/>
    </ModalComponent>

    <!--Book for user -->
    <ModalComponent v-model="showBookingComp" modalTitle="Boka">
      <AdminBookingComponent :userId="user.id"/>
    </ModalComponent>

    <!--Show bookings-->
    <ModalComponent v-model="showBookingsList" modalTitle="Bokningar">
      <ListBookingsComponent :userId="user.id" />
    </ModalComponent>
  </div>
</template>

<style scoped>
.user-form {
  min-height: 100%;
  background: white;
  width: 100%;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  align-items: center;
}

button {
  width: calc(50% - 0.5rem);
  height: 3rem;
  padding: 12px 20px;
  margin: 10px 0;
  border: none;
}

input, select {
  width: clamp(250px, 55%, 600px); /* Responsiv bredd med min/max gränser */
  padding: 12px;
  margin: 8px 0;
  border: 1px solid #ddd;
  border-radius: 6px; /* Matchande rundade hörn */
  box-sizing: border-box;
}

.password-input {
  width: clamp(250px, 55%, 600px); /* Samma som andra inputs */
  padding: 12px;
  margin: 8px 0;
  border: 1px solid #ddd;
  border-radius: 6px;
  box-sizing: border-box;
}

.buttons-container {
  margin-top: auto;
  width: 100%;
}

.action-buttons {
  display: flex;
  justify-content: space-between;
  margin-top: 0.5rem;
  width: 100%;
}

.action-buttons button {
  flex: 1;
  margin: 0 5px;
}

.extra-buttons {
  display: flex;
  justify-content: space-between;
  margin-top: 20px;
  width: 100%;
}

.extra-buttons button {
  flex: 1;
  margin: 0 5px;
  width: calc(100% / 4 - 10px);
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
  border-radius: 8px; /* Matchande rundade hörn */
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
  border-radius: 6px; /* Matchande rundade hörn */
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

.Temp label {
  text-align: center; 
  display: inline-block;
  width: 100%; 
  margin-bottom: 5px; 
}

.header-container {
  display: flex;
  justify-content: center; /* Centrera innehållet horisontellt */
  align-items: center; /* Centrera innehållet vertikalt */
  gap: 10px; /* Lägg till mellanrum mellan rubriken och knappen */
  margin-bottom: 20px;
}

.form-title {
  font-weight: bold;
  color: #34495e;
  margin-bottom: 1rem;
  text-align: center;
}

.bookings-oversight-button {
  background-color: #10b981;
  color: white;
  padding: 8px 15px; /* Mindre padding för en kompakt knapp */
  border: none;
  border-radius: 6px; /* Matchande rundade hörn */
  cursor: pointer;  
  font-weight: bold;
  transition: background-color 0.3s ease;
  width: auto; /* Gör knappen så bred som dess innehåll */
}

.bookings-oversight-button:hover {
  background-color: #059669;
}

.temp-password-container {
  width: 100%;
  display: flex;
  flex-direction: column;
  align-items: center;
  margin: 5px 0;
}

label {
  color: #333;
  margin-bottom: 0.5rem;
}

/* Responsiv design */
@media (max-width: 1200px) {
  input, select, .password-input {
    width: 65%;
  }
}

@media (max-width: 750px) {
  input, select, .password-input {
    width: 100%;
  }
}

</style>