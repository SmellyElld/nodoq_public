
<script setup>
import { ref } from "vue";
import { useUserStore } from "@/stores/userStore";
import ConfirmationDialog from "@/components/ConfirmationDialog.vue";
import { useAuthStore } from "@/stores/authStore";

const userStore = useUserStore();

const newPassword = ref("");
const newPasswordAgain = ref("");
const errorMessage = ref("");
const successMessage = ref("");
const dialogOpen = ref(false);

const resetPassword = () => {
    if (newPassword.value.trim() === "") {
        errorMessage.value = "lösenordet kan inte vara tomt.";
        successMessage.value = "";
        return;
    }

    if (newPassword.value !== newPasswordAgain.value) {
        errorMessage.value = "Lösenorden matchar inte.";
        successMessage.value = "";
        return;
    }

    userStore.setCurrentUserPassword(newPassword.value)
        .then(() => {
            useAuthStore().logout();
            dialogOpen.value = false;
        })
        .catch((error) => {
            errorMessage.value = "Ett fel uppstod: " + error;
            successMessage.value = "";
        });
};
</script>

<template>
    <ConfirmationDialog 
        :is-open="dialogOpen"
        title="Byt lösenord?"
        message="Är du säker att du vill byta ditt lösenord? Du kommer att loggas ut"
        confirm-text="Byt lösenord"
        @confirm="() => {resetPassword(); dialogOpen = false; }"
        @cancel="() => dialogOpen = false"
    />
    <div class="reset-password-form">
        <label for="password">Nytt lösenord</label>
        <input
            id="password"
            v-model="newPassword"
            type="password"
            placeholder="Ange nytt lösenord"
            autocomplete="new-password"
        />
        <label for="password">Nytt lösenord igen</label>
        <input
            id="passwordTest"
            v-model="newPasswordAgain"
            type="password"
            placeholder="Ange nytt lösenord igen"
        />
        <p class="description">Du kommer att loggas ut efter du har bytt lösenord</p>
        <div class="bottom-container">
        <p v-if="errorMessage" class="error">{{ errorMessage }}</p>
        <p v-if="successMessage" class="success">{{ successMessage }}</p>
        <button @click="dialogOpen = true">Byt lösenord</button>
        </div>
    </div>
</template>

<style scoped>
.reset-password-form {
    display: flex;
    flex-direction: column;
    padding: 20px;
    background: white;
    border-radius: 8px;
    text-align: center;
    max-width: 400px;
    margin: auto;
    padding: 20px;
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    font-family: Arial, sans-serif;
    margin-top: 50vh;
    transform: translateY(calc(130%/2 * -1));
}

label {
  display: block;
  margin-bottom: 10px;
  font-weight: bold;
}

.description {
  text-align: left;
  padding-left: 0.5rem;
  padding-right: 0.5rem;
}

input {
  width: 100%;
  padding: 10px;
  margin-bottom: 20px;
  border: 1px solid #ccc;
  border-radius: 4px;
}

.bottom-container {
  margin-top: 2rem;
}

button {
  padding: 10px 20px;
  background-color: #f87171;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  width: 100%;
}

button:hover {
  background-color: #ef4444;
}

.error {
  color: red;
  margin-bottom: 10px;
}

.success {
  color: green;
  margin-bottom: 10px;
}
</style>
