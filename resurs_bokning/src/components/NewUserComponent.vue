<template>
    <div class="user-form">
      <h2>{{ selectedUser ? "Redigera Användare" : "Skapa Användare" }}</h2>
      
      <label>Förnamn</label>
      <input v-model="user.firstname" type="text" placeholder="Ange förnamn" />
      
      <label>Efternamn</label>
      <input v-model="user.lastname" type="text" placeholder="Ange efternamn" />
      
      <label>E-post</label>
      <input v-model="user.email" type="email" placeholder="Ange e-post" />
      
      <!-- Visa lösenordsfältet endast om det är en ny användare -->
      <div v-if="!selectedUser">
        <label>Lösenord</label>
        <input v-model="user.password" type="password" placeholder="Ange lösenord" />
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
        <button @click="navigateToPickResource">Boka</button> <!-- Uppdaterad knapp -->
      </div>
  
      <!-- Modal för ResetPasswordComponent -->
      <div v-if="showResetPassword" class="modal">
        <div class="modal-content">
          <!-- Skicka userId som prop -->
          <ResetPasswordComponent :userId="user.id" />
          <button @click="closeResetPasswordModal">Stäng</button>
        </div>
      </div>
  
      <!-- Modal för BookingsComponent -->
      <div v-if="showBookingComponent" class="modal">
        <div class="modal-content">
          <!-- Skicka userId som prop -->
          <BookingsComponent :userId="user.id" />
          <button @click="closeBookingComponent">Stäng</button>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  import { ref, watch, defineProps, defineEmits } from 'vue';
  import { useRouter } from 'vue-router';
  import ResetPasswordComponent from "@/components/ResetPasswordComponent.vue";
  import BookingsComponent from "@/components/BookingsComponent.vue";
  
  const props = defineProps({
    selectedUser: Object
  });
  
  const emit = defineEmits(['save-user', 'delete-user', 'show-invoice']);
  
  const router = useRouter();
  
  const user = ref({
    firstname: '',
    lastname: '',
    email: '',
    password: '', // Lägg till lösenord
    apartment: '',
    role: 'user'
  });
  
  const originalEmail = ref('');
  
  const showResetPassword = ref(false);
  const showBookingComponent = ref(false);
  
  watch(
    () => props.selectedUser,
    (newVal) => {
      if (newVal) {
        user.value = { ...newVal, password: '' }; // Återställ lösenord vid redigering
        originalEmail.value = newVal.email; // Spara original e-post
      } else {
        user.value = {
          firstname: '',
          lastname: '',
          email: '',
          password: '', // Återställ lösenord
          apartment: '',
          role: 'user'
        };
        originalEmail.value = ''; // Återställ original e-post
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
  };
  
  const goToInvoice = () => {
    if (!user.value.id) {
      alert("Användar-id saknas");
      return;
    }
    // Emit an event to show the invoice modal
    emit('show-invoice', user.value.id);
  };
  
  const showResetPasswordModal = () => {
    showResetPassword.value = true;
  };
  
  const closeResetPasswordModal = () => {
    showResetPassword.value = false;
  };
  
  const openBookingComponent = () => {
    showBookingComponent.value = true; // Öppna bokningsmodulen
  };
  
  const closeBookingComponent = () => {
    showBookingComponent.value = false; // Stäng bokningsmodulen
  };
  
  const navigateToPickResource = () => {
    // Navigera till PickResource och skicka med userId som query-param
    router.push({ name: 'PickResource', query: { userId: user.value.id, returnTo: 'Admin' } });
  };
  
  const deactivateUser = () => {
    console.log("Avaktivera/aktivera-knappen klickad");
  };
  </script>
  
  <style scoped>
  .user-form {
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
  }
  
  .modal-content {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    width: 400px;
  }
  </style>
