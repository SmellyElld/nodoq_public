<script setup>
import { ref } from 'vue';
import CalendarComponent from '@/components/CalendarComponent.vue';
import { RouterLink } from 'vue-router';

const bookings = ref([]);
const selectedDate = ref(new Date().toISOString().split('T')[0]);

const isBooked = (date) => {
  return bookings.value.some(booking => booking.date === date);
};

const toggleBooking = (date) => {
  const index = bookings.value.findIndex(booking => booking.date === date);
  if (index === -1) {
    bookings.value.push({ date });
  } else {
    bookings.value.splice(index, 1);
  }
};

const handleDateSelect = (date) => {
  toggleBooking(date);
  selectedDate.value = date;
};

const resources = ref([
  { name: 'Bastu', time: '18:30 - 19:00' },
  { name: 'Laddstation', time: '20:00 - 21:00' },
  { name: 'Tvättstuga', time: '16:00 - 17:30' }
]);
</script>

<template>
  <div class="kiosk-container">
    <h2 class="title">Bokningssystem</h2>

    <CalendarComponent 
      :selected="selectedDate" 
      @selected="handleDateSelect"
    />

    <div class="resources">
      <h2>Resurser</h2>
      <div v-for="resource in resources" :key="resource.name" class="resource">
        <h3>{{ resource.name }}</h3>
        <p>{{ resource.time }}</p>
      </div>
    </div>

    <router-link :to="{ name: 'PirckResource', query: { date: selectedDate.value } }" class="book-button">
      Boka
    </router-link>  </div>
</template>

<style scoped>
.kiosk-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 15px;
  max-width: 400px;
  margin: 0 auto;
  background: #f8f9fa;
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.title {
  font-size: 20px;
  margin-bottom: 15px;
}

.resources {
  margin-top: 20px;
  width: 100%;
  text-align: center;
}

.resource {
  padding: 10px;
  margin-bottom: 8px;
  background: white;
  border-radius: 6px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.book-button {
  width: 100%;
  padding: 12px;
  margin-top: 20px;
  background-color: #3b82f6;
  color: white;
  border: none;
  border-radius: 6px;
  font-size: 16px;
  cursor: pointer;
  transition: background 0.3s;
}

.book-button:hover {
  background-color: #2563eb;
}
</style>
