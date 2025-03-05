<script setup>
import { computed, ref, watch } from "vue";
import { useDraggable, useResizable } from '@vueuse/core';

// Dummy-data för resurser (mockade API-resurser)
const resources = ref([
  { id: 101, name: "Bastu", location: "Byggnad 1" },
  { id: 102, name: "Gym", location: "Byggnad 2" },
  { id: 103, name: "Spa", location: "Byggnad 3" }
]);

// Dummy-data för bokningar (mockade API-bokningar)
const bookings = ref([
  {
    id: 1,
    resourceId: 101,
    startTime: "2023-10-01T10:00:00Z",
    endTime: "2023-10-01T12:00:00Z"
  }
]);

const props = defineProps({
  selectedDate: {
    type: String,
    required: true
  }
});

// Reactive references
const nextDayDate = ref(new Date(new Date(props.selectedDate).setDate(new Date(props.selectedDate).getDate() + 1)));
const selectedSlots = ref([]);
const selectedResource = ref("Bastu");  // Välj resurs, t.ex. Bastu

const timeSlots = Array.from({ length: 24 }, (_, i) => `${i.toString().padStart(2, '0')}:00`);

const currentDayLabel = computed(() => {
  return new Date(props.selectedDate).toLocaleDateString('sv-SE', { weekday: 'short', month: 'short', day: 'numeric' });
});

const nextDayLabel = computed(() => {
  const nextDay = new Date(props.selectedDate);
  nextDay.setDate(nextDay.getDate() + 1);
  return nextDay.toLocaleDateString('sv-SE', { weekday: 'short', month: 'short', day: 'numeric' });
});

// Simulerad funktion för att kontrollera om en tid är bokad (mocked)
const isBooked = (time, date) => {
  const selectedDate = new Date(date);
  const formattedTime = `${selectedDate.toISOString().split('T')[0]}T${time}:00Z`;
  
  return bookings.value.some((booking) => 
    booking.startTime === formattedTime || booking.endTime === formattedTime
  );
};

const isSelected = (time, date) => {
  return selectedSlots.value.some((slot) => slot.time === time && slot.date === date);
};

const toggleSelection = (time, date, event) => {
  event.preventDefault();
  const index = selectedSlots.value.findIndex((slot) => slot.time === time && slot.date === date);
  if (index !== -1) {
    selectedSlots.value.splice(index, 1);
  } else {
    selectedSlots.value.push({ time, date });
  }
};

// Funktion för att skapa en bokning (mockad API POST-förfrågan)
const handleBooking = () => {
  if (selectedSlots.value.length === 0) {
    alert("Vänligen välj en tid innan bokning.");
    return;
  }

  // Hitta resursens ID baserat på den valda resursen
  const resource = resources.value.find(r => r.name === selectedResource.value);
  if (!resource) {
    alert("Resursen finns inte.");
    return;
  }

  // Lägg till bokningar till vår mockade bokningslista
  selectedSlots.value.forEach(slot => {
    const startTime = new Date(`${slot.date}T${slot.time}:00Z`);
    let endTime = new Date(startTime.getTime() + 60 * 60 * 1000); // Lägg till en timme som standard

    // Kontrollera om slutet av bokningen går över till nästa dag
    if (endTime.getDate() !== startTime.getDate()) {
      endTime = new Date(endTime.setDate(endTime.getDate()));
    }

    bookings.value.push({
      id: bookings.value.length + 1,
      resourceId: resource.id,
      startTime: startTime.toISOString(),
      endTime: endTime.toISOString()
    });

    console.log("Bokningen skapad:", {
      resourceId: resource.id,
      startTime: startTime.toISOString(),
      endTime: endTime.toISOString()
    });

    alert(`Bokningen för ${slot.time} är gjord.`);
  });
};

watch(() => props.selectedDate, (newDate) => {
  nextDayDate.value = new Date(new Date(newDate).setDate(new Date(newDate).getDate() + 1));
});
</script>

<template>
  <div class="booking-grid">
    <div class="time-slot-container">
      <div class="day-label">{{ currentDayLabel }}</div>

      <template v-for="time in timeSlots" :key="`current-${time}`">
        <div class="time-slot" 
             :class="{ booked: isBooked(time, selectedDate), selected: isSelected(time, selectedDate) }"
             @click="toggleSelection(time, selectedDate, $event)">
          <span class="time-label">{{ time }}</span>
        </div>
      </template>
    </div>

    <div class="time-slot-container">
      <div class="day-label">{{ nextDayLabel }}</div>

      <template v-for="time in timeSlots" :key="`next-${time}`">
        <div class="time-slot" 
             :class="{ booked: isBooked(time, nextDayDate), selected: isSelected(time, nextDayDate) }"
             @click="toggleSelection(time, nextDayDate, $event)">
          <span class="time-label">{{ time }}</span>
        </div>
      </template>
    </div>

    <!-- Välj resurs (exempel: Bastu, Gym, Spa) -->
    <div class="resource-selector">
      <select v-model="selectedResource" class="resource-dropdown">
        <option v-for="resource in resources" :key="resource.id" :value="resource.name">
          {{ resource.name }}
        </option>
      </select>
    </div>

    <!-- Bokningsknappen -->
    <button @click="handleBooking" class="booking-button">Boka</button>
  </div>
</template>

<style scoped>
.booking-grid {
  display: flex;
  flex-direction: column;
  gap: 20px;
  padding: 10px;
  overflow-y: auto;
  height: 80vh;
}

.time-slot-container {
  display: flex;
  flex-direction: column;
}

.day-label {
  font-weight: bold;
  padding: 5px;
  text-align: center;
  margin-bottom: 10px;
}

.time-slot {
  display: flex;
  align-items: center;
  background: #e9ecef;
  border-radius: 4px;
  cursor: pointer;
  transition: background 0.3s ease;
  margin-bottom: 5px;
  height: 40px;
  padding-left: 10px;
}

.time-slot:hover {
  background: #adb;
}

.time-slot.booked {
  background: #6c757d;
  color: white;
}

.time-slot.selected {
  background: #007bff;
}

.time-label {
  font-size: 14px;
  color: #333;
  margin-right: 10px;
}

.resource-selector {
  margin-bottom: 20px;
}

.resource-dropdown {
  background: #fff;
  border: 2px solid #ff7b00;
  padding: 5px 10px;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
  font-size: 14px;
}

.booking-button {
  background: #28a745;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 6px;
  font-size: 16px;
  cursor: pointer;
  margin-top: 20px;
}

.booking-button:hover {
  background: #218838;
}
</style>
