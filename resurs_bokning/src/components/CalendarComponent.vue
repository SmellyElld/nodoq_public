<script setup>
import { ref, computed, defineProps, defineEmits } from 'vue';

const currentMonth = ref(new Date().getMonth());
const currentYear = ref(new Date().getFullYear());

const props = defineProps({
  selectedDate: {
    type: String,
    required: true
  }
});
const emit = defineEmits(['dateSelected']);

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
  emit('dateSelected', date);
}
</script>

<template>
  <div class="user-bookings-page">
    <div class="calendar-nav">
      <button class="nav-button" @click="changeMonth('prev')">&lt;</button>
      <h2>{{ new Date(currentYear, currentMonth).toLocaleString('default', { month: 'long', year: 'numeric' }) }}</h2>
      <button class="nav-button" @click="changeMonth('next')">&gt;</button>
    </div>

    <div class="weekdays">
      <div v-for="day in weekDays" :key="day" class="weekday">
        {{ day }}
      </div>
    </div>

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

@media (max-width: 600px) {
  .user-bookings-page {
    padding: 10px;
  }
  .calendar-nav h2 {
    font-size: 1.2rem;
    text-align: center;
    margin: 0 10px;
  }
  .nav-button {
    padding: 5px 10px;
    font-size: 0.9rem;
  }
  .weekdays, .calendar-grid {
    gap: 5px;
    font-size: 0.9rem;
  }
  .day {
    padding: 10px;
    font-size: 0.9rem;
  }
}
</style>
