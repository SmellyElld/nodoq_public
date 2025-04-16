<template>
  <div :class="['kiosk-container', { 'ongoing-booking': hasOngoingBooking }]">
    <!-- Resource Selection -->
    <div v-if="!selectedResource" class="resource-selection">
      <h2>Kiosk vy</h2>
      <h3>Välj resurs</h3>
      <div class="search-container">
        <input 
          v-model="searchQuery" 
          type="text" 
          placeholder="Sök resurs..." 
          class="search-input" 
        />
      </div>
      <div class="dropdown-container">
        <select v-model="selectedResource" class="resource-dropdown">
          <option :value="null" disabled>Välj en resurs</option>
          <option 
            v-for="resource in filteredResources" 
            :key="resource.id" 
            :value="resource"
          >
            {{ resource.name }}
          </option>
        </select>
      </div>
    </div>

    <!-- Booking Schedule -->
    <div v-else class="booking-section">
      <h3>Bokningsläge för {{ selectedResource.name }}</h3>
      <div class="booking-list">
        <div class="full-day">
          <template v-for="(block, index) in sortedDayBlocks" :key="index">
            <div 
              class="booking-card"
              :class="{ 
                'ongoing-booking': isOngoingBooking(block),
                'next-booking': isNextBooking(block)
              }"
              :style="{
                top: index === 0 ? '0px' : block.startMinutes + 'px',
                height: block.durationMinutes + 'px',
                borderColor: block.color, // Dynamisk ramfärg baserat på resursens färgkod
                backgroundColor: isNextBooking(block) ? '#e8f5e9' : '#ffffff' // Bakgrundsfärg för nästa bokning
              }"
            >
              <div class="time-bar" :style="{ backgroundColor: block.color }"></div>
              <div class="time">
                {{ formatBookingTime(block.dateFrom, block.dateTo) }}
              </div>
              <div class="booking-title">{{ block.title || 'Bokning' }}</div>
              <div v-if="isOngoingBooking(block)" class="ongoing-label">PÅGÅENDE</div>
              <div v-if="isNextBooking(block)" class="next-label">NÄSTA</div>
            </div>
          </template>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import { useBookingsStore } from '@/stores/bookingsStore';
import { useResourcesStore } from '@/stores/resourcesStore';

const bookingsStore = useBookingsStore();
const resourcesStore = useResourcesStore();

const resources = ref([]);
const selectedResource = ref(null);
const bookings = ref([]);
const searchQuery = ref('');

onMounted(async () => {
  try {
    resources.value = await resourcesStore.getResources();
    resources.value = resources.value.sort((a, b) => a.name.localeCompare(b.name));
    bookings.value = await bookingsStore.getBookings();
  } catch (error) {
    console.error('Failed to fetch data:', error);
  }
});

const filteredResources = computed(() => {
  return resources.value.filter(resource =>
    resource.name.toLowerCase().includes(searchQuery.value.toLowerCase())
  );
});

const filteredBookings = computed(() => {
  if (!selectedResource.value) return [];
  const today = new Date();
  today.setHours(0, 0, 0, 0);
  return bookings.value.filter(booking => {
    const bookingDate = new Date(booking.dateFrom);
    return booking.resourceId === selectedResource.value.id && bookingDate >= today;
  });
});

const dayBlocks = computed(() => {
  const now = new Date();
  const blocks = filteredBookings.value
    .filter(booking => new Date(booking.dateTo) > now) // Filtrera bort avslutade bokningar
    .map((booking) => {
      const startMinutes = new Date(booking.dateFrom).getHours() * 60 + new Date(booking.dateFrom).getMinutes();
      const endMinutes = new Date(booking.dateTo).getHours() * 60 + new Date(booking.dateTo).getMinutes();
      const resource = resources.value.find(r => r.id === booking.resourceId);
      return {
        startMinutes,
        durationMinutes: endMinutes - startMinutes,
        color: resource?.color || '#ccc',
        ...booking,
      };
    });

  console.log("Day blocks (filtered and mapped):", blocks); // Logga alla block
  return blocks;
});

