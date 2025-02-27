<template>
    <div v-if="isKioskUser" class="kiosk-container">
      <!-- Resource Selection -->
      <div v-if="!selectedResource" class="resource-selection">
        <h2>Kiosk vy</h2>
        <h3>Välj resurs</h3>
        <div class="resource-selector">
          <button
            v-for="resource in resources"
            :key="resource"
            class="resource-button"
            @click="selectResource(resource)"
          >
            {{ resource }}
          </button>
        </div>
      </div>
  
      <!-- Booking Schedule -->
      <div v-else class="booking-section">
        <h3>Bokningsläge för {{ selectedResource }}</h3>
        <div class="booking-list">
          <div v-for="(slot, index) in fullDaySchedule" :key="index" :class="['booking-card', slot.status]">
            <div class="time">{{ slot.time }}</div>
            <div v-if="slot.status === 'ongoing'" class="status">Pågående</div>
            <div v-if="slot.status === 'booked'" class="status">Bokad</div>
          </div>
        </div>
  
        <!-- Legend -->
        <div class="legend">
          <div class="legend-item"><span class="legend-box booked"></span> <span class="booked-text">Bokad</span></div>
          <div class="legend-item"><span class="legend-box ongoing"></span> <span class="ongoing-text">Pågående</span></div>
          <div class="legend-item"><span class="legend-box free"></span> <span class="free-text">Ledig</span></div>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  import { ref, computed } from 'vue';
  
  const userRole = ref('kiosk');
  const isKioskUser = computed(() => userRole.value === 'kiosk');
  const resources = ref(['Bastu', 'Laddare', 'Tvättstuga']);
  const selectedResource = ref(null);
  
  const bookings = ref([
    { date: '23/3', time: '15:00 - 16:00', status: 'booked', resource: 'Bastu' },
    { date: '23/3', time: '23:00 - 00:00', status: 'booked', resource: 'Bastu' },
  ]);
  
  const generateTimeSlots = () => {
    const slots = [];
    for (let hour = 0; hour < 24; hour++) {
      const startTime = `${hour.toString().padStart(2, '0')}:00`;
      const endTime = `${(hour + 1).toString().padStart(2, '0')}:00`;
      slots.push({ time: `${startTime} - ${endTime}`, status: 'free' });
    }
    return slots;
  };
  
  const fullDaySchedule = computed(() => {
    const now = new Date();
    const currentHour = now.getHours();

    // Generera tidsluckor för hela dagen
    const slots = generateTimeSlots().filter(slot => {
        const slotHour = parseInt(slot.time.split(":")[0], 10);
        return slotHour >= currentHour; // Visa bara kommande tider
    });

    const filteredBookings = bookings.value.filter(booking => booking.resource === selectedResource.value);

    filteredBookings.forEach(booking => {
        const bookingStartTime = booking.time.split(' - ')[0];
        const index = slots.findIndex(slot => slot.time.startsWith(bookingStartTime));
        if (index !== -1) slots[index].status = booking.status;
    });

    // Markera den pågående bokningen
    if (slots.length > 0) {
        slots[0].status = "ongoing";
    }

    return slots;
});

  
  const selectResource = (resource) => {
    selectedResource.value = resource;
  };
  </script>
  
  <style scoped>
  .kiosk-container {
    max-width: 800px;
    margin: auto;
    padding: 30px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    font-family: 'Roboto', sans-serif;
    text-align: center;
  }
  
  .resource-button {
    width: 90%;
    padding: 20px;
    font-size: 22px;
    margin-bottom: 15px;
    border-radius: 8px;
    cursor: pointer;
  }
  
  .booking-list {
    max-height: 600px;
    overflow-y: auto;
    margin-bottom: 20px;
  }
  
  .booking-card {
    padding: 20px;
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 10px;
    border-radius: 8px;
  }
  
  .ongoing {
    background-color: #2196f3;
    color: white;
  }
  
  .booked {
    background-color: #f44336;
    color: white;
  }
  
  .free {
    background-color: #4caf50;
    color: white;
  }

  .booked-text {
    color: #f44336;
    font-weight: bold;
  }

  .ongoing-text {
    color: #2196f3;
    font-weight: bold;
  }

  .free-text {
    color: #4caf50;
    font-weight: bold;
  }
  </style>
