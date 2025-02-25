<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();

const selectedDate = ref(route.query.date || new Date().toISOString().split('T')[0]);
const selectedResource = ref("Bastu");

const timeSlots = ref([
  "00:00", "02:00", "04:00", "06:00", "08:00", "10:00", "12:00",
  "14:00", "16:00", "18:00"
]);

const bookings = ref([]);

const isBooked = (time) => {
  return bookings.value.some(booking => booking.time === time);
};

const toggleBooking = (time) => {
  const index = bookings.value.findIndex(booking => booking.time === time);
  if (index === -1) {
    bookings.value.push({ time });
  } else {
    bookings.value.splice(index, 1);
  }
};

onMounted(() => {
  selectedDate.value = route.query.date || new Date().toISOString().split('T')[0];
});
</script>

<template>
  <div class="booking-container">
    <div class="header">
      <button class="menu-button">meny</button>
      <h2>Välj resurs</h2>
    </div>

    <div class="resource-selector">
      <span>Resurs:</span>
      <button class="resource-button">{{ selectedResource }}</button>
    </div>

    <div class="booking-table">
      <div class="time-column">
        <div v-for="time in timeSlots" :key="time" class="time-label">{{ time }}</div>
      </div>

      <div class="days-grid">
        <div class="day-column">
          <div class="day-label">{{ new Date(selectedDate.value).toLocaleDateString() }}</div>
          <div v-for="time in timeSlots" :key="time" 
               class="time-slot" 
               :class="{ booked: isBooked(time) }"
               @click="toggleBooking(time)">
          </div>
        </div>
      </div>
    </div>

    <div class="description">
      <p>Beskrivning</p>
      <button class="cancel-button">Avboka</button>
      <button class="booking-button">Boka/updatera</button>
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

.menu-button {
  padding: 5px 10px;
  background: #eee;
  border: 1px solid #ccc;
  border-radius: 4px;
  cursor: pointer;
}

.resource-selector {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 5px;
  margin-bottom: 10px;
}

.resource-button {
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
  cursor: pointer;
}

.time-slot.booked {
  background: orange;
}

.description {
  text-align: center;
  margin-top: 10px;
}

.cancel-button, .booking-button {
  padding: 5px 10px;
  margin: 5px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.cancel-button {
  background: #ff4444;
  color: white;
}

.booking-button {
  background: #4CAF50;
  color: white;
}
</style>