// Sortera bokningar: pågående först, sedan nästa bokning, följt av resten i kronologisk ordning
const sortedDayBlocks = computed(() => {
  const now = new Date();

  // Sortera alla bokningar efter starttid
  const sortedBlocks = [...dayBlocks.value].sort((a, b) => {
    const aStart = new Date(a.dateFrom);
    const bStart = new Date(b.dateFrom);
    return aStart - bStart;
  });

  console.log("Sorted day blocks (before next booking logic):", sortedBlocks); // Logga sorterade block

  // Flytta nästa bokning till toppen
  const nextBookingIndex = sortedBlocks.findIndex(block => {
    const bookingStart = new Date(block.dateFrom);
    return bookingStart > now;
  });

  if (nextBookingIndex > 0) {
    const [nextBooking] = sortedBlocks.splice(nextBookingIndex, 1);
    sortedBlocks.unshift(nextBooking);
  }

  // Sortera resterande bokningar efter nästa bokning
  const ongoingAndNext = sortedBlocks.slice(0, 2); // Pågående och nästa bokning
  const remainingBlocks = sortedBlocks.slice(2).sort((a, b) => {
    const aStart = new Date(a.dateFrom);
    const bStart = new Date(b.dateFrom);
    return aStart - bStart;
  });

  const finalSortedBlocks = [...ongoingAndNext, ...remainingBlocks];

  console.log("Sorted day blocks (final):", finalSortedBlocks); // Logga block efter slutlig sortering
  return finalSortedBlocks;
});

// Kontrollera om en bokning är pågående
const isOngoingBooking = (block) => {
  const now = new Date();
  const bookingStart = new Date(block.dateFrom);
  const bookingEnd = new Date(block.dateTo);
  return now >= bookingStart && now < bookingEnd;
};

// Kontrollera om detta är nästa bokning (efter pågående)
const isNextBooking = (block) => {
  const now = new Date();
  const bookingStart = new Date(block.dateFrom);

  console.log("Checking if block is next booking:", block);

  // Kontrollera att bokningen börjar efter nuvarande tid
  if (bookingStart <= now) {
    console.log("Block is not next because it starts before or at the current time.");
    return false;
  }

  // Hitta den bokning som börjar närmast nuvarande tid
  const upcomingBookings = dayBlocks.value.filter(b => new Date(b.dateFrom) > now);
  console.log("Upcoming bookings:", upcomingBookings);

  const nextBooking = upcomingBookings.sort((a, b) => new Date(a.dateFrom) - new Date(b.dateFrom))[0];
  console.log("Next booking:", nextBooking);

  const isNext = nextBooking && block.id === nextBooking.id;
  console.log("Is block next booking:", isNext);

  return isNext;
};

// Formatera tiden korrekt från `dateFrom` och `dateTo`
const formatBookingTime = (dateFrom, dateTo) => {
  const start = new Date(dateFrom);
  const end = new Date(dateTo);

  const formatTime = (date) => {
    return date.toLocaleTimeString('sv-SE', {
      hour: '2-digit',
      minute: '2-digit',
    });
  };

  return `${formatTime(start)} - ${formatTime(end)}`;
};

const formatTime = (minutes) => {
  const hours = Math.floor(minutes / 60);
  const mins = minutes % 60;
  return `${hours.toString().padStart(2, '0')}:${mins.toString().padStart(2, '0')}`;
};

