<script setup>
import { ref, computed, onMounted } from 'vue';
import APIService from '@/services/APIService';

const bookings = ref([]);
const resources = ref([]);
const selectedResource = ref('all');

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

const transformedBookings = computed(() => {
  return bookings.value
    .map(booking => {
      if (!booking.dateFrom || !booking.dateTo) return null;

      const dateFrom = new Date(booking.dateFrom);
      const dateTo = new Date(booking.dateTo);

      if (isNaN(dateFrom.getTime()) || isNaN(dateTo.getTime())) return null;

      const localDateFrom = new Date(dateFrom);
      const localDateTo = new Date(dateTo);
      
      const resource = resources.value.find(r => r.id === booking.resourceId);
      const dayIndex = (localDateFrom.getDay() + 6) % 7;
      const day = orderedDays[dayIndex];
      
      const formatTime = (date) => {
        return date.toLocaleTimeString('sv-SE', { 
          hour: '2-digit', 
          minute: '2-digit',
          hour12: false
        }).replace(/\./g, ':');
      };

      const startMinutes = localDateFrom.getHours() * 60 + localDateFrom.getMinutes();
      const durationMinutes = Math.max(1, Math.floor((dateTo - dateFrom) / 60000));

      return {
        id: booking.id,
        userId: booking.userId,
        resource: resource?.name || `Res ${booking.resourceId}`,
        color: resource?.color || '#ccc',
        date: localDateFrom.toISOString().split('T')[0],
        time: formatTime(localDateFrom),
        endTime: formatTime(localDateTo),
        day,
        resourceId: booking.resourceId,
        startMinutes,
        durationMinutes,
        utcDateFrom: dateFrom,
        utcDateTo: dateTo
      };
    })
    .filter(b => b !== null);
});

const weekBookings = computed(() => {
  const today = new Date();
  const dayIndex = (today.getDay() + 6) % 7;
  const startOfWeek = new Date(today);
  startOfWeek.setHours(0, 0, 0, 0);
  startOfWeek.setDate(today.getDate() - dayIndex);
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

const getOverlappingGroups = (day) => {
  const dayBookings = weekBookings.value.filter(b => b.day === day).sort((a, b) => a.startMinutes - b.startMinutes);
  const groups = [];
  let currentGroup = [];

  dayBookings.forEach(booking => {
    if (currentGroup.length === 0 || 
        booking.startMinutes < currentGroup[currentGroup.length-1].startMinutes + currentGroup[currentGroup.length-1].durationMinutes) {
      currentGroup.push(booking);
    } else {
      groups.push(currentGroup);
      currentGroup = [booking];
    }
  });

  if (currentGroup.length > 0) {
    groups.push(currentGroup);
  }

  return groups;
};

const calculateBookingWidth = (group, booking, index) => {
  if (group.length === 1) return '100%';
  
  // Beräkna total överlappningstid för denna bokning
  let totalOverlap = 0;
  for (let i = 0; i < group.length; i++) {
    if (i !== index) {
      const other = group[i];
      const overlapStart = Math.max(booking.startMinutes, other.startMinutes);
      const overlapEnd = Math.min(
        booking.startMinutes + booking.durationMinutes,
        other.startMinutes + other.durationMinutes
      );
      totalOverlap += Math.max(0, overlapEnd - overlapStart);
    }
  }
  
  // Basbredd minskas baserat på överlappning
  const baseWidth = 100 / group.length;
  const widthReduction = (totalOverlap / booking.durationMinutes) * 50;
  return `${Math.max(20, baseWidth - widthReduction)}%`;
};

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
              <div class="bookings">
                <template v-for="group in getOverlappingGroups(day)">
                  <div 
                    v-for="(booking, i) in group"
                    class="booking-line"
                    :style="{
                      top: calculateTopPosition(booking),
                      height: calculateHeight(booking),
                      backgroundColor: booking.color,
                      left: i > 0 ? 'auto' : '0',
                      right: i > 0 ? '0' : 'auto',
                      width: calculateBookingWidth(group, booking, i),
                      'z-index': i
                    }"
                    @click="selectBooking(booking)"
                  ></div>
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

.bookings {
  position: relative;
  height: 1440px;
}

.booking-line {
  position: absolute;
  border-radius: 3px;
  cursor: pointer;
  overflow: hidden;
  border: 1px solid rgba(0,0,0,0.1);
  box-sizing: border-box;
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