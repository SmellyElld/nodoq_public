<script setup>
import { ref, computed, onMounted } from 'vue';
import APIService from '@/services/APIService';

const bookings = ref([]);
onMounted(() => {
  APIService.get('bookings')
    .then(data => { bookings.value = data; })
    .catch(err => { console.error("Failed to fetch bookings", err); });
});

// Transform raw bookings to expected format using keys matching your DB output
const transformedBookings = computed(() => {
  return bookings.value
    .map(booking => {
      // Guard against missing values
      if (!booking.dateFrom || !booking.dateTo) return null;
      const [datePart, timePart] = booking.dateFrom.split(' ');
      const [, endTimePart] = booking.dateTo.split(' ');
      return {
        id: booking.id,
        userId: booking.userId,
        resource: `Res ${booking.resourceId}`,
        date: datePart,           // e.g. "2025-03-04"
        time: timePart.substring(0, 5),   // e.g. "00:00"
        endTime: endTimePart.substring(0, 5)  // e.g. "03:00"
      };
    })
    .filter(b => b !== null);
});

// Compute current week boundaries (Monday to Sunday)
const weekBookings = computed(() => {
  const today = new Date();
  // Adjust day to Monday as start (Monday = 0, Sunday = 6)
  const dayIndex = (today.getDay() + 6) % 7;
  const startOfWeek = new Date(today);
  startOfWeek.setHours(0, 0, 0, 0);
  startOfWeek.setDate(today.getDate() - dayIndex);
  const endOfWeek = new Date(startOfWeek);
  endOfWeek.setDate(startOfWeek.getDate() + 6);
  
  return transformedBookings.value.filter(booking => {
    const bookingDate = new Date(booking.date);
    return bookingDate >= startOfWeek && bookingDate <= endOfWeek;
  });
});
</script>

<template>
  <div class="booking-oversight">
    <h1>Bokningsöversikt</h1>
    <!-- Display only the week's bookings -->
    <div class="bookings-list">
      <ul>
        <li v-for="booking in weekBookings" :key="booking.id" class="booking-item">
          <div>
            <strong>{{ booking.resource }}</strong> – {{ booking.date }}
          </div>
          <div>
            Tid: {{ booking.time }} - {{ booking.endTime }} | Bokad av: User {{ booking.userId }}
          </div>
        </li>
      </ul>
    </div>
  </div>
</template>

<style scoped>
.booking-oversight {
  max-width: 800px;
  margin: auto;
  padding: 20px;
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0,0,0,0.1);
  text-align: center;
  font-family: Arial, sans-serif;
}
.bookings-list {
  max-height: 600px;
  overflow-y: auto;
  background: #f9f9f9;
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 10px;
  text-align: left;
}
.booking-item {
  padding: 10px;
  margin-bottom: 8px;
  background-color: #e8f0fe;
  border: 1px solid #3b82f6;
  border-radius: 4px;
  transition: background 0.3s ease;
  cursor: default;
}
.booking-item:hover {
  background-color: #cbd5e1;
}
</style>

