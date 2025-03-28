<template>
  <div class="reset-password-form">
    <h2>Återställ lösenord</h2>
    <label for="password">Temporärt lösenord</label>
    <input
      id="password"
      v-model="newPassword"
      type="password"
      placeholder="Ange nytt lösenord"
    />
    <button @click="resetPassword">Återställ</button>
    <p v-if="errorMessage" class="error">{{ errorMessage }}</p>
    <p v-if="successMessage" class="success">{{ successMessage }}</p>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { useUserStore } from "@/stores/userStore";
import { defineProps } from "vue";

const userStore = useUserStore();

// Ta emot användarens ID som en prop
const props = defineProps({
  userId: {
    type: Number,
    required: true,
  },
});

const newPassword = ref("");
const errorMessage = ref("");
const successMessage = ref("");

const resetPassword = async () => {
  if (newPassword.value.trim() === "") {
    errorMessage.value = "Lösenord kan inte vara tomt.";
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
    newPassword.value = ""; // Rensa fältet efter framgång
  } catch (error) {
    errorMessage.value = "Ett fel uppstod: " + error;
    successMessage.value = "";
  }
};
</script>

<style scoped>
.reset-password-form {
  padding: 20px;
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  text-align: center;
}

label {
  display: block;
  margin-bottom: 10px;
  font-weight: bold;
}

input {
  width: 100%;
  padding: 10px;
  margin-bottom: 20px;
  border: 1px solid #ccc;
  border-radius: 4px;
}

button {
  padding: 10px 20px;
  background-color: #f87171;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

button:hover {
  background-color: #ef4444;
}

.error {
  color: red;
  margin-top: 10px;
}

.success {
  color: green;
  margin-top: 10px;
}
</style>
