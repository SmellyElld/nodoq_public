<script setup>
// Importera nödvändiga moduler och funktioner
import { ref, computed, onMounted } from 'vue';
import APIService from '@/services/APIService';

// Props to determine if the component is in admin mode
const props = defineProps({
  isAdmin: {
    type: Boolean,
    default: false
  }
});

// Variabler för att lagra bokningar, resurser och användarval
const bookings = ref([]); // Alla bokningar
const resources = ref([]); // Alla resurser
const selectedResource = ref('all'); // Vald resurs (standard: alla)
const selectedDate = ref(new Date()); // Valt datum (standard: idag)

// Funktion för att hämta bokningar och resurser från API
const fetchBookingsAndResources = async () => {
  try {
    bookings.value = await APIService.get('bookings'); // Hämta bokningar
    resources.value = await APIService.get('resources'); // Hämta resurser

    // Assign a random resource if the user is not an admin
    if (!props.isAdmin && resources.value.length > 0) {
      const randomIndex = Math.floor(Math.random() * resources.value.length);
      selectedResource.value = resources.value[randomIndex].id;
    }
  } catch (err) {
    console.error('Failed to fetch data:', err); // Logga fel vid misslyckande
  }
};

// Körs när komponenten monteras
onMounted(fetchBookingsAndResources);

// Ordning för veckodagar
const orderedDays = ["Mån", "Tis", "Ons", "Tor", "Fre", "Lör", "Sön"];

// Funktion för att navigera till föregående vecka
const goToPreviousWeek = () => {
  selectedDate.value = new Date(selectedDate.value.setDate(selectedDate.value.getDate() - 7));
};

// Funktion för att navigera till nästa vecka
const goToNextWeek = () => {
  selectedDate.value = new Date(selectedDate.value.setDate(selectedDate.value.getDate() + 7));
};

