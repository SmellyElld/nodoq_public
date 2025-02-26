<script setup>
import { ref } from 'vue';

const daysOfWeek = ref(["Ons", "Tor", "Fre", "Lör", "Sön", "Mån", "Tis"]);
const timeSlots = ref([
  "00:00", "02:00", "04:00", "06:00", "08:00", "10:00", "12:00",
  "14:00", "16:00", "18:00"
]);

// Dummy-data för bokningar
const bookings = ref([
  { day: "Mån", time: "08:00", resource: "Bastu" },
  { day: "Tor", time: "14:00", resource: "Gym" },
  // Lägg till fler dummybokningar här om du vill
]);

// Välj datum och resurs
const selectedDate = ref(new Date().toISOString().split('T')[0]);
const selectedResource = ref("Bastu");

// Kolla om den valda tidsluckan är bokad
const isBooked = (day, time) => {
  return bookings.value.some(booking => booking.day === day && booking.time === time && booking.resource === selectedResource.value);
};

// Toggle-bokning: lägg till eller ta bort en bokning
const toggleBooking = (day, time) => {
  // Kontrollera om bokningen finns
  const index = bookings.value.findIndex(booking => booking.day === day && booking.time === time && booking.resource === selectedResource.value);
  
  if (index === -1) {
    // Lägg till en bokning om den inte redan finns
    bookings.value.push({ day, time, resource: selectedResource.value });
  } else {
    // Ta bort bokningen om den redan finns
    bookings.value.splice(index, 1);
  }
};

// För att hantera uppdatering av bokningar
const updateBooking = () => {
  // Dummy-funktion för att hantera uppdatering av bokning
  console.log("Bokning uppdaterad: ", bookings.value);
};
</script>

<template>
  <div class="admin-booking-container">
    <div class="header">
      <button class="menu-button">meny</button>
      <h2>Boka resurs</h2>
    </div>

    <div class="content">
      <div class="left-panel">
        <div class="date-selector">
          <span>Välj datum:</span>
          <input type="date" v-model="selectedDate" />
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
            <div v-for="day in daysOfWeek" :key="day" class="day-column">
              <div class="day-label">{{ day }}</div>
              <div v-for="time in timeSlots" :key="time" 
                   class="time-slot" 
                   :class="{ booked: isBooked(day, time) }"
                   @click="toggleBooking(day, time)">
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="right-panel">
        <div class="description">
          <h3>Beskrivning</h3>
          <p>Här kan du se och hantera bokningar för den valda resursen.</p>
          <button class="cancel-button" @click="updateBooking">Avboka</button>
          <button class="booking-button" @click="updateBooking">Boka/uppdatera</button>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.admin-booking-container {
  max-width: 800px;
  margin: auto;
  padding: 20px;
  background: #ffffff;
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  font-family: Arial, sans-serif;
}

.header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 20px;
}

.menu-button {
  padding: 5px 10px;
  background: #eee;
  border: 1px solid #ccc;
  border-radius: 4px;
  cursor: pointer;
}

.content {
  display: flex;
  gap: 20px;
}

.left-panel {
  flex: 2;
}

.right-panel {
  flex: 1;
  padding: 10px;
  border-left: 1px solid #ccc;
}

.date-selector {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 20px;
}

.resource-selector {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 20px;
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
  padding-right: 10px;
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
  width: 30px;
  height: 20px;
  margin: 2px;
  border-radius: 3px;
  background: #f1f1f1;
  cursor: pointer;
}

.time-slot.booked {
  background: orange;
}

.description {
  text-align: left;
}

.description h3 {
  margin-bottom: 10px;
}

.cancel-button, .booking-button {
  padding: 5px 10px;
  margin: 5px 0;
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
