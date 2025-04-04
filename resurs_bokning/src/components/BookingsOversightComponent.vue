<script setup>
import { ref, computed, onMounted } from 'vue';
import APIService from '@/services/APIService';

const bookings = ref([]);
const resources = ref([]);
const selectedResource = ref('all');
const selectedDate = ref(new Date());

const fetchBookingsAndResources = async () => {
  try {
    bookings.value = await APIService.get('bookings');
    resources.value = await APIService.get('resources');
  } catch (err) {
    console.error('Failed to fetch data:', err);
  }
};

onMounted(fetchBookingsAndResources);

const orderedDays = ["Mån", "Tis", "Ons", "Tor", "Fre", "Lör", "Sön"];

const goToPreviousWeek = () => {
  selectedDate.value = new Date(selectedDate.value.setDate(selectedDate.value.getDate() - 7));
};

const goToNextWeek = () => {
  selectedDate.value = new Date(selectedDate.value.setDate(selectedDate.value.getDate() + 7));
};

const transformedBookings = computed(() => {
  return bookings.value.flatMap(booking => {
    if (!booking.dateFrom || !booking.dateTo) return [];

    const dateFrom = new Date(booking.dateFrom);
    const dateTo = new Date(booking.dateTo);

    if (isNaN(dateFrom.getTime()) || isNaN(dateTo.getTime())) return [];

    const resource = resources.value.find(r => r.id === booking.resourceId);
    const formatTime = (date) => {
      return date.toLocaleTimeString('sv-SE', { 
        hour: '2-digit', 
        minute: '2-digit',
        hour12: false
      }).replace(/\./g, ':');
    };

    const bookingsForDays = [];
    let currentDate = new Date(dateFrom);

    while (currentDate <= dateTo) {
      const nextDay = new Date(currentDate);
      nextDay.setHours(24, 0, 0, 0);

      bookingsForDays.push({
        id: booking.id,
        userId: booking.userId,
        resource: resource?.name || `Res ${booking.resourceId}`,
        color: resource?.color || '#ccc',
        date: currentDate.toISOString().split('T')[0],
        time: formatTime(currentDate),
        endTime: formatTime(nextDay < dateTo ? nextDay : dateTo),
        day: orderedDays[(currentDate.getDay() + 6) % 7],
        resourceId: booking.resourceId,
        startMinutes: currentDate.getHours() * 60 + currentDate.getMinutes(),
        durationMinutes: Math.max(1, Math.floor(((nextDay < dateTo ? nextDay : dateTo) - currentDate) / 60000)),
        utcDateFrom: currentDate,
        utcDateTo: nextDay < dateTo ? nextDay : dateTo
      });

      currentDate = nextDay;
    }

    return bookingsForDays;
  });
});

const weekBookings = computed(() => {
  const dayIndex = (selectedDate.value.getDay() + 6) % 7;
  const startOfWeek = new Date(selectedDate.value);
  startOfWeek.setHours(0, 0, 0, 0);
  startOfWeek.setDate(selectedDate.value.getDate() - dayIndex);
  const endOfWeek = new Date(startOfWeek);
  endOfWeek.setDate(startOfWeek.getDate() + 6);

  const weekFiltered = transformedBookings.value.filter(booking => {
    const bookingDate = new Date(booking.date + "T00:00:00");
    return bookingDate >= startOfWeek && bookingDate <= endOfWeek;
  });

  if (selectedResource.value === 'all') {
    return weekFiltered;
  } else {
    return weekFiltered.filter(booking => booking.resourceId === parseInt(selectedResource.value));
  }
});

const calculateTopPosition = (booking) => {
  return booking.startMinutes + 'px';
};

const calculateHeight = (booking) => {
  return booking.durationMinutes + 'px';
};

const selectedBooking = ref(null);
const selectBooking = booking => { selectedBooking.value = booking; };
const closePopup = () => { selectedBooking.value = null; };

const getBookingsForResourceAndDay = (resourceId, day) => {
  return weekBookings.value.filter(booking => booking.resourceId === resourceId && booking.day === day);
};

const isOngoingBooking = (booking) => {
  const now = new Date();
  const bookingStart = new Date(booking.utcDateFrom);
  const bookingEnd = new Date(booking.utcDateTo);
  return now >= bookingStart && now <= bookingEnd;
};
</script>

