<template>
    <div class="kiosk-container">
      <!-- Resource Selector -->
      <h2>Välj resurs</h2>
      <div class="resource-selector">
        <button
          v-for="resource in resources"
          :key="resource"
          class="resource-button"
          @click="selectedResource = resource"
        >
          {{ resource }}
        </button>
      </div>
  
      <!-- Booking Section -->
      <div v-if="selectedResource" class="booking-section">
        <h3>Bokningsläge för {{ selectedResource }}</h3>
  
        <!-- Time Slot Scrollable -->
        <div class="booking-list">
          <div
            v-for="(booking, index) in filteredBookings"
            :key="index"
            :class="['booking-card', booking.status]"
          >
            <div class="date">{{ booking.date }}</div>
            <div class="time">{{ booking.time }}</div>
            <div v-if="booking.status === 'ongoing'" class="status">Pågående</div>
          </div>
        </div>
  
        <!-- Legend for booking status -->
        <div class="legend">
          <div class="legend-item">
            <span class="legend-box booked"></span> Bokad
          </div>
          <div class="legend-item">
            <span class="legend-box ongoing"></span> Pågående
          </div>
          <div class="legend-item">
            <span class="legend-box free"></span> Ledig
          </div>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  import { ref, computed } from 'vue';
  
  const resources = ref(['Bastu 1', 'Bastu 2', 'Laddare', 'Tvättstuga']);
  const selectedResource = ref(null);
  
  const bookings = ref([
    { date: '23/3', time: '13:00 - 14:00', status: 'ongoing', resource: 'Bastu 1' },
    { date: '23/3', time: '15:00 - 16:00', status: 'booked', resource: 'Bastu 1' },
    { date: '24/3', time: '23:00 - 01:00', status: 'booked', resource: 'Bastu 1' },
    { date: '25/3', time: '13:00 - 14:00', status: 'free', resource: 'Bastu 1' },
    { date: '23/3', time: '10:00 - 12:00', status: 'free', resource: 'Tvättstuga' },
    { date: '23/3', time: '12:00 - 14:00', status: 'ongoing', resource: 'Tvättstuga' },
  ]);
  
  // Filter bookings by selected resource
  const filteredBookings = computed(() => {
    return bookings.value.filter(booking => booking.resource === selectedResource.value);
  });
  </script>
  
  <style scoped>
  .kiosk-container {
    max-width: 380px;
    margin: auto;
    padding: 20px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    font-family: 'Roboto', sans-serif;
    text-align: center;
    overflow: hidden;
  }
  
  h2 {
    font-size: 22px;
    margin-bottom: 15px;
    font-weight: 500;
  }
  
  .resource-selector {
    margin-bottom: 20px;
  }
  
  .resource-button {
    display: inline-block;
    width: 100%;
    padding: 12px;
    background: linear-gradient(145deg, #ffa726, #ff7043);
    color: white;
    font-size: 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    margin-bottom: 12px;
    font-weight: bold;
    transition: transform 0.3s ease;
  }
  
  .resource-button:hover {
    transform: scale(1.05);
  }
  
  .booking-section {
    padding: 20px;
    border: 2px solid #ccc;
    border-radius: 8px;
    background: #fafafa;
  }
  
  h3 {
    font-size: 18px;
    margin-bottom: 15px;
    font-weight: 500;
  }
  
  .booking-list {
    max-height: 350px;
    overflow-y: scroll;
    margin-bottom: 20px;
  }
  
  .booking-card {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 10px;
    font-size: 14px;
    font-weight: 600;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  
  .booking-card .date,
  .booking-card .time {
    flex: 1;
  }
  
  .booking-card .status {
    padding: 4px 8px;
    font-size: 12px;
    border-radius: 4px;
    color: white;
  }
  
  .ongoing {
    background-color: #2196f3;
  }
  
  .booked {
    background-color: #f44336;
  }
  
  .free {
    background-color: #4caf50;
  }
  
  .legend {
    display: flex;
    justify-content: space-evenly;
    font-size: 14px;
    font-weight: 500;
  }
  
  .legend-item {
    display: flex;
    align-items: center;
    gap: 6px;
  }
  
  .legend-box {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    display: inline-block;
  }
  
  .booked {
    background-color: #f44336;
  }
  
  .ongoing {
    background-color: #2196f3;
  }
  
  .free {
    background-color: #4caf50;
  }
  </style>
  