<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRouter } from 'vue-router';
import CalendarComponent from '@/components/CalendarComponent.vue';

const selectedDate = ref(new Date().toISOString().split('T')[0]);
const savedBookings = ref([]);
const router = useRouter();

const handleDateSelect = (date) => {
  selectedDate.value = date;
};

const handleBookClick = () => {
  router.push({ name: 'PickResource', query: { date: selectedDate.value } });
};

const bookingsForSelectedDate = computed(() => {
  return savedBookings.value.filter(booking => booking.date === selectedDate.value);
});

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

    <CalendarComponent 
      :selectedDate="selectedDate" 
      @dateSelected="handleDateSelect"
    />

    <div class="bookings-list">
      <h3>Bokningar för {{ selectedDate }}</h3>
      <ul v-if="bookingsForSelectedDate.length > 0">
        <li v-for="(booking, index) in bookingsForSelectedDate" :key="index">
          {{ booking.resourceName }} - {{ booking.time }}
        </li>
      </ul>
      <p v-else>Inga bokningar för denna dag.</p>
    </div>

    <button @click="handleBookClick" class="book-button">Boka</button>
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

.book-button {
  width: 100%;
  padding: 15px;
  margin-top: 30px;
  background-color: #3b82f6;
  color: white;
  border: none;
  border-radius: 12px;
  font-size: 1.1rem;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.3s ease, transform 0.3s ease;
  text-align: center;
  text-decoration: none;
  display: block;
}

.book-button:hover {
  background-color: #2563eb;
  transform: translateY(-2px);
}

@media (max-width: 600px) {
  .kiosk-container {
    padding: 20px;
    max-width: 90%;
  }

  .title {
    font-size: 1.5rem;
  }

  .bookings-list h3 {
    font-size: 1.2rem;
  }

  li {
    font-size: 0.9rem;
  }

  .book-button {
    font-size: 1rem;
    padding: 12px;
  }
}
</style>
