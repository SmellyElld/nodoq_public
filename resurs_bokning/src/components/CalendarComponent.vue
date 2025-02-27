<script setup>
import { ref, reactive, computed } from 'vue';

/* -----------------------------------
   DUMMY DATA
----------------------------------- */
const userBookings = ref([
  { id: 1, facility: 'Conference Room', facilityId: 1, date_from: '2025-02-26T12:47', date_to: '2025-02-26T14:22' },
  { id: 2, facility: 'Tennis Court', facilityId: 2, date_from: '2025-02-27T09:00', date_to: '2025-02-27T10:30' }
]);

const facilities = ref([
  { id: 1, name: 'Conference Room', description: 'Large room for meetings.', bookings: [] },
  { id: 2, name: 'Tennis Court', description: 'Outdoor tennis court.', bookings: [] }
]);

/* -----------------------------------
   REACTIVE STATE & COMPUTED
----------------------------------- */
const selectedDate = ref('');
const selectedDayBookings = ref([]);
const showBookingModal = ref(false);
const currentMonth = ref(new Date().getMonth());
const currentYear = ref(new Date().getFullYear());

const calendarDays = computed(() => {
  const days = [];
  const firstDay = new Date(currentYear.value, currentMonth.value, 1);
  const lastDay = new Date(currentYear.value, currentMonth.value + 1, 0).getDate();
  
  for (let day = 1; day <= lastDay; day++) {
    const dayStr = `${currentYear.value}-${String(currentMonth.value + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
    days.push({ day, date: dayStr });
  }
  return days;
});

const weekDays = computed(() => ['Mån', 'Tis', 'Ons', 'Tors', 'Fre', 'Lör', 'Sön']);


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

function onDayClick(date) {
  selectedDate.value = date;
  selectedDayBookings.value = userBookings.value.filter(b => b.date_from.startsWith(date));
}
</script>

<template>
  <div class="user-bookings-page">
    <div class="header">
      <h1>Your Bookings</h1>
      <button class="add-btn" @click="openBookingModal">+</button>
    </div>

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
      <div v-for="day in calendarDays" :key="day.date" class="day" @click="onDayClick(day.date)">
        {{ day.day }}
      </div>
    </div>

    <div class="day-details">
      <h3>Bookings on {{ selectedDate || 'Select a day' }}</h3>
      <ul v-if="selectedDayBookings.length">
        <li v-for="booking in selectedDayBookings" :key="booking.id">
          {{ booking.facility }}: {{ booking.date_from.split('T')[1] }} - {{ booking.date_to.split('T')[1] }}
        </li>
      </ul>
      <p v-else>No bookings for this day.</p>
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

.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
}

h1 {
  font-size: 2rem;
  font-weight: 700;
  color: #2c3e50;
}

.add-btn {
  padding: 10px 20px;
  background-color: #3b82f6;
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 1.2rem;
  cursor: pointer;
  transition: background-color 0.3s ease, transform 0.3s ease;
}

.add-btn:hover {
  background-color: #2563eb;
  transform: translateY(-2px);
}

.calendar-nav {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 20px;
}

.nav-button {
  padding: 10px 20px;
  background-color: #f8f9fa;
  border: none;
  border-radius: 8px;
  font-size: 1rem;
  cursor: pointer;
  transition: background-color 0.3s ease, transform 0.3s ease;
}

.nav-button:hover {
  background-color: #e9ecef;
  transform: translateY(-2px);
}

h2 {
  font-size: 1.5rem;
  font-weight: 600;
  color: #34495e;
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
  transition: background-color 0.3s ease, transform 0.3s ease;
}

.day:hover {
  background-color: #f0f4f8;
  transform: translateY(-2px);
}

.day-details {
  padding: 20px;
  background-color: #f8f9fa;
  border-radius: 8px;
}

h3 {
  font-size: 1.2rem;
  font-weight: 600;
  margin-bottom: 15px;
  color: #2c3e50;
}

ul {
  list-style: none;
  padding: 0;
}

li {
  padding: 10px;
  background-color: white;
  border-radius: 6px;
  margin-bottom: 10px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

p {
  font-size: 1rem;
  color: #666;
}

/* Responsive Design */
@media (max-width: 600px) {
  .user-bookings-page {
    padding: 15px;
  }

  h1 {
    font-size: 1.8rem;
  }

  .add-btn {
    padding: 8px 16px;
    font-size: 1rem;
  }

  .calendar-grid {
    gap: 5px;
  }

  .day {
    padding: 10px;
  }

  h2 {
    font-size: 1.3rem;
  }

  h3 {
    font-size: 1.1rem;
  }

  li {
    padding: 8px;
  }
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

</style>