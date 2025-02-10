<script setup>
import { ref } from 'vue';

const email = ref('');
const oldPassword = ref('');
const newPassword = ref('');

const handleChangePassword = () => {
  // This is where you would handle the password change functionality
  console.log('Email:', email.value);
  console.log('Old Password:', oldPassword.value);
  console.log('New Password:', newPassword.value);
};
</script>

<template>
  <div class="change-password-container">
    <h1>Change Password</h1>
    <form @submit.prevent="handleChangePassword" class="change-password-form">
      <div class="form-group">
        <label for="email">Email:</label>
        <input
          type="email"
          id="email"
          v-model="email"
          placeholder="Enter your email"
          required
        />
      </div>
      <div class="form-group">
        <label for="oldPassword">Current Password:</label>
        <input
          type="password"
          id="oldPassword"
          v-model="oldPassword"
          placeholder="Enter your current password"
          required
        />
      </div>
      <div class="form-group">
        <label for="newPassword">New Password:</label>
        <input
          type="password"
          id="newPassword"
          v-model="newPassword"
          placeholder="Enter your new password"
          required
        />
      </div>
      <button type="submit" class="change-button">Change Password</button>
    </form>
  </div>
</template>

<style scoped>
.change-password-container {
  max-width: 400px;
  margin: 0 auto;
  padding: 20px;
  border: 1px solid #ccc;
  border-radius: 5px;
  background-color: #f9f9f9;
}

.change-password-form {
  display: flex;
  flex-direction: column;
}

.form-group {
  margin-bottom: 15px;
}

label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
}

input {
  width: 100%;
  padding: 8px;
  box-sizing: border-box;
  border: 1px solid #ccc;
  border-radius: 4px;
}

.change-button {
  padding: 10px;
  background-color: #28a745;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.change-button:hover {
  background-color: #218838;
}
</style>