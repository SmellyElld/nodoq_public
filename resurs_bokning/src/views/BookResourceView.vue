<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import CalendarComponent from '@/components/CalendarComponent.vue';
import BookingsComponent from '@/components/BookingsComponent.vue';

const router = useRouter();

// Valda resurser och datum
const selectedDate = ref(new Date().toISOString().split('T')[0]);
const selectedResource = ref("Bastu");

// Resurser att välja mellan
const resources = ref(["Bastu", "Gym", "Kök", "Lounge"]);

// Dummydata för resurs och bokning
const resourceData = {
  Bastu: 101,
  Gym: 102,
  Kök: 103,
  Lounge: 104
};

// Uppdatera datum från kalendern
const handleDateSelected = (date) => {
  selectedDate.value = date;
};

// Hantera bokning och routa till PickResource-sidan endast om det är nödvändigt
const goToPickResource = () => {
  if (router.currentRoute.value.name !== 'BookResource') {
    router.push({ name: 'PickResource', query: { date: selectedDate.value, resource: selectedResource.value } });
  } else {
    // Hantera bokning utan att routa
    createBooking();
  }
};

// Skapa en bokning med dummydata
const createBooking = () => {
  // Här skapar vi bokningen baserat på den valda resursen och datumet
  const resourceId = resourceData[selectedResource.value];
  const startTime = `${selectedDate.value}T10:00:00Z`; // Dummy starttid
  const endTime = `${selectedDate.value}T12:00:00Z`; // Dummy sluttid
  
  // Skapa bokningen (dummydata)
  const booking = {
    resourceId,
    startTime,
    endTime
  };

  // Visa bokningsinformation i konsolen (eller skicka till server om du har API)
  console.log("Bokning skapad:", booking);
};

// Computed property för att kontrollera om knappen ska vara aktiv eller inte
const isBookingDisabled = computed(() => {
  return !selectedDate.value || !selectedResource.value;
});
</script>

<template>
  <div class="admin-booking-container">
    <div class="header">
      <h2>Boka resurs</h2>
    </div>

    <div class="content">
      <!-- Vänster panel: Kalender och resursval -->
      <div class="left-panel">
        <CalendarComponent @dateSelected="handleDateSelected" :onBookClick="goToPickResource" />

        <!-- Välj resurs -->
        <div class="resource-selector">
          <label for="resource">Välj resurs:</label>
          <select v-model="selectedResource" id="resource">
            <option v-for="resource in resources" :key="resource" :value="resource">{{ resource }}</option>
          </select>
        </div>
      </div>

      <!-- Höger panel: BookingsComponent hanterar all bokningslogik -->
      <div class="right-panel">
        <BookingsComponent :selectedDate="selectedDate" :selectedResource="selectedResource" />
      </div>
    </div>

    <!-- Bokningsknappen -->
    <div class="footer">
      <button 
        :disabled="isBookingDisabled" 
        @click="goToPickResource" 
        class="booking-button">
        Boka
      </button>
    </div>
  </div>
</template>

<style scoped>
.admin-booking-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
  font-family: Arial, sans-serif;
}

.header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 20px;
}

.menu-button {
  padding: 5px 10px;
  background: #eee;
  border: 1px solid #ccc;
  border-radius: 4px;
  cursor: pointer;
}

.content {
  display: flex;
  gap: 40px;
}

.left-panel {
  flex: 2;
}

.right-panel {
  flex: 1;
  padding: 20px;
  border-left: 1px solid #ccc;
}

.resource-selector {
  margin-top: 20px;
}

.footer {
  margin-top: 20px;
  display: flex;
  justify-content: center;
}

.booking-button {
  padding: 10px 20px;
  background-color: #28a745;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 16px;
  transition: background-color 0.3s ease;
}

.booking-button:disabled {
  background-color: #ddd;
  cursor: not-allowed;
}

.booking-button:hover {
  background-color: #218838;
}
</style>
