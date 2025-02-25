<template>
    <div class="kiosk-container">
      <h2>Välj resurs</h2>
      <button class="resource-button">Bastu</button>
  
      <div class="booking-section">
        <h3>Bokningsläge för Bastu</h3>
        <div class="booking-list">
          <div
            v-for="(booking, index) in bookings"
            :key="index"
            :class="['booking-card', booking.status]"
          >
            <div class="date">{{ booking.date }}</div>
            <div class="time">{{ booking.time }}</div>
            <div v-if="booking.status === 'ongoing'" class="status">Pågående</div>
          </div>
        </div>
  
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
  import { ref } from 'vue';
  
  const bookings = ref([
    { date: '23/3', time: '13:00 - 14:00', status: 'ongoing' },
    { date: '23/3', time: '15:00 - 16:00', status: 'booked' },
    { date: '24/3', time: '23:00 - 01:00', status: 'booked' },
    { date: '25/3', time: '13:00 - 14:00', status: 'free' }
  ]);
  </script>
  
  <style scoped>
  .kiosk-container {
    max-width: 350px;
    margin: auto;
    padding: 15px;
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    font-family: Arial, sans-serif;
    text-align: center;
  }
  
  h2 {
    font-size: 18px;
    margin-bottom: 10px;
  }
  
  .resource-button {
    width: 100%;
    padding: 10px;
    background: orange;
    color: white;
    font-size: 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
  }
  
  .booking-section {
    margin-top: 20px;
    padding: 15px;
    border: 2px solid #ccc;
    border-radius: 8px;
    background: #f9f9f9;
  }
  
  h3 {
    font-size: 16px;
    margin-bottom: 10px;
  }
  
  .booking-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  
  .booking-card {
    padding: 10px;
    border-radius: 6px;
    text-align: center;
    font-size: 14px;
    font-weight: bold;
  }
  
  .ongoing {
    background-color: blue;
    color: white;
  }
  
  .booked {
    background-color: red;
    color: white;
  }
  
  .free {
    background-color: green;
    color: white;
  }
  
  .legend {
    display: flex;
    justify-content: space-around;
    margin-top: 15px;
  }
  
  .legend-item {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 14px;
  }
  
  .legend-box {
    width: 15px;
    height: 15px;
    display: inline-block;
    border-radius: 3px;
  }
  
  .booked {
    background-color: red;
  }
  
  .ongoing {
    background-color: blue;
  }
  
  .free {
    background-color: green;
  }
  </style>
  