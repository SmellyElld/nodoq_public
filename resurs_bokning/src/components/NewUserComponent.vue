<template>
  <div class="user-form">
    <h2>{{ selectedUser ? "Redigera Användare" : "Skapa Användare" }}</h2>
    
    <label>Namn</label>
    <input v-model="user.name" type="text" />
    
    <label>E-post</label>
    <input v-model="user.email" type="email" />
    
    <label>Lösenord</label>
    <input v-model="user.password" type="password" />
    
    <label>Lägenhet</label>
    <input v-model="user.apartment" type="text" />
    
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
    </div>

    <!-- Modal för ResetPasswordComponent -->
    <div v-if="showResetPassword" class="modal">
      <div class="modal-content">
        <ResetPasswordComponent />
        <button @click="closeResetPasswordModal">Stäng</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch, defineProps, defineEmits } from 'vue';
import { useRouter } from 'vue-router';
import ResetPasswordComponent from "@/components/ResetPasswordComponent.vue";

const props = defineProps({
  selectedUser: Object
});

const emit = defineEmits(['save-user', 'delete-user', 'show-reset-password']);

const router = useRouter();

const user = ref({
  name: '',
  email: '',
  password: '',
  apartment: '',
  role: 'user'
});

const showResetPassword = ref(false);

watch(
  () => props.selectedUser,
  (newVal) => {
    if (newVal) {
      user.value = { ...newVal };
    } else {
      user.value = {
        name: '',
        email: '',
        password: '',
        apartment: '',
        role: 'user'
      };
    }
  },
  { immediate: true }
);

const saveUser = () => {
  emit('save-user', user.value);
};

const goToInvoice = () => {
  router.push({ name: 'Adminfakturaview' });
};

const showResetPasswordModal = () => {
  showResetPassword.value = true;
};

const closeResetPasswordModal = () => {
  showResetPassword.value = false;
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
