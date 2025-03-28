<script setup>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import BookingsComponent from "@/components/BookingsComponent.vue";

const route = useRoute();
const router = useRouter();

const selectedDate = ref(route.query.date || new Date().toISOString().split("T")[0]);
const selectedResource = ref('');
const selectedTime = ref(''); // Assume selectedTime is a string in the format "05:00 - 06:00"

// Dummy resources matching those in BookingsComponent
const resources = ref([
  { id: 101, name: "Bastu" },
  { id: 102, name: "Gym" },
  { id: 103, name: "Spa" }
]);

const logBookingDetails = () => {
  const resource = resources.value.find(r => r.name === selectedResource.value);
  if (selectedTime.value && resource) {
    console.log(`Resurs-id: ${resource.id}, Resurs: ${resource.name}, Datum: ${selectedDate.value}, Tid: ${selectedTime.value}`);
  } else {
    console.log("Vänligen välj en tid och resurs innan bokning.");
  }
};

const cancelBooking = () => {
  router.push('/');
};

const userId = route.query.userId; // Hämta userId från query-param
const returnTo = route.query.returnTo || null; // Hämta returnTo från query-param

const completeBooking = () => {
  // Logik för att slutföra bokningen
  console.log(`Bokning slutförd för användare med ID: ${userId}`);

  // Navigera tillbaka till returnTo (t.ex. AdminView)
  if (returnTo) {
    router.push({ name: returnTo });
  }
};

onMounted(() => {
  if (selectedDate.value && !/^\d{4}-\d{2}-\d{2}$/.test(selectedDate.value)) {
    selectedDate.value = new Date().toISOString().split("T")[0];
  }
  console.log(`Användar-ID: ${userId}`);
});
</script>

<template>
  <div class="booking-container">
    <h2>Boka tid</h2>
    
    <BookingsComponent :selectedDate="selectedDate" v-model:time="selectedTime" />
    <button @click="completeBooking">Slutför bokning</button>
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
