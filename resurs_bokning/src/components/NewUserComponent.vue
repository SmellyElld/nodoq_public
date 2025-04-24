<script setup>
import { ref, watch, defineProps, defineEmits, computed } from 'vue';
import { useRouter } from 'vue-router';
import ResetPasswordComponent from "@/components/ResetPasswordComponent.vue";
import BookingsOversightComponent from "@/components/BookingsOversightComponent.vue";

// Definierar props för att ta emot vald användare
const props = defineProps({
  selectedUser: Object
});

// Definierar emits för att skicka händelser till föräldrakomponenten
const emit = defineEmits(['save-user', 'delete-user', 'show-invoice']);

// Använd Vue Router för navigering
const router = useRouter();

// Flagga för att avgöra om det är en ny användare eller en redigering
const isNewUser = ref(true);
// Användarobjektet som ska redigeras eller skapas
const user = ref(createEmptyUser());
// Spara ursprunglig e-post för att upptäcka ändringar
const originalEmail = ref('');
// Kontrollera om lösenordsmodalen ska visas
const showResetPassword = ref(false);
// Kontrollera om bokningsöversiktsmodalen ska visas
const showBookingsOversight = ref(false);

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
    role: 'user'
  };
}

// Övervaka ändringar i vald användare
watch(
  () => props.selectedUser,
  (newVal) => {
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
  },
  { immediate: true }
);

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

// Visar faktura för användaren
const goToInvoice = () => {
  if (!user.value.id) {
    alert("Användar-id saknas");
    return;
  }
  emit('show-invoice', user.value.id);
};

// Visar modal för lösenordsåterställning
const showResetPasswordModal = () => {
  showResetPassword.value = true;
};

// Stänger modal för lösenordsåterställning
const closeResetPasswordModal = () => {
  showResetPassword.value = false;
};

// Navigerar till resurssidan för bokning
const navigateToPickResource = () => {
  router.push({ name: 'PickResource', query: { userId: user.value.id, returnTo: 'Admin' } });
};

// ---- USER STATUS MANAGEMENT ----
// Avaktiverar eller aktiverar en användare
const deactivateUser = () => {
  console.log("Avaktivera/aktivera-knappen klickad");
  // TODO: Implementera logik för att avaktivera/aktivera användare
};

// ---- BOOKINGS OVERSIGHT ----
// Visar bokningsöversiktsmodal
const openBookingsOversight = () => {
  showBookingsOversight.value = true;
};

// Stänger bokningsöversiktsmodal
const closeBookingsOversight = () => {
  showBookingsOversight.value = false;
};
</script>

<template>
  <div class="user-form">
    <div class="header-container">
      <h2 class="form-title">{{ formTitle }}</h2>
      <button 
        v-if="!isNewUser" 
        @click="openBookingsOversight" 
        class="bookings-oversight-button"
      >
        Bokningsöversikt
      </button>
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
    
    <label>Roll</label>
    <select v-model="user.role">
      <option value="user">User</option>
      <option value="administrator">Administrator</option>
    </select>
    
    <div class="action-buttons">
      <button @click="saveUser">{{ isNewUser ? "Lägg till användare" : "Spara ändringar" }}</button>
      <button v-if="!isNewUser" @click="requestDeleteUser">Ta bort</button>
    </div>
    
    <div class="extra-buttons" v-if="!isNewUser">
      <button @click="goToInvoice">Fakturera</button>
      <button @click="showResetPasswordModal">Återställ lösenord</button>
      <button @click="deactivateUser">Avaktivera/aktivera</button>
    </div>

    <div class="centered-booking-button" v-if="!isNewUser">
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

<style scoped>
.user-form {
  padding: 20px;
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  width: 100%;
  height: 100%;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  align-items: center;
  overflow-y: auto;
}

button {
  display: block;
  margin: 10px 0;
  padding: 12px 20px;
  background-color: #3b82f6;
  color: white;
  border: none;
  border-radius: 6px; /* Matchande rundade hörn */
  cursor: pointer;
  width: 100%;
  font-size: 1.3rem;
  transition: background-color 0.3s ease;
}

button:hover {
  background-color: #2563eb;
}

input, select {
  width: clamp(250px, 55%, 600px); /* Responsiv bredd med min/max gränser */
  padding: 12px;
  margin: 8px 0;
  font-size: clamp(1rem, 1.5vw, 1.3rem);
  border: 1px solid #ddd;
  border-radius: 6px; /* Matchande rundade hörn */
  box-sizing: border-box;
}

.password-input {
  width: clamp(250px, 55%, 600px); /* Samma som andra inputs */
  padding: 12px;
  margin: 8px 0;
  font-size: clamp(1rem, 1.5vw, 1.3rem); /* Samma som andra inputs */
  border: 1px solid #ddd;
  border-radius: 6px;
  box-sizing: border-box;
}

.action-buttons {
  display: flex;
  justify-content: space-between;
  margin-top: 20px;
  width: clamp(250px, 55%, 600px);
}

.action-buttons button {
  flex: 1;
  margin: 0 5px;
}

.extra-buttons {
  display: flex;
  justify-content: space-between;
  margin-top: 20px;
  width: clamp(250px, 55%, 600px);
}

.extra-buttons button {
  flex: 1;
  margin: 0 5px;
  min-width: calc(33.33% - 10px); /* Justera bredden för 3 knappar */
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

.book-button {
  background-color: #10b981;
  padding: 10px 20px;
  font-size: 1rem;
  font-weight: bold;
  border-radius: 6px; /* Matchande rundade hörn */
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

.header-container {
  display: flex;
  justify-content: center; /* Centrera innehållet horisontellt */
  align-items: center; /* Centrera innehållet vertikalt */
  gap: 10px; /* Lägg till mellanrum mellan rubriken och knappen */
  margin-bottom: 20px;
}

.form-title {
  font-size: 2rem;
  font-weight: bold;
  margin: 0;
  color: #2c3e50;
  margin-bottom: 1.5rem;
}

.bookings-oversight-button {
  background-color: #10b981;
  color: white;
  padding: 8px 15px; /* Mindre padding för en kompakt knapp */
  border: none;
  border-radius: 6px; /* Matchande rundade hörn */
  cursor: pointer;
  font-size: 1.1rem; /* Mindre textstorlek */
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
  font-size: 1.3rem;
  color: #333;
  margin-bottom: 0.5rem;
}

/* Responsiv design */
@media (max-width: 1200px) {
  input, select, .action-buttons, .extra-buttons {
    width: 65%;
  }

  .password-input {
    width: 65%;
  }
}

@media (max-width: 768px) {
  .user-form {
    padding: 15px;
  }

  input, select, .action-buttons, .extra-buttons {
    width: 80%;
  }

  .password-input {
    width: 80%;
  }
}

@media (max-width: 480px) {
  input, select, .action-buttons, .extra-buttons {
    width: 95%;
  }

  .password-input {
    width: 95%;
  }
}
</style>