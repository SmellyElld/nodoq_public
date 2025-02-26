<script setup>
import { ref } from 'vue';

// Days of the week and time slots
const daysOfWeek = ref(["Ons", "Tor", "Fre", "Lör", "Sön", "Mån", "Tis"]);
const timeSlots = ref([
  "01:00", "02:00", "03:00", "04:00", "05:00", "06:00", "07:00",
  "08:00", "09:00", "10:00", "11:00", "12:00", "13:00", "14:00",
  "15:00", "16:00", "17:00", "18:00", "19:00", "20:00", "21:00",
  "22:00", "23:00", "24:00"
]);

// Available resources (e.g., "Bastu 1", "Laddare", etc.)
const resources = ref(['Bastu 1', 'Bastu 2', 'Tvättstuga', 'Laddare']);
const selectedResource = ref('');

// Sample bookings data for each resource
const bookings = ref({
  'Bastu 1': [
    { day: "Ons", time: "09:00" },
    { day: "Tor", time: "14:00" },
    { day: "Fre", time: "18:00" }
  ],
  'Bastu 2': [
    { day: "Sön", time: "10:00" },
    { day: "Mån", time: "21:00" }
  ],
  'Tvättstuga': [
    { day: "Lör", time: "13:00" },
    { day: "Tis", time: "19:00" }
  ],
  'Laddare': [
    { day: "Mån", time: "12:00" },
    { day: "Tor", time: "17:00" }
  ]
});

// Function to check if a time slot is booked for a selected resource
const isBooked = (day, time) => {
  if (selectedResource.value) {
    return bookings.value[selectedResource.value]?.some(booking => booking.day === day && booking.time === time);
  }
  return false;
};
</script>

<template>
  <div class="booking-container">
    <div class="header">
      <h2>Bokningsläge</h2>
    </div>

    <div class="resource-selector">
      <span>Resurs:</span>
      <!-- Select resource from available resources -->
      <select v-model="selectedResource" class="resource-dropdown">
        <option disabled value="">Välj resurs</option>
        <option v-for="resource in resources" :key="resource" :value="resource">
          {{ resource }}
        </option>
      </select>
    </div>

    <!-- Booking Table only shows if a resource is selected -->
    <div v-if="selectedResource" class="booking-table">
      <div class="time-column">
        <div v-for="time in timeSlots" :key="time" class="time-label">{{ time }}</div>
      </div>

      <div class="days-grid">
        <div v-for="day in daysOfWeek" :key="day" class="day-column">
          <div class="day-label">{{ day }}</div>
          <div v-for="time in timeSlots" :key="time" 
               class="time-slot" 
               :class="{ booked: isBooked(day, time) }">
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.booking-container {
  max-width: 350px;
  margin: auto;
  padding: 10px;
  background: #ffffff;
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  font-family: Arial, sans-serif;
}

.header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 10px;
}

.resource-selector {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 5px;
  margin-bottom: 10px;
}

.resource-dropdown {
  background: orange;
  color: white;
  border: none;
  padding: 5px 10px;
  border-radius: 4px;
  font-weight: bold;
  cursor: pointer;
}

.booking-table {
  display: flex;
}

.time-column {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding-right: 5px;
}

.time-label {
  font-size: 12px;
  padding: 2px 0;
}

.days-grid {
  display: flex;
  flex-grow: 1;
}

.day-column {
  display: flex;
  flex-direction: column;
  align-items: center;
  flex-grow: 1;
}

.day-label {
  font-weight: bold;
  margin-bottom: 2px;
}

.time-slot {
  width: 20px;
  height: 15px;
  margin: 2px;
  border-radius: 3px;
  background: #f1f1f1;
}

.booked {
  background: orange;
}
</style>
