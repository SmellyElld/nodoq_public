<script setup>
import { ref, onMounted } from 'vue';
import CalendarComponent from '@/components/CalendarComponent.vue';

const selectedDate = ref(new Date().toISOString().split('T')[0]); // Håll koll på det valda datumet
const savedBookings = ref([]);

// När ett nytt datum är valt från kalendern
const handleDateSelect = (date) => {
  selectedDate.value = date;
};

// Hämta sparade bokningar från localStorage
onMounted(() => {
  const stored = localStorage.getItem("savedBookings");
  if (stored) {
    savedBookings.value = JSON.parse(stored);
  }
});
</script>

<template>
  <div class="kiosk-container">
    <h2 class="title">Bokningssystem</h2>

    <!-- Kalender-komponent som skickar valt datum -->
    <CalendarComponent 
      :selectedDate="selectedDate" 
      @dateSelected="handleDateSelect"
    />

    <div v-if="savedBookings.length > 0" class="bookings-list">
      <h3>Sparade bokningar</h3>
      <ul>
        <li v-for="(booking, index) in savedBookings" :key="index">
          {{ booking.resourceName }} - {{ booking.time }}
        </li>
      </ul>
    </div>
  </div>
</template>


<style scoped>
.kiosk-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 30px;
  max-width: 500px;
  margin: 0 auto;
  background: #ffffff;
  border-radius: 16px;
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
  font-family: 'Inter', sans-serif;
  color: #333;
}

.title {
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 20px;
  color: #2c3e50;
}

.bookings-list {
  margin-top: 20px;
  width: 100%;
  background: #f8f9fa;
  padding: 15px;
  border-radius: 12px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  text-align: center;
}

.bookings-list h3 {
  font-size: 1.5rem;
  margin-bottom: 10px;
  color: #34495e;
}

ul {
  list-style: none;
  padding: 0;
}

li {
  padding: 10px;
  background: #ffffff;
  margin: 5px 0;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  font-size: 1rem;
}

@media (max-width: 600px) {
  .kiosk-container {
    padding: 20px;
    max-width: 90%;
  }

  .title {
    font-size: 1.8rem;
  }

  .bookings-list h3 {
    font-size: 1.3rem;
  }
}
</style>
