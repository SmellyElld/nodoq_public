
<script setup>
import { ref } from "vue";
import { useUserStore } from "@/stores/userStore";
import { defineProps } from "vue";
import ConfirmationDialog from "@/components/ConfirmationDialog.vue";

const userStore = useUserStore();

// Ta emot användarens ID som en prop
const props = defineProps({
  userId: {
    type: Number,
    required: true,
  },
});

const newPassword = ref("");
const newPasswordAgain = ref("");
const errorMessage = ref("");
const successMessage = ref("");
const dialogOpen = ref(false);

const resetPassword = async () => {
  if (newPassword.value.trim() === "") {
    errorMessage.value = "Temporärt lösenord kan inte vara tomt.";
    successMessage.value = "";
    return;
  }

  if (newPassword.value !== newPasswordAgain.value) {
    errorMessage.value = "Lösenorden matchar inte.";
    successMessage.value = "";
    return;
  }

  try {
    // Använd befintlig updateUser-funktion för att uppdatera lösenordet
    await userStore.updateUser(
      { password: newPassword.value },
      props.userId
    );
    successMessage.value = "Lösenordet har uppdaterats.";
    errorMessage.value = "";
    newPassword.value = "";
    newPasswordAgain.value = "";

  } catch (error) {
    errorMessage.value = "Ett fel uppstod: " + error;
    successMessage.value = "";
  }
};
</script>

<template>
  <ConfirmationDialog 
    :is-open="dialogOpen"
    title="Återställ lösenord"
    message="Är du säker att du vill återställa lösenordet? Användaren kommer inte längre kunna logga in med det nuvarande lösenordet"
    confirm-text="Byt lösenord"
    @confirm="() => {resetPassword(); dialogOpen = false; }"
    @cancel="() => dialogOpen = false"
  />
  <div class="reset-password-form">
    <label for="password">Temporärt lösenord</label>
    <input
      id="password"
      v-model="newPassword"
      type="password"
      placeholder="Ange nytt lösenord"
      autocomplete="off"
    />
    <label for="password">Temporärt lösenord igen</label>
    <input
      id="passwordTest"
      v-model="newPasswordAgain"
      type="password"
      placeholder="Ange nytt lösenord igen"
      autocomplete="off"
    />
    <p class="description">Detta lösenord är endast temporärt, detta betyder att användaren kommer behöva byta lösenord då den loggar in. Att återställa lösenorder resulterar också i att användaren tappar åtkommst till kontot</p>
    <div class="bottom-container">
      <p v-if="errorMessage" class="error">{{ errorMessage }}</p>
      <p v-if="successMessage" class="success">{{ successMessage }}</p>
      <button @click="dialogOpen = true">Återställ</button>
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
  height: 100%;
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
  margin-top: auto;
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
