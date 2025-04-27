<script setup>
const message = defineModel('message', {
  type: String,
  default: ''
});
</script>

<template>
  <div>
    <div v-if="message != ''" class="message-overlay" @click="message = ''"></div>
    
    <div v-if="message != ''" class="message-container">
      <div class="message-text">{{ message }}</div>
      <button @click="message = ''" class="ok-button">OK</button>
    </div>
  </div>
</template>

<style scoped>
.message-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.4);
  backdrop-filter: blur(5px);
  -webkit-backdrop-filter: blur(5px);
  z-index: 999;
}

.message-container {
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  padding: 25px 20px;
  background-color: white;
  color: black;
  border-radius: 8px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
  z-index: 1000;
  min-width: 300px;
  text-align: center;
  font-size: 1.2rem;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.message-text {
  margin-bottom: 20px;
}

.ok-button {
  background-color: white;
  color: black;
  border: none;
  border-radius: 4px;
  padding: 8px 30px;
  font-size: 1rem;
  font-weight: bold;
  cursor: pointer;
  transition: background-color 0.2s;
  text-transform: uppercase;
  margin-top: 5px;
}

.ok-button:hover {
  background-color: #eee;
}
</style>
