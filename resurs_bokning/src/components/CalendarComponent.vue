<script setup>
import { ref, computed, defineProps, defineEmits } from 'vue';

// Mockad data för bokningar och resurser
const mockBookings = ref([
  { id: 1, resourceId: 101, startTime: '2023-10-01T10:00:00Z', endTime: '2023-10-01T12:00:00Z' }
]);

const mockResources = ref([
  { id: 101, name: 'Laundry Room A', location: 'Building 1' }
]);

const selectedDayBookings = ref([]);
const currentMonth = ref(new Date().getMonth());
const currentYear = ref(new Date().getFullYear());

const props = defineProps({
  selectedDate: {
    type: String,
    required: true
  }
});
const emit = defineEmits(['dateSelected']);

// Kalenderlogik för att visa dagarna
const calendarDays = computed(() => {
  const days = [];
  const firstDay = new Date(currentYear.value, currentMonth.value, 1);
  const lastDay = new Date(currentYear.value, currentMonth.value + 1, 0).getDate();
  const startWeekDay = firstDay.getDay(); 

  const adjustedStart = startWeekDay === 0 ? 6 : startWeekDay - 1; 

  for (let i = 0; i < adjustedStart; i++) {
    days.push(null); 
  }

  for (let day = 1; day <= lastDay; day++) {
    const dayStr = `${currentYear.value}-${String(currentMonth.value + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
    days.push({ day, date: dayStr });
  }

  return days;
});

const weekDays = computed(() => ['Mån', 'Tis', 'Ons', 'Tors', 'Fre', 'Lör', 'Sön']);

// Hantera månadsbyten
function changeMonth(direction) {
  if (direction === 'prev') {
    if (currentMonth.value === 0) {
      currentMonth.value = 11;
      currentYear.value -= 1;
    } else {
      currentMonth.value -= 1;
    }
  } else {
    if (currentMonth.value === 11) {
      currentMonth.value = 0;
      currentYear.value += 1;
    } else {
      currentMonth.value += 1;
    }
  }
}

// När en dag klickas, visa bokningar för den dagen
function onDayClick(date) {
  emit('dateSelected', date);

  // Filtrera bokningar baserat på valt datum
  const selectedDateStr = date.split('T')[0]; 
  const response = mockBookings.value.filter(booking => booking.startTime.startsWith(selectedDateStr));
  selectedDayBookings.value = response; 
}

// Skapa en bokning
function createBooking(startTime, endTime) {
  const newBooking = {
    id: mockBookings.value.length + 1,
    resourceId: 101, // Mocka en resurs
    startTime: startTime,
    endTime: endTime
  };

  // Lägg till den nya bokningen till mockad data
  mockBookings.value.push(newBooking); 
  console.log("Booking created:", newBooking);
}
</script>

<template>
  <div class="user-bookings-page">
    <!-- Calendar Navigation -->
    <div class="calendar-nav">
      <button class="nav-button" @click="changeMonth('prev')">&lt;</button>
      <h2>{{ new Date(currentYear, currentMonth).toLocaleString('default', { month: 'long', year: 'numeric' }) }}</h2>
      <button class="nav-button" @click="changeMonth('next')">&gt;</button>
    </div>

    <!-- Week days -->
    <div class="weekdays">
      <div v-for="day in weekDays" :key="day" class="weekday">
        {{ day }}
      </div>
    </div>

    <!-- Calendar Grid -->
    <div class="calendar-grid">
      <div 
        v-for="(day, index) in calendarDays" 
        :key="day ? day.date : `empty-${index}`"
        class="day" 
        :class="{ selected: props.selectedDate === day?.date, empty: !day }"
        @click="day && onDayClick(day.date)"
      >
        {{ day?.day || '' }}
      </div>
    </div>

    <!-- Bookings for selected day -->
    <div class="day-details">
      <h3>Bokningar för {{ props.selectedDate || 'Välj en dag' }}</h3>
      <ul v-if="selectedDayBookings.length">
        <li v-for="booking in selectedDayBookings" :key="booking.id">
          Resurs: {{ booking.resourceId }} | Från: {{ booking.startTime }} - Till: {{ booking.endTime }}
        </li>
      </ul>
      <p v-else>Inga bokningar för denna dag.</p>
    </div>

    <!-- Skapa bokning för vald dag -->
    <div v-if="props.selectedDate">
      <button class="book-btn" @click="createBooking(props.selectedDate + 'T10:00:00Z', props.selectedDate + 'T12:00:00Z')">
        Boka från 10:00 till 12:00
      </button>
    </div>
  </div>
</template>

<style scoped>
.user-bookings-page {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
  font-family: 'Inter', sans-serif;
  color: #333;
}

.calendar-nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.nav-button {
  padding: 10px 20px;
  background-color: #f8f9fa;
  border: none;
  border-radius: 8px;
  font-size: 1rem;
  cursor: pointer;
}

.weekdays {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  font-weight: bold;
  text-align: center;
  margin-bottom: 10px;
}

.weekday {
  padding: 5px;
  color: #2c3e50;
}

.calendar-grid {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 10px;
  margin-bottom: 30px;
}

.day {
  padding: 15px;
  text-align: center;
  border: 1px solid #e0e0e0;
  border-radius: 8px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.day:hover {
  background-color: #f0f4f8;
}

.day.selected {
  background-color: #d1d5db;
  color: #000;
  font-weight: bold;
}

.day-details {
  padding: 20px;
  background-color: #f8f9fa;
  border-radius: 8px;
}

.book-btn {
  padding: 10px 20px;
  background-color: #3b82f6;
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 1.2rem;
  cursor: pointer;
  display: block;
  margin: 20px auto;
}

.book-btn:disabled {
  background-color: #ccc;
  cursor: not-allowed;
}

.day.empty {
  background: transparent;
  border: none;
  cursor: default;
}
</style>