const formatDate = (isoString) => {
  const date = new Date(isoString);
  return date.toLocaleDateString('sv-SE', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
};

// Kontrollera om det finns en pågående bokning
const hasOngoingBooking = computed(() => {
  return sortedDayBlocks.value.some(isOngoingBooking);
});

// Logga dayBlocks för att se alla bokningar
watch(dayBlocks, (newVal) => {
  console.log("Updated dayBlocks:", newVal);
});

// Logga sortedDayBlocks för att se sorterade bokningar
watch(sortedDayBlocks, (newVal) => {
  console.log("Updated sortedDayBlocks:", newVal);
});
</script>

<style scoped>
.kiosk-container {
  position: relative;
  padding: 40px;
  background: #ffffff;
  font-family: 'Inter', sans-serif;
  text-align: center;
  color: #333;
  overflow-y: auto;
  height: 100vh;
}

.kiosk-container::before {
  content: '';
  position: fixed; /* Fäst ramen till webbläsarens kanter */
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  border: 10px solid green; /* Rund ram */
  border-radius: 15px; /* Rundade hörn */
  pointer-events: none;
  z-index: 2; /* Placera ovanpå den kantiga ramen */
  background-color: transparent;
  box-sizing: border-box;
}

.kiosk-container::after {
  content: '';
  position: fixed; /* Fäst ramen till webbläsarens kanter */
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  border: 10px solid green; /* Kantig ram, standard grön */
  border-radius: 0; /* Ingen rundning */
  pointer-events: none;
  z-index: 1; /* Placera under den runda ramen */
  background-color: transparent;
  box-sizing: border-box;
}

.kiosk-container.ongoing-booking::before {
  border-color: red; /* Röd rund ram vid pågående bokning */
}

.kiosk-container.ongoing-booking::after {
  border-color: red; /* Röd kantig ram vid pågående bokning */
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

.back-button {
  position: absolute;
  top: 40px;
  left: 40px;
  padding: 10px 20px;
  background-color: #f8f9fa;
  border: 1px solid #ccc;
  border-radius: 4px;
  cursor: pointer;
  font-size: 1rem;
}

.booking-section {
  margin-top: 30px;
  position: relative;
}

.booking-list {
  height: 1440px;
  position: relative;
  margin-bottom: 30px;
  padding: 10px;
  border-radius: 12px;
  background-color: #f8f9fa;
}



.full-day {
  position: relative;
  height: 100%;
}

.booking-card {
  position: absolute;
  width: calc(100% - 20px);
  left: 10px;
  background-color: #ffffff;
  border-radius: 8px; /* Rundade hörn */
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  transition: all 0.3s ease;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  border: 2px solid; /* Dynamisk ramfärg */
  padding: 5px;
}

.booking-card.ongoing-booking {
  border-color: #007bff; /* Blå ram för pågående bokning */
  background-color: #e7f3ff;
  z-index: 10;
}

.booking-card.next-booking {
  z-index: 5;
}

.booking-card .time-bar {
  display: none; /* Ta bort strecket ovanför tiden */
}

.time {
  font-size: 0.9rem;
  font-weight: bold;
  color: #333;
  margin-bottom: 2px;
}

.booking-title {
  font-size: 0.8rem;
  color: #555;
  text-align: center;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  width: 100%;
}

.ongoing-label {
  position: absolute;
  top: -10px;
  right: -10px;
  background-color: #007bff;
  color: white;
  padding: 2px 8px;
  border-radius: 10px;
  font-size: 0.7rem;
  font-weight: bold;
}

.next-label {
  position: absolute;
  top: -10px;
  right: -10px;
  background-color: #28a745;
  color: white;
  padding: 2px 8px;
  border-radius: 10px;
  font-size: 0.7rem;
  font-weight: bold;
}

.search-container {
  margin-bottom: 20px;
  max-width: 500px;
  margin-left: auto;
  margin-right: auto;
}

.search-input {
  width: 100%;
  padding: 12px;
  font-size: 1rem;
  border: 1px solid #ccc;
  border-radius: 4px;
}

.dropdown-container {
  margin-bottom: 20px;
  max-width: 500px;
  margin-left: auto;
  margin-right: auto;
}

.resource-dropdown {
  width: 100%;
  padding: 12px;
  font-size: 1rem;
  border: 1px solid #ccc;
  border-radius: 4px;
  appearance: none;
  background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
  background-repeat: no-repeat;
  background-position: right 10px center;
  background-size: 1em;
}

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

  .back-button {
    top: 20px;
    left: 20px;
  }

  .booking-list {
    height: 720px; /* Mindre höjd för mobila enheter */
  }


}
</style>