<template>
  <div class="admin-booking-overview">
    <div class="header">
      <h1>Bokningsöversikt</h1>
    </div>

    <div class="week-navigation">
      <button @click="goToPreviousWeek">&lt; Föregående vecka</button>
      <span>{{ selectedDate.toLocaleDateString('sv-SE', { year: 'numeric', month: 'long', day: 'numeric' }) }}</span>
      <button @click="goToNextWeek">Nästa vecka &gt;</button>
    </div>
    
    <div class="dropdown-container">
      <select v-model="selectedResource" class="resource-dropdown">
        <option value="all">Alla bokningar</option>
        <option v-for="resource in resources" :key="resource.id" :value="resource.id">
          {{ resource.name }}
        </option>
      </select>
    </div>

    <div class="calendar-container">
      <div class="calendar">
        <div class="time-column">
          <div class="time-header"></div>
          <div class="time-slots">
            <div v-for="hour in 24" :key="hour" class="time-slot">
              {{ hour.toString().padStart(2, '0') }}:00
            </div>
          </div>
        </div>

        <div class="days-container">
          <div class="days-header">
            <div v-for="(day, index) in orderedDays" :key="index" class="day-header">
              {{ day }}
            </div>
          </div>
          <div class="days">
            <div v-for="(day, index) in orderedDays" :key="index" class="day-column">
              <div class="resource-columns">
                <template v-for="resource in resources" :key="resource.id">
                  <div 
                    class="resource-column"
                    v-if="getBookingsForResourceAndDay(resource.id, day).length > 0"
                  >
                    <div class="bookings">
                      <template v-for="booking in getBookingsForResourceAndDay(resource.id, day)" :key="booking.id">
                        <div 
                          class="booking-line"
                          :class="{ 'ongoing-booking': isOngoingBooking(booking) }"
                          :style="{
                            top: calculateTopPosition(booking),
                            height: calculateHeight(booking),
                            backgroundColor: isOngoingBooking(booking) ? '#007bff' : booking.color
                          }"
                          @click="selectBooking(booking)"
                        >
                        </div>
                      </template>
                    </div>
                  </div>
                </template>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-if="selectedBooking" class="popup-overlay" @click.self="closePopup">
      <div class="popup">
        <button class="close-button" @click="closePopup">X</button>
        <h3>Detaljer om bokning</h3>
        <p><strong>Resurs:</strong> {{ selectedBooking.resource }}</p>
        <p><strong>Tid:</strong> {{ selectedBooking.time }} - {{ selectedBooking.endTime }}</p>
        <p><strong>Datum:</strong> {{ selectedBooking.date }}</p>
        <p><strong>Bokad av:</strong> User {{ selectedBooking.userId }}</p>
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
  box-shadow: 0 4px 6px rgba(0,0,0,0.1);
  font-family: Arial, sans-serif;
}

.header {
  display: flex;
  justify-content: center;
  margin-bottom: 10px;
}

.week-navigation {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.week-navigation button {
  padding: 8px 16px;
  background-color: #3498db;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.week-navigation button:hover {
  background-color: #2980b9;
}

.dropdown-container {
  display: flex;
  justify-content: center;
  margin-bottom: 20px;
}

.resource-dropdown {
  padding: 5px;
  font-size: 14px;
  border: 1px solid #ccc;
  border-radius: 4px;
  width: 50%;
}

.calendar-container {
  overflow-x: auto;
}

.calendar {
  display: flex;
  min-width: fit-content;
}

.time-column {
  display: flex;
  flex-direction: column;
  width: 45px;
}

.time-header {
  height: 40px;
  border-bottom: 1px solid #ddd;
}

.time-slots {
  display: flex;
  flex-direction: column;
}

.time-slot {
  height: 60px;
  text-align: right;
  padding-right: 5px;
  font-size: 12px;
  color: #666;
  display: flex;
  align-items: flex-end;
  justify-content: flex-end;
  border-bottom: 1px solid #eee;
}

.days-container {
  display: flex;
  flex-direction: column;
  flex: 1;
  min-width: 315px;
}

.days-header {
  display: flex;
  height: 40px;
}

.day-header {
  flex: 1;
  min-width: 45px;
  width: 45px;
  text-align: center;
  font-weight: bold;
  padding: 10px 0;
  background: #f1f1f1;
  border-bottom: 1px solid #ddd;
  position: sticky;
  top: 0;
  z-index: 2;
  font-size: 0.9rem;
}

.days {
  display: flex;
}

.day-column {
  flex: 1;
  min-width: 45px;
  width: 45px;
  position: relative;
  border-right: 1px solid #ddd;
}

.resource-columns {
  display: flex;
  height: 1440px;
}

.resource-column {
  position: relative;
  flex: 1;
  width: 100%;
  padding: 0 5px;
  box-sizing: border-box;
}

.bookings {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
}

.booking-line {
  position: absolute;
  border-radius: 5px;
  cursor: pointer;
  overflow: hidden;
  border: 1px solid rgba(0, 0, 0, 0.2);
  box-sizing: border-box;
  transition: all 0.2s ease;
  width: 90%;
  left: 5%;
}

.booking-line:hover {
  transform: scale(1.05);
  z-index: 3;
}

.booking-line.ongoing-booking {
  border: 2px solid #0056b3; /* Blå ram för pågående bokningar */
}

.popup-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0,0,0,0.6);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 10;
}

.popup {
  background: #fff;
  padding: 20px;
  border-radius: 8px;
  width: 90%;
  max-width: 400px;
  position: relative;
  text-align: left;
}

.close-button {
  position: absolute;
  top: 10px;
  right: 10px;
  background: #dc3545;
  color: white;
  border: none;
  border-radius: 50%;
  width: 25px;
  height: 25px;
  cursor: pointer;
}

@media (max-width: 800px) {
  .admin-booking-overview {
    padding: 10px;
  }
  
  .time-column {
    width: 40px;
  }
  
  .day-header,
  .day-column {
    min-width: 40px;
    width: 40px;
    font-size: 0.8rem;
  }
}
</style>