// Transformerar bokningar för att inkludera extra information
const transformedBookings = computed(() => {
  return bookings.value.flatMap(booking => {
    if (!booking.dateFrom || !booking.dateTo) return []; // Ignorera bokningar utan datum

    const dateFrom = new Date(booking.dateFrom);
    const dateTo = new Date(booking.dateTo);

    if (isNaN(dateFrom.getTime()) || isNaN(dateTo.getTime())) return []; // Ignorera ogiltiga datum

    const resource = resources.value.find(r => r.id === booking.resourceId); // Hitta resurs för bokningen
    const formatTime = (date) => {
      return date.toLocaleTimeString('sv-SE', { 
        hour: '2-digit', 
        minute: '2-digit',
        hour12: false
      });
    };

    const bookingsForDays = [];
    let currentDate = new Date(dateFrom);

    // Dela upp bokningar som sträcker sig över flera dagar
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

// Filtrerar bokningar för den valda veckan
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
    return props.isAdmin ? weekFiltered : weekFiltered.slice(0, 1); // Visa alla bokningar för admin, endast en för användare
  } else {
    const filtered = weekFiltered.filter(booking => booking.resourceId === parseInt(selectedResource.value));
    return props.isAdmin ? filtered : filtered.slice(0, 1); // Visa alla bokningar för admin, endast en för användare
  }
});

// Beräknar topposition för en bokning i kalendern
const calculateTopPosition = (booking) => {
  return booking.startMinutes + 'px';
};

// Beräknar höjden för en bokning i kalendern
const calculateHeight = (booking) => {
  return booking.durationMinutes + 'px';
};

// Hanterar val av bokning
const selectedBooking = ref(null);
const selectBooking = booking => { selectedBooking.value = booking; };
const closePopup = () => { selectedBooking.value = null; };

// Hämtar bokningar för en specifik resurs och dag
const getBookingsForResourceAndDay = (resourceId, day) => {
  return weekBookings.value.filter(booking => booking.resourceId === resourceId && booking.day === day);
};

// Kontrollerar om en bokning pågår just nu
const isOngoingBooking = (booking) => {
  const now = new Date();
  const bookingStart = new Date(booking.utcDateFrom);
  const bookingEnd = new Date(booking.utcDateTo);
  return now >= bookingStart && now <= bookingEnd;
};
</script>

<template>
  <!-- Bokningsöversikt -->
  <div :class="['admin-booking-overview', { 'admin-small': isAdmin }]">
    <!-- Rubrik -->
    <div class="header">
    </div>
    <!-- Navigering för veckor -->
    <div class="week-navigation">
      <button @click="goToPreviousWeek">&lt;</button>
      <span>{{ selectedDate.toLocaleDateString('sv-SE', { year: 'numeric', month: 'long', day: 'numeric' }) }}</span>
      <button @click="goToNextWeek">&gt;</button>
    </div>
    
    <!-- Dropdown för resurser -->
    <div class="dropdown-container">
      <select v-model="selectedResource" class="resource-dropdown">
        <!-- Show "Alla bokningar" only if the user is an admin -->
        <option v-if="isAdmin" value="all">Alla bokningar</option>
        <option v-for="resource in resources" :key="resource.id" :value="resource.id">
          {{ resource.name }}
        </option>
      </select>
    </div>

    <!-- Kalender -->
    <div class="calendar-container">
      <div class="calendar">
        <!-- Tidskolumn -->
        <div class="time-column">
          <div class="time-header"></div>
          <div class="time-slots">
            <div v-for="hour in 24" :key="hour" class="time-slot">
              {{ hour.toString().padStart(2, '0') }}:00
            </div>
          </div>
        </div>

        <!-- Dagar och bokningar -->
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

    <!-- Popup för bokningsdetaljer -->
    <div v-if="selectedBooking" class="popup-overlay" @click.self="closePopup">
      <div class="popup">
        <button class="close-button" @click="closePopup">Stäng</button>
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
/* Ensure the page fully fills the viewport */
html, body {
  height: 100%;
  margin: 0;
  padding: 0;
  overflow: hidden; /* Disable page scrolling */
}

.admin-booking-overview {
  display: flex;
  flex-direction: column;
  height: 100%; /* Take full height of the viewport */
  width: 100%; /* Take full width of the viewport */
  margin: 0; /* Remove any margin */
  padding: 0; /* Remove padding */
  background: #ffffff;
  font-family: Arial, sans-serif;
  box-sizing: border-box; /* Include padding and borders in dimensions */
}

.admin-booking-overview.admin-small {
  height: 90vh;
  width: 50vh; /* Smaller width for admin view */
  margin: auto; /* Center the component */
  border: 1px solid #ddd;
  border-radius: 8px;
  overflow: hidden; /* Prevent content overflow */
}

.admin-booking-overview.admin-full {
  height: 100vh; /* Ensure full height for admin view */
  width: 100%; /* Full width */
  overflow: hidden; /* Prevent content overflow */
}

.header {
  display: flex;
  justify-content: center;
  margin: 0;
  padding: 10px 0;
  background-color: #f1f1f1;
  border-bottom: 1px solid #ddd;
}

.week-navigation {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px;
  background-color: #f9f9f9;
  border-bottom: 1px solid #ddd;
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
  padding: 10px;
  background-color: #f9f9f9;
  border-bottom: 1px solid #ddd;
}

.resource-dropdown {
  padding: 5px;
  font-size: 14px;
  border: 1px solid #ccc;
  border-radius: 4px;
  width: 50%;
}

/* Allow scrolling only within the calendar container */
.calendar-container {
  flex: 1; /* Take up remaining space */
  overflow-x: auto;
  overflow-y: auto; /* Enable vertical scrolling */
  border: 1px solid #ddd;
  background-color: #ffffff;
}

.calendar {
  display: flex;
  min-width: fit-content;
}

.time-column {
  display: flex;
  flex-direction: column;
  width: 45px;
  overflow-y: auto; /* Allow scrolling for the time column */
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
  overflow-y: auto; /* Allow scrolling for the days */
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
  overflow-x: auto; /* Allow horizontal scrolling for the days */
}

.day-column {
  flex: 1;
  min-width: 45px;
  width: 45px;
  position: relative;
  border-right: 1px solid #ddd;
  overflow-y: auto; /* Allow scrolling for each day */
}

.resource-columns {
  display: flex;
  height: 1440px; /* Height to represent 24 hours */
  overflow-y: auto; /* Allow scrolling for resources */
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
  border: 2px solid #0056b3; /* Blue border for ongoing bookings */
}

.popup-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.6);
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
    padding: 0; /* Ensure no padding in smaller screens */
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

@media (max-width: 600px) {
  .calendar-container {
    max-height: 80vh; /* Adjust height to 80% of viewport height */
    overflow-y: auto; /* Enable vertical scrolling */
  }

  .resource-columns {
    height: 1440px; /* Maintain height for resources */
    overflow-y: auto; /* Enable scrolling for resources */
  }
}
</style>