<script setup>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";  // För navigation
import BookingsComponent from "@/components/BookingsComponent.vue";  // Importera bokningskomponenten

// Hämta query-parametern från URL
const route = useRoute();
const router = useRouter();  // För att navigera tillbaka

const selectedDate = ref(route.query.date || new Date().toISOString().split("T")[0]);
const selectedResource = ref('Bastu');  // För resursval
const selectedTime = ref('');  // För tidval, inte hårdkodat längre

// Funktion för att logga bokningsinformationen
const logBookingDetails = () => {
  if (selectedTime.value) {
    console.log(`Resurs: ${selectedResource.value}`);
    console.log(`Datum: ${selectedDate.value}`);
    console.log(`Tid: ${selectedTime.value}`);
  } else {
    console.log("Vänligen välj en tid innan bokning.");
  }
};

// Navigera tillbaka till hemsidan om användaren avbryter
const cancelBooking = () => {
  router.push('/');  // Navigerar tillbaka till hemsidan
};

onMounted(() => {
  console.log("Query date from URL:", route.query.date); // Debuggning
  console.log("Selected date in PickResource:", selectedDate.value);  // Debuggning

  if (selectedDate.value && !/^\d{4}-\d{2}-\d{2}$/.test(selectedDate.value)) {
    console.error("Invalid date format in URL:", selectedDate.value);  // Debugging
    selectedDate.value = new Date().toISOString().split("T")[0]; // Fallback till dagens datum
  }
});
</script>

<template>
  <div class="booking-container">
    <h2>Boka tid</h2>
    
    <!-- Skicka selectedDate och selectedTime som props till BookingsComponent -->
    <BookingsComponent :selectedDate="selectedDate" v-model:time="selectedTime" />

    <!-- Dropdown för att välja resurs -->
    <div class="resource-selector">
      <select v-model="selectedResource" class="resource-dropdown">
        <option value="Bastu">Bastu</option>
        <option value="Gym">Gym</option>
        <option value="Spa">Spa</option>
        <!-- Lägg till fler resurser om behövs -->
      </select>
    </div>


    <!-- Avbryt knapp som navigerar tillbaka till startsidan -->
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
