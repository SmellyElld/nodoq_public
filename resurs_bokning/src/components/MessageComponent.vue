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
      {{ message }}
      <button @click="message = ''" class="close-button">&times;</button>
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
  padding: 20px 40px 20px 20px;
  background-color: #ffffff;
  color: black;
  border-radius: 8px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
  z-index: 1000;
  min-width: 300px;
  text-align: center;
  font-size: 1.2rem;
}

.close-button {
  position: absolute;
  top: 5px;
  right: 10px;
  background: none;
  border: none;
  color: white;
  font-size: 1.5rem;
  font-weight: bold;
  cursor: pointer;
}
</style>
