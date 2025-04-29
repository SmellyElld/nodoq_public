<script setup>
import { ref, computed, onMounted } from 'vue';
import APIService from '@/services/APIService';
import DroppDown from '@/components/DroppDown.vue';
import { useUserStore } from '@/stores/userStore';

const WEEKDAYS = ["Mån", "Tis", "Ons", "Tor", "Fre", "Lör", "Sön"];

const props = defineProps({
  isAdmin: { type: Boolean, default: false }
});

const bookings = ref([]);         // Alla bokningar
const resources = ref([]);        // Alla resurser
const selectedResource = ref('all'); // Vald resurs
const selectedDate = ref(new Date()); // Valt datum
const selectedBooking = ref(null);    // Vald bokning för detaljer
const selectBookingUser = ref(null);

onMounted(fetchBookingsAndResources);


// Hämtar bokningar och resurser från API
async function fetchBookingsAndResources() {
  try {
    const [bookingsData, resourcesData] = await Promise.all([
      APIService.get('bookings'),
      APIService.get('resources')
    ]);
    bookings.value = bookingsData;
    resources.value = resourcesData;

    // Tilldela en slumpmässig resurs om användaren inte är admin
    if (!props.isAdmin && resources.value.length > 0) {
      selectedResource.value = resources.value[Math.floor(Math.random() * resources.value.length)].id;
    }
  } catch (error) {
    console.error('Fel vid hämtning av data:', error);
  }
}


// Formaterar tid enligt 24-timmarsformat
const formatTime = (date) => {
  return date.toLocaleTimeString('sv-SE', {
    hour: '2-digit',
    minute: '2-digit',
    hour12: false
  });
};

// Formaterar bokningstid med stöd för flerdagsbokningar
const formatBookingTime = (dateFrom, dateTo) => {
  const start = new Date(dateFrom);
  const end = new Date(dateTo);
  
  if (start.toDateString() !== end.toDateString()) {
    const startStr = start.toLocaleDateString('sv-SE') + ' ' + formatTime(start);
    const endStr = end.toLocaleDateString('sv-SE') + ' ' + formatTime(end);
    return `${startStr} - ${endStr}`;
  }
  return `${formatTime(start)} - ${formatTime(end)}`;
};

/**
 * Hämtar den fullständiga bokningstiden för en bokning
 * @param {Object} booking - Den aktuella bokningsdelen
 * @returns {string} Formaterad tidsperiod för hela bokningen
 */
const getFullBookingTime = (booking) => {
  // Hitta originalbokningen från bookings array
  const originalBooking = bookings.value.find(b => b.id === booking.id);
  if (!originalBooking) return booking.time;

  // Formatera hela bokningsperioden
  return formatBookingTime(originalBooking.dateFrom, originalBooking.dateTo);
};

/**
 * Hämtar bokningens fullständiga datum
 * @param {Object} booking - Den aktuella bokningsdelen
 * @returns {string} Formaterat datumintervall
 */
const getFullBookingDates = (booking) => {
  const originalBooking = bookings.value.find(b => b.id === booking.id);
  if (!originalBooking) return booking.date;

  const startDate = new Date(originalBooking.dateFrom);
  const endDate = new Date(originalBooking.dateTo);
  
  if (startDate.toDateString() === endDate.toDateString()) {
    return startDate.toLocaleDateString('sv-SE');
  }
  
  return `${startDate.toLocaleDateString('sv-SE')} - ${endDate.toLocaleDateString('sv-SE')}`;
};


