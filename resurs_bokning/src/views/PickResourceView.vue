<script setup>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import BookingsComponent from "@/components/BookingsComponent.vue";

const route = useRoute();
const router = useRouter();

const selectedDate = ref(route.query.date || new Date().toISOString().split("T")[0]);
const selectedResource = ref('');
const selectedTime = ref('');

const logBookingDetails = () => {
  if (selectedTime.value) {
    console.log(`Resurs: ${selectedResource.value}`);
    console.log(`Datum: ${selectedDate.value}`);
    console.log(`Tid: ${selectedTime.value}`);
  } else {
    console.log("Vänligen välj en tid innan bokning.");
  }
};

const cancelBooking = () => {
  router.push('/');
};

onMounted(() => {
  if (selectedDate.value && !/^\d{4}-\d{2}-\d{2}$/.test(selectedDate.value)) {
    selectedDate.value = new Date().toISOString().split("T")[0];
  }
});
</script>

<template>
  <div class="booking-container">
    <h2>Boka tid</h2>
    
    <BookingsComponent :selectedDate="selectedDate" v-model:time="selectedTime" />

    <div class="resource-selector">
      <select v-model="selectedResource" class="resource-dropdown">
        <option value="" disabled>Välj resurs</option>
        <option value="Bastu">Bastu</option>
        <option value="Gym">Gym</option>
        <option value="Spa">Spa</option>
      </select>
    </div>

    <button @click="logBookingDetails" class="booking-button">Boka</button>
    <button @click="cancelBooking" class="cancel-button">Avbryt</button>
  </div>
</template>

<style scoped>
.booking-container {
  max-width: 500px;
  margin: auto;
  padding: 20px;
  background: #ffffff;
  border-radius: 12px;
  box-shadow: 0 6px 10px rgba(0, 0, 0, 0.1);
  font-family: Arial, sans-serif;
}

h2 {
  text-align: center;
  margin-bottom: 15px;
  color: #333;
}

.resource-selector {
  margin-bottom: 20px;
}

.resource-dropdown {
  background: #fff;
  border: 2px solid #ff7b00;
  padding: 5px 10px;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
  font-size: 14px;
}

.cancel-button, .booking-button {
  padding: 10px 20px;
  margin: 10px;
  border: none;
  border-radius: 6px;
  font-size: 14px;
  cursor: pointer;
}

.cancel-button {
  background: #dc3545;
  color: white;
}

.cancel-button:hover {
  background: #c82333;
}

.booking-button {
  background: #28a745;
  color: white;
}

.booking-button:hover {
  background: #218838;
}
</style>
