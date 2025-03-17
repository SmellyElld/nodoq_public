<script setup>
import { ref, computed, onMounted } from 'vue';
import APIService from '@/services/APIService';

const dummyBookings = ref([]);
const resources = ref([]);
const selectedResource = ref(null);

onMounted(async () => {
  try {
    const bookingsResponse = await APIService.get('bookings');
    const resourcesResponse = await APIService.get('resources');
    dummyBookings.value = bookingsResponse;
    resources.value = resourcesResponse;
  } catch (error) {
    console.error('Failed to fetch data:', error);
  }
});

// Calculate the current week (assuming Monday–Sunday)
const today = new Date();
const currentDay = today.getDay() === 0 ? 6 : today.getDay() - 1;
const monday = new Date(today);
monday.setDate(today.getDate() - currentDay);

// Week days array with ISO strings and labels (e.g., "Mån")
const weekDays = computed(() => {
  const days = [];
  for (let i = 0; i < 7; i++) {
    const d = new Date(monday);
    d.setDate(monday.getDate() + i);
    days.push({
      date: d.toISOString().split('T')[0],
      label: d.toLocaleDateString('sv-SE', { weekday: 'short' })
    });
  }
  return days;
});

// Assume the schedule spans from 00:00 to 24:00
const totalMinutes = 24 * 60;

// Group bookings by day and filter by selected resource if one is chosen
const bookingsByDay = computed(() => {
  const groups = {};
  weekDays.value.forEach(day => { groups[day.date] = []; });
  dummyBookings.value.forEach(bk => {
    // Only include booking if no resource is selected or if it matches selected resource id
    if (!selectedResource.value || bk.resourceId === selectedResource.value.id) {
      const d = new Date(bk.dateFrom).toISOString().split('T')[0];
      if (groups[d]) { groups[d].push(bk); }
    }
  });
  return groups;
});

// Utility functions to calculate block styles (using percent relative to day-body height)
function calcTop(timeStr) {
  // expecting timeStr in "HH:MM:SS" from ISO string
  const [hour, minute] = timeStr.split(':');
  return ((parseInt(hour, 10) * 60 + parseInt(minute, 10)) / totalMinutes) * 100;
}

function calcHeight(startISO, endISO) {
  const start = new Date(startISO);
  const end = new Date(endISO);
  const diff = (end - start) / 60000; 
  return (diff / totalMinutes) * 100;
}
</script>

<template>
  <div class="schedule-container">
    <h2 class="title">Veckoschema</h2>
    <!-- Resource selector -->
    <div class="resource-selector">
      <label for="resource-select">Välj Resurs:</label>
      <select id="resource-select" v-model="selectedResource">
        <option :value="null">Alla</option>
        <option v-for="resource in resources" :key="resource.id" :value="resource">
          {{ resource.name }}
        </option>
      </select>
    </div>
    <!-- Schedule grid -->
    <div class="schedule-grid">
      <!-- Time Column -->
      <div class="time-column">
        <div v-for="h in 24" :key="h" class="time-label">
          {{ String(h).padStart(2,'0') }}:00
        </div>
      </div>
      <!-- Day Columns -->
      <div class="days-columns">
        <div v-for="day in weekDays" :key="day.date" class="day-column">
          <div class="day-header">
            {{ day.label }}<br /><small>{{ day.date }}</small>
          </div>
          <div class="day-body">
            <div 
              v-for="(booking, index) in bookingsByDay[day.date]" 
              :key="index" 
              class="booking-block"
              :style="{
                top: calcTop(booking.dateFrom.split('T')[1].split('Z')[0]) + '%',
                height: calcHeight(booking.dateFrom, booking.dateTo) + '%'
              }">
              <span class="booking-label">
                Resurs {{ booking.resourceId }}<br />
                {{ new Date(booking.dateFrom).toLocaleTimeString('sv-SE', {hour:'2-digit',minute:'2-digit'}) }}
                -
                {{ new Date(booking.dateTo).toLocaleTimeString('sv-SE', {hour:'2-digit',minute:'2-digit'}) }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
/* Container */
.schedule-container {
  max-width: 1000px;
  margin: auto;
  padding: 20px;
  font-family: Arial, sans-serif;
}

/* Title */
.title {
  text-align: center;
  margin-bottom: 15px;
  color: #333;
}

/* Resource Selector */
.resource-selector {
  margin: 0 auto 15px;
  text-align: center;
}
.resource-selector label {
  margin-right: 8px;
  font-weight: bold;
}
.resource-selector select {
  padding: 5px 10px;
  border: 1px solid #ccc;
  border-radius: 4px;
  background: #fff;
  font-size: 14px;
}

/* Grid Layout */
.schedule-grid {
  display: flex;
  border: 1px solid #ccc;
}

/* Time Column */
.time-column {
  width: 60px;
  border-right: 1px solid #ccc;
}

.time-column .time-label {
  height: calc(800px / 24);
  font-size: 10px;
  text-align: right;
  padding-right: 5px;
  border-bottom: 1px solid #eee;
}

/* Day Columns */
.days-columns {
  display: flex;
  flex: 1;
}

.day-column {
  flex: 1;
  border-right: 1px solid #ccc;
  position: relative;
}

/* Remove border for last column */
.days-columns > .day-column:last-child {
  border-right: none;
}

.day-header {
  text-align: center;
  background: #f0f0f0;
  padding: 5px;
  border-bottom: 1px solid #ccc;
  font-weight: bold;
}

/* Body representing 24h timeline */
.day-body {
  position: relative;
  height: 800px;
  overflow: hidden;
  background: linear-gradient(to bottom, #ffffff, #f9f9f9);
}

/* Booking Block */
.booking-block {
  position: absolute;
  left: 5%;
  width: 90%;
  background: rgba(0, 123, 255, 0.8);
  border: 1px solid #0056b3;
  border-radius: 4px;
  font-size: 10px;
  color: white;
  text-align: center;
  padding: 2px;
  overflow: hidden;
}

.booking-label {
  display: block;
}

/* Mobile responsiveness */
@media (max-width: 600px) {
  .schedule-container {
    padding: 10px;
  }
  .day-body {
    height: 400px;
  }
  .time-column {
    width: 40px;
  }
  .time-column .time-label {
    font-size: 8px;
  }
  .day-header {
    font-size: 0.8rem;
    padding: 3px;
  }
  .booking-block {
    font-size: 8px;
    padding: 1px;
  }
}
</style>
