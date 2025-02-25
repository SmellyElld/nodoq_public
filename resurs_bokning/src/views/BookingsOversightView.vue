<script setup>
import { ref } from 'vue';

// Dummy-data för bokningar
const bookings = ref([
  { id: 1, day: "Mån", time: "03:30", endTime: "08:30", resource: "Bastu", bookedBy: "Waldemar Nilsson" },
  { id: 2, day: "Mån", time: "10:00", endTime: "12:00", resource: "Tvättstuga", bookedBy: "Johan Andersson" },
  { id: 3, day: "Mån", time: "15:00", endTime: "16:00", resource: "Laddare", bookedBy: "Melissa" },
  { id: 4, day: "Tis", time: "09:00", endTime: "11:00", resource: "Bastu", bookedBy: "Sara Eriksson" },
  { id: 5, day: "Ons", time: "12:00", endTime: "13:30", resource: "Tvättstuga", bookedBy: "Karin Johansson" },
  { id: 6, day: "Tor", time: "14:00", endTime: "16:00", resource: "Laddare", bookedBy: "Olof Svensson" },
  { id: 7, day: "Fre", time: "08:00", endTime: "10:00", resource: "Bastu", bookedBy: "Linda Larsson" },
  { id: 8, day: "Lör", time: "10:00", endTime: "12:00", resource: "Tvättstuga", bookedBy: "David Lindström" },
  { id: 9, day: "Sön", time: "16:00", endTime: "18:00", resource: "Laddare", bookedBy: "Emma Lindqvist" }
]);

// Resursfärger
const resourceColors = {
  'Bastu': '#FFDDC1',   // Light red/pink
  'Tvättstuga': '#FFABAB',  // Light peach
  'Laddare': '#FFD700'   // Yellow
};

// Vald bokning för att visa detaljer
const selectedBooking = ref(null);

// Funktion för att hantera klick på en bokning
const selectBooking = (booking) => {
  selectedBooking.value = booking;
};

// Funktion för att stänga popup-rutan
const closePopup = () => {
  selectedBooking.value = null;
};

// Hitta vilken dag bokningen är på och ge den en korrekt position
const getDayIndex = (day) => {
  const daysOfWeek = ['Mån', 'Tis', 'Ons', 'Tor', 'Fre', 'Lör', 'Sön'];
  return daysOfWeek.indexOf(day);
};

// Beräkna top position baserat på tiden
const calculateTopPosition = (time) => {
  const [hour, minute] = time.split(':').map(Number);
  return (hour * 50) + (minute / 60 * 50) + 'px'; // 50px per timme
};

// Beräkna höjd baserat på start och slut på bokningen
const calculateHeight = (startTime, endTime) => {
  const [startHour, startMinute] = startTime.split(':').map(Number);
  const [endHour, endMinute] = endTime.split(':').map(Number);
  const startTotal = startHour * 60 + startMinute;
  const endTotal = endHour * 60 + endMinute;
  return ((endTotal - startTotal) / 60 * 50) + 'px'; // 50px per timme
};
</script>

<template>
  <div class="admin-booking-overview">
    <div class="header">
      <h1>Bokningsöversikt</h1>
    </div>

    <div class="calendar">
      <!-- Tidskolumn för hela veckan -->
      <div class="days">
        <div v-for="(day, index) in ['Mån', 'Tis', 'Ons', 'Tor', 'Fre', 'Lör', 'Sön']" :key="index" class="day-column">
          <div class="day-name">{{ day }}</div>
          <div class="bookings">
            <!-- Bokningar för den här dagen -->
            <div
              v-for="booking in bookings.filter(b => b.day === day)"
              :key="booking.id"
              class="booking-line"
              :style="{
                top: calculateTopPosition(booking.time),
                height: calculateHeight(booking.time, booking.endTime),
                backgroundColor: resourceColors[booking.resource]
              }"
              @click="selectBooking(booking)"
            >
              {{ booking.resource }} ({{ booking.time }} - {{ booking.endTime }})
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Popup-ruta för detaljer -->
    <div v-if="selectedBooking" class="popup-overlay">
      <div class="popup">
        <button class="close-button" @click="closePopup">X</button>
        <h3>Detaljer om bokning</h3>
        <p><strong>Resurs:</strong> {{ selectedBooking.resource }}</p>
        <p><strong>Tid:</strong> {{ selectedBooking.time }} - {{ selectedBooking.endTime }}</p>
        <p><strong>Bokad av:</strong> {{ selectedBooking.bookedBy }}</p>
        <button class="cancel-button">Avboka</button>
      </div>
    </div>
  </div>
</template>

<style scoped>
.admin-booking-overview {
  max-width: 1200px;
  margin: auto;
  padding: 20px;
  background: #ffffff;
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  font-family: Arial, sans-serif;
  position: relative;
}

.header {
  margin-bottom: 20px;
}

.calendar {
  display: flex;
  height: 1200px; /* Längre höjd för hela kalendern */
}

.days {
  display: flex;
  flex: 1;
}

.day-column {
  position: relative;
  width: 100px; /* Smal kolumn för varje dag */
  margin-right: 5px;
  border: 1px solid #ddd;
}

.day-name {
  text-align: center;
  font-weight: bold;
  padding: 10px 0;
}

.bookings {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
}

.booking-line {
  position: absolute;
  left: 0;
  right: 0;
  color: white;
  padding: 5px;
  border-radius: 4px;
  cursor: pointer;
  font-size: 12px;
}

.popup-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
}

.popup {
  background: white;
  padding: 20px;
  border-radius: 8px;
  width: 300px;
  position: relative;
}

.close-button {
  position: absolute;
  top: 10px;
  right: 10px;
  background: #ff4444;
  color: white;
  border: none;
  border-radius: 50%;
  width: 24px;
  height: 24px;
  cursor: pointer;
}

.close-button:hover {
  background: #cc0000;
}

.cancel-button {
  padding: 5px 10px;
  margin-top: 10px;
  background: #ff4444;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.cancel-button:hover {
  background: #cc0000;
}
</style>