//Bearbetar och transformerar bokningar för visning
const transformedBookings = computed(() => {
  return bookings.value.flatMap(booking => {
    if (!booking.dateFrom || !booking.dateTo) return []; // Ignorera bokningar utan datum

    const dateFrom = new Date(booking.dateFrom);
    const dateTo = new Date(booking.dateTo);

    if (isNaN(dateFrom.getTime()) || isNaN(dateTo.getTime())) return []; // Ignorera ogiltiga datum

    const resource = resources.value.find(r => r.id === booking.resourceId); // Hitta resurs för bokningen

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
        time: formatBookingTime(currentDate, nextDay < dateTo ? nextDay : dateTo),
        endTime: formatTime(nextDay < dateTo ? nextDay : dateTo),
        day: WEEKDAYS[(currentDate.getDay() + 6) % 7],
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

// Filtrerar bokningar för vald vecka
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

//Navigerar till föregående vecka
const goToPreviousWeek = () => {
  selectedDate.value = new Date(selectedDate.value.setDate(selectedDate.value.getDate() - 7));
};


//Navigerar till nästa vecka
const goToNextWeek = () => {
  selectedDate.value = new Date(selectedDate.value.setDate(selectedDate.value.getDate() + 7));
};


//Beräknar position från toppen för en bokning
const calculateTopPosition = (booking) => booking.startMinutes + 'px';

//Beräknar höjd för en bokning
const calculateHeight = (booking) => booking.durationMinutes + 'px';


// Kontrollerar om en bokning pågår just nu
const isOngoingBooking = (booking) => {
  const now = new Date();
  const start = new Date(booking.utcDateFrom);
  const end = new Date(booking.utcDateTo);
  return now >= start && now <= end;
};

// Hämtar bokningar för specifik resurs och dag
const getBookingsForResourceAndDay = (resourceId, day) => {
  return weekBookings.value.filter(booking => 
    booking.resourceId === resourceId && booking.day === day
  );
};


// Hanterar val av bokning
const selectBooking = (booking) => {
  selectedBooking.value = booking;
  getUser(booking.userId);
};


// Stänger detaljvyn för bokning
const closePopup = () => {
  selectedBooking.value = null;
};


// Beräknar veckonumret för ett givet datum
const getWeekNumber = (date) => {
  const tempDate = new Date(date.getTime());
  tempDate.setHours(0, 0, 0, 0);
  tempDate.setDate(tempDate.getDate() + 3 - ((tempDate.getDay() + 6) % 7));
  const week1 = new Date(tempDate.getFullYear(), 0, 4);
  return 1 + Math.round(((tempDate - week1) / 86400000 - 3 + ((week1.getDay() + 6) % 7)) / 7);
};

function getUser(id) {
  useUserStore().getUsers(id)
    .then((data) => selectBookingUser.value = data);
}

function getFormatedUserText(id) {
  if (selectBookingUser.value?.id != id) {
    return null;
  }

  const user = selectBookingUser.value;

  if (user.firstname && user.lastname) {
    return `${user.firstname} ${user.lastname} (${user.id})`
  }
  return user.email
}

</script>

<template>
  <div :class="['admin-booking-overview', { 'admin-full': isAdmin }]">
    <div class="header" v-if="!isAdmin">
    </div>
    <!-- Navigering för veckor -->
    <div class="week-navigation">
      <button @click="goToPreviousWeek">&lt;</button>
      <span>Vecka {{ getWeekNumber(selectedDate) }}</span>
      <button @click="goToNextWeek">&gt;</button>
    </div>
    
    <!-- Dropdown för resurser -->
    <div class="dropdown-container">
      <DroppDown 
        :options="resources.map(resource => ({...resource, selected: resource.id === selectedResource?.id, text: resource.name}))"
        :firstOption="isAdmin ? {text: 'Alla bokningar', id: 'all'} : undefined"
        :search="true"
        placeholder="Välj en resurs..."
        @choice="(resource) => selectedResource = resource.id"
      />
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
            <div v-for="(day, index) in WEEKDAYS" :key="index" class="day-header">
              {{ day }}
            </div>
          </div>
          <div class="days">
            <div v-for="(day, index) in WEEKDAYS" :key="index" class="day-column">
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

    <!-- Uppdaterad Popup med mindre storlek -->
    <div v-if="selectedBooking" class="booking-popup-overlay" @click.self="closePopup">
  <div class="booking-popup">
    <button class="booking-close-button" @click="closePopup" title="Stäng">×</button>
    <h3>Detaljer om bokning</h3>
    <p v-if="isAdmin"><strong>Resurs:</strong> {{ selectedBooking.resource }}</p>
    <p><strong>Tid:</strong> {{ getFullBookingTime(selectedBooking) }}</p>
    <p><strong>Datum:</strong> {{ getFullBookingDates(selectedBooking) }}</p>
    <p v-if="isAdmin"><strong>Bokad av:</strong> {{ getFormatedUserText(selectedBooking.userId) ?? selectedBooking.userId }}</p>
  </div>
    </div>
  </div>
</template>

<style scoped>
html, body {
  height: 100%;
  margin: 0;
  padding: 0;
  overflow: hidden;
}

.admin-booking-overview {
  display: flex;
  flex-direction: column;
  height: 100%;
  width: 100%;
  margin: 0;
  padding: 0;
  background: #ffffff;
  font-family: Arial, sans-serif;
  box-sizing: border-box;
}

.admin-booking-overview.admin-small {
  height: 90vh;
  width: 50vh;
  margin: auto;
  border: 1px solid #ddd;
  border-radius: 8px;
  overflow: hidden;
}

.admin-booking-overview.admin-full {
  height: 100vh;
  width: 100%;
  overflow: hidden;
}

.header {
  display: flex;
  justify-content: center;
  margin: 0;
  padding: 1rem 0;
  background-color: #f1f1f1;
  border-bottom: 1px solid #ddd;
}

.week-navigation {
  display: flex;
  justify-content: space-around;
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

.calendar-container {
  flex: 1;
  overflow-x: auto;
  overflow-y: auto;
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
  overflow-y: auto;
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
  overflow-y: auto;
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
  overflow-x: auto;
}

.day-column {
  flex: 1;
  min-width: 45px;
  width: 45px;
  position: relative;
  border-right: 1px solid #ddd;
  overflow-y: auto;
}

.resource-columns {
  display: flex;
  height: 1440px;
  overflow-y: auto;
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

.booking-line.ongoing-booking {
  border: 2px solid #0056b3;
}

/* Uppdaterade popup-stilar */
.booking-popup-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.6);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.booking-popup {
  background: #fff;
  padding: 15px;
  border-radius: 6px;
  width: 250px;
  position: relative;
  box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.booking-close-button {
  position: absolute;
  top: 2px;
  right: 2px;
  width: 16px;
  height: 16px;
  font-size: 12px;
  cursor: pointer;
  padding: 0;
  margin: 0;
  line-height: 1;
  display: flex;
  align-items: center;
  justify-content: center;
}

.booking-popup h3 {
  margin-top: 5px;
  margin-bottom: 10px;
  font-size: 14px;
}

.booking-popup p {
  margin: 5px 0;
  font-size: 12px;
}

.booking-card .time {
  font-size: 0.8rem;
  white-space: normal;
  line-height: 1.2;
  padding: 2px;
}

@media (max-width: 800px) {
  .admin-booking-overview {
    padding: 0;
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
    max-height: 80vh;
    overflow-y: auto;
  }

  .resource-columns {
    height: 1440px;
    overflow-y: auto;
  }

  .booking-popup {
    width: 220px;
    padding: 12px;
  }
  
  .booking-close-button {
    width: 14px;
    height: 14px;
    font-size: 11px;
  }
}
</style>