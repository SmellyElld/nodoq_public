<template>
  <div :class="['kiosk-container', ongoingBooking ? 'ongoing-frame' : 'free-frame']">
    <!-- Resource Selection -->
    <div v-if="!selectedResource" class="resource-selection">
      <h2>Kiosk vy</h2>
      <h3>Välj resurs</h3>
      <div class="resource-selector">
        <button
          v-for="resource in resources"
          :key="resource.id"
          class="resource-button"
          @click="selectResource(resource)"
        >
          {{ resource.name }}
        </button>
      </div>
    </div>

    <!-- Booking Schedule -->
    <div v-else class="booking-section">
      <h3>Bokningsläge för {{ selectedResource.name }}</h3>
      <div class="booking-list">
        <template v-for="(group, date) in groupedBookings" :key="date">
          <!-- Datumrubrik -->
          <div class="date-header">{{ formatDate(date) }}</div>
          <!-- Bokningar för det datumet -->
          <div 
            v-for="(booking, index) in group" 
            :key="index" 
            class="booking-card"
            :class="{ 'ongoing-booking': isOngoingBooking(booking) }"
          >
            <div class="time">{{ formatTime(booking.dateFrom) }} - {{ formatTime(booking.dateTo) }}</div>
          </div>
        </template>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useBookingsStore } from '@/stores/bookingsStore';
import { useResourcesStore } from '@/stores/resourcesStore';

const bookingsStore = useBookingsStore();
const resourcesStore = useResourcesStore();

const resources = ref([]);
const selectedResource = ref(null);
const bookings = ref([]);

onMounted(async () => {
  try {
    resources.value = await resourcesStore.getResources();
    bookings.value = await bookingsStore.getBookings();
  } catch (error) {
    console.error('Failed to fetch data:', error);
  }
});

// Filtrera bokningar för den valda resursen och dagens datum eller senare
const filteredBookings = computed(() => {
  if (!selectedResource.value) return [];
  const today = new Date();
  today.setHours(0, 0, 0, 0); // Sätt tiden till början av dagen
  return bookings.value.filter(booking => {
    const bookingDate = new Date(booking.dateFrom);
    return booking.resourceId === selectedResource.value.id && bookingDate >= today;
  });
});

// Gruppera bokningar efter datum
const groupedBookings = computed(() => {
  const groups = {};
  filteredBookings.value.forEach(booking => {
    const date = booking.dateFrom.split('T')[0]; // Extrahera datumdelen
    if (!groups[date]) {
      groups[date] = [];
    }
    groups[date].push(booking);
  });
  return groups;
});

// Kontrollera om det finns en pågående bokning
const ongoingBooking = computed(() => {
  const now = new Date();
  return filteredBookings.value.some(booking => {
    const bookingStart = new Date(booking.dateFrom);
    const bookingEnd = new Date(booking.dateTo);
    return now >= bookingStart && now < bookingEnd; // Samma logik som ovan
  });
});

// Kontrollera om en specifik bokning är pågående
const isOngoingBooking = (booking) => {
  const now = new Date();
  const bookingStart = new Date(booking.dateFrom);
  const bookingEnd = new Date(booking.dateTo);
  return now >= bookingStart && now < bookingEnd; // Kontrollera att nuvarande tid är mellan start och slut
};

// Formatera tid
const formatTime = (isoString) => {
  const date = new Date(isoString);
  return date.toLocaleTimeString('sv-SE', { hour: '2-digit', minute: '2-digit' });
};

// Formatera datum
const formatDate = (isoString) => {
  const date = new Date(isoString);
  return date.toLocaleDateString('sv-SE', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
};

const selectResource = (resource) => {
  selectedResource.value = resource;
};
</script>

<style scoped>
.kiosk-container {
  max-width: 800px;
  margin: auto;
  padding: 40px;
  background: #ffffff;
  border-radius: 16px;
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
  font-family: 'Inter', sans-serif;
  text-align: center;
  color: #333;
  border: 10px solid transparent; /* Dynamisk ram */
}

.ongoing-frame {
  border-color: red; /* Röd ram för pågående bokningar */
}

.free-frame {
  border-color: green; /* Grön ram om ingen bokning är pågående */
}

h2 {
  font-size: 2.5rem;
  font-weight: 700;
  margin-bottom: 20px;
  color: #2c3e50;
}

h3 {
  font-size: 1.8rem;
  font-weight: 600;
  margin-bottom: 30px;
  color: #34495e;
}

.resource-selector {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.resource-button {
  width: 100%;
  padding: 20px;
  font-size: 1.2rem;
  font-weight: 500;
  margin-bottom: 15px;
  border-radius: 12px;
  cursor: pointer;
  border: none;
  background-color: #f8f9fa;
  color: #333;
  transition: all 0.3s ease;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.resource-button:hover {
  background-color: #e9ecef;
  transform: translateY(-2px);
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

.booking-section {
  margin-top: 30px;
}

.booking-list {
  max-height: 600px;
  overflow-y: auto;
  margin-bottom: 30px;
  padding: 10px;
  border-radius: 12px;
  background-color: #f8f9fa;
}

.date-header {
  font-size: 1.2rem;
  font-weight: bold;
  margin: 20px 0 10px;
  color: #2c3e50;
  text-align: left;
}

.booking-card {
  padding: 20px;
  font-size: 1.1rem;
  font-weight: 500;
  margin-bottom: 10px;
  border-radius: 12px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  transition: all 0.3s ease;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  background-color: #d3d3d3; /* Alla bokningar är gråa */
}

.booking-card.ongoing-booking {
  background-color: #007bff; /* Blå färg för pågående bokningar */
  color: white;
}

.booking-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

/* Responsive Design */
@media (max-width: 768px) {
  .kiosk-container {
    padding: 20px;
  }

  h2 {
    font-size: 2rem;
  }

  h3 {
    font-size: 1.5rem;
  }

  .resource-button {
    font-size: 1rem;
    padding: 15px;
  }

  .booking-card {
    font-size: 1rem;
    padding: 15px;
  }
}
</style>
