<script setup>
import { ref, computed, watchEffect } from 'vue';
import { useRoute } from 'vue-router';

// Hämta användarens ID från URL:en
const route = useRoute();
const userId = ref(null);

watchEffect(() => {
  userId.value = parseInt(route.params.id);
});

// Dummydata för bokningar
const bookings = ref([
  { id: 1, day: "Mån", time: "03:30", endTime: "08:30", resource: "Bastu", bookedBy: "Waldemar Nilsson", userId: 1 },
  { id: 2, day: "Mån", time: "10:00", endTime: "12:00", resource: "Tvättstuga", bookedBy: "Johan Andersson", userId: 2 },
  { id: 3, day: "Mån", time: "15:00", endTime: "16:00", resource: "Laddare", bookedBy: "Melissa", userId: 3 },
  { id: 4, day: "Tis", time: "09:00", endTime: "11:00", resource: "Bastu", bookedBy: "Sara Eriksson", userId: 4 },
  { id: 5, day: "Ons", time: "12:00", endTime: "13:30", resource: "Tvättstuga", bookedBy: "Karin Johansson", userId: 5 },
  { id: 6, day: "Tor", time: "14:00", endTime: "16:00", resource: "Laddare", bookedBy: "Olof Svensson", userId: 6 },
  { id: 7, day: "Fre", time: "08:00", endTime: "10:00", resource: "Bastu", bookedBy: "Linda Larsson", userId: 7 },
  { id: 8, day: "Lör", time: "10:00", endTime: "12:00", resource: "Tvättstuga", bookedBy: "David Lindström", userId: 8 },
  { id: 9, day: "Sön", time: "16:00", endTime: "18:00", resource: "Laddare", bookedBy: "Emma Lindqvist", userId: 9 }
]);

// Styr om vi visar bokningar för en användare eller alla
const viewMode = ref('user'); // 'user' = enskild användare, 'all' = alla bokningar

// Filtrerar bokningar beroende på valt visningsläge
const filteredBookings = computed(() => {
  return viewMode.value === 'user'
    ? bookings.value.filter(booking => booking.userId === userId.value)
    : bookings.value;
});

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

// Resursfärger
const resourceColors = {
  'Bastu': '#FFDDC1',   
  'Tvättstuga': '#FFABAB',  
  'Laddare': '#FFD700'  
};

// Beräkna position utifrån starttid
const calculateTopPosition = (time) => {
  const [hour, minute] = time.split(':').map(Number);
  return (hour * 50) + (minute / 60 * 50) + 'px';
};

// Beräkna höjd baserat på start och sluttid
const calculateHeight = (startTime, endTime) => {
  const [startHour, startMinute] = startTime.split(':').map(Number);
  const [endHour, endMinute] = endTime.split(':').map(Number);
  const startTotal = startHour * 60 + startMinute;
  const endTotal = endHour * 60 + endMinute;
  return ((endTotal - startTotal) / 60 * 50) + 'px';
};
</script>


<template>
<div class="admin-booking-overview">
    <div class="header">
    <h1>Bokningsöversikt</h1>
    <div class="view-toggle">
        <button :class="{ active: viewMode === 'user' }" @click="viewMode = 'user'">Visa mina bokningar</button>
        <button :class="{ active: viewMode === 'all' }" @click="viewMode = 'all'">Visa alla bokningar</button>
    </div>
    </div>

    <div class="calendar">
    <div class="days">
        <div v-for="(day, index) in ['Mån', 'Tis', 'Ons', 'Tor', 'Fre', 'Lör', 'Sön']" :key="index" class="day-column">
        <div class="day-name">{{ day }}</div>
        <div class="bookings">
            <div
            v-for="booking in filteredBookings.filter(b => b.day === day)"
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
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.view-toggle button {
  padding: 10px;
  margin: 0 5px;
  border: none;
  cursor: pointer;
  background: #ddd;
  border-radius: 4px;
}

.view-toggle .active {
  background: #4CAF50;
  color: white;
}

.calendar {
  display: flex;
  height: 1200px;
}

.days {
  display: flex;
  flex: 1;
}

.day-column {
  position: relative;
  width: 100px;
  margin-right: 5px;
  border: 1px solid #ddd;
}

.day-name {
  text-align: center;
  font-weight: bold;
  padding: 10px 0;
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
</style>

