<script setup>
import { ref, computed, onMounted } from 'vue';
import APIService from '@/services/APIService';

// Fetch bookings from API
const bookings = ref([]);
const resources = ref([]);
const selectedResource = ref('all');

onMounted(() => {
  APIService.get('bookings')
    .then(data => {
      console.log("API Data:", data);
      bookings.value = data;
    })
    .catch(err => { console.error("Failed to fetch bookings", err); });

  APIService.get('resources')
    .then(data => {
      console.log("Resources Data:", data);
      resources.value = data;
    })
    .catch(err => { console.error("Failed to fetch resources", err); });
});

// Ordered weekday labels (Monday first)
const orderedDays = ["Mån", "Tis", "Ons", "Tor", "Fre", "Lör", "Sön"];

// Transform API bookings and compute weekday based on dateFrom
const transformedBookings = computed(() => {
  return bookings.value
    .map(booking => {
      if (!booking.dateFrom || !booking.dateTo) return null;
      const [datePart, timePart] = booking.dateFrom.split(' ');
      const [, endTimePart] = booking.dateTo.split(' ');
      const bookingDate = new Date(datePart);
      // Adjust getDay() so that Monday is first
      const day = orderedDays[(bookingDate.getDay() + 6) % 7];
      return {
        id: booking.id,
        userId: booking.userId,
        resource: booking.resourceId === 2 ? "Bastu" : booking.resourceId === 4 ? "Vedhus" : `Res ${booking.resourceId}`,
        date: datePart,
        time: timePart.substring(0, 5),
        endTime: endTimePart.substring(0, 5),
        day,
        resourceId: booking.resourceId
      };
    }).filter(b => b !== null);
});

// Compute current week boundaries (Monday to Sunday)
const weekBookings = computed(() => {
  const today = new Date();
  const dayIndex = (today.getDay() + 6) % 7;
  const startOfWeek = new Date(today);
  startOfWeek.setHours(0, 0, 0, 0);
  startOfWeek.setDate(today.getDate() - dayIndex);
  const endOfWeek = new Date(startOfWeek);
  endOfWeek.setDate(startOfWeek.getDate() + 6);
  console.log("Start of Week:", startOfWeek, "End of Week:", endOfWeek);
  const weekFiltered = transformedBookings.value.filter(booking => {
    const bookingDate = new Date(booking.date + "T00:00:00");
    console.log(`Booking Date: ${bookingDate}, Booking ID: ${booking.id}`);
    return bookingDate >= startOfWeek && bookingDate <= endOfWeek;
  });
  if (selectedResource.value === 'all') {
    return weekFiltered;
  } else {
    return weekFiltered.filter(booking => booking.resourceId === parseInt(selectedResource.value));
  }
});

// Utility functions can be defined in a separate block:
function calculateTopPosition(time) {
  const [hour, minute] = time.split(':').map(Number);
  return (hour * 50) + ((minute / 60) * 50) + 'px';
}
function calculateHeight(startTime, endTime) {
  const [sHour, sMinute] = startTime.split(':').map(Number);
  const [eHour, eMinute] = endTime.split(':').map(Number);
  const startTotal = sHour * 60 + sMinute;
  const endTotal = eHour * 60 + eMinute;
  return ((endTotal - startTotal) / 60 * 50) + 'px';
}

// Popup handling remains as before
const selectedBooking = ref(null);
const selectBooking = booking => { selectedBooking.value = booking; };
const closePopup = () => { selectedBooking.value = null; };
</script>

<template>
  <div class="admin-booking-overview">
    <div class="header">
      <h1>Bokningsöversikt</h1>
    </div>
    <div class="dropdown-container">
      <select v-model="selectedResource" class="resource-dropdown">
        <option value="all">Alla bokningar</option>
        <option v-for="resource in resources" :key="resource.id" :value="resource.id">
          {{ resource.name }}
        </option>
      </select>
    </div>
    <div class="calendar">
      <div class="time-slots">
        <div v-for="hour in 24" :key="hour" class="time-slot">{{ hour.toString().padStart(2, '0') }}:00</div>
      </div>
      <div class="days">
        <!-- Render one column per weekday -->
        <div v-for="(day, index) in orderedDays" :key="index" class="day-column">
          <div class="day-name">{{ day }}</div>
          <div class="bookings">
            <div 
              v-for="booking in weekBookings.filter(b => b.day === day)" 
              :key="booking.id" 
              class="booking-line"
              :style="{
                top: calculateTopPosition(booking.time),
                height: calculateHeight(booking.time, booking.endTime),
                backgroundColor: (booking.resource === 'Bastu' ? '#FFDDC1' : booking.resource === 'Vedhus' ? '#FFABAB' : '#ccc')
              }"
              @click="selectBooking(booking)"
            ></div>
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
  position: relative;
}
.header {
  display: flex;
  justify-content: center;
  margin-bottom: 10px;
}
.dropdown-container {
  display: flex;
  justify-content: center;
  margin-bottom: 20px;
}
.resource-dropdown {
  padding: 5px; /* Adjusted padding to make the dropdown smaller */
  font-size: 14px; /* Adjusted font size */
  border: 1px solid #ccc;
  border-radius: 4px;
  width: 50%; /* Adjusted width to make it half the length */
}
.calendar {
  display: flex;
}
.time-slots {
  display: flex;
  flex-direction: column;
  margin-right: 10px;
}
.time-slot {
  height: 50px;
  border-bottom: 1px solid #ddd;
  text-align: right;
  padding-right: 5px;
  font-size: 12px;
  color: #666;
}
.days {
  display: flex;
  flex: 1;
}
.day-column {
  position: relative;
  width: 90px; /* Adjusted to make columns narrower */
  margin-right: 5px;
  border: 1px solid #ddd;
}
.day-name {
  text-align: center;
  font-weight: bold;
  padding: 10px 0;
  background: #f1f1f1;
}
.bookings {
  position: relative;
  height: calc(100% - 40px);
}
.booking-line {
  position: absolute;
  left: 0;
  right: 0;
  border-radius: 4px;
  cursor: pointer;
  font-size: 12px;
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

/* Mobile responsiveness */
@media (max-width: 800px) {
  .admin-booking-overview {
    padding: 10px;
  }
  .calendar {
    height: 600px;
  }
  .day-column {
    width: 30px;
  }
  .day-name {
    padding: 5px 0;
    font-size: 0.9rem;
  }
  .booking-line {
    font-size: 10px;
    padding: 3px;
  }
  .view-toggle button {
    padding: 5px 8px;
    font-size: 0.8rem;
  }
}
</style>