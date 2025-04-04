<template>
  <div class="resource-form">
    <h2>{{ selectedResourceId ? "Redigera Resurs" : "Ny Resurs" }}</h2>
    
    <label>Namn</label>
    <input v-model="localResource.name" type="text" placeholder="Ange namn" />
    
    <label>Pris</label>
    <input v-model="localResource.price" type="number" placeholder="Ange pris" />
    
    <label>Beskrivning</label>
    <input v-model="localResource.description" type="text" placeholder="Ange beskrivning" />
    
    <label>Minsta bokningstid (HH:MM:SS)</label>
    <input 
      v-model="localResource.bookingTimeMin" 
      type="text" 
      placeholder="HH:MM:SS" 
      @blur="validateBookingTimeMin" 
      @keydown="preventInvalidInput" 
    />
    <span v-if="bookingTimeMinError" class="error">{{ bookingTimeMinError }}</span>
    
    <label>Max bokningstid (HH:MM:SS)</label>
    <input 
      v-model="localResource.bookingTimeMax" 
      type="text" 
      placeholder="HH:MM:SS" 
      @blur="validateBookingTimeMax" 
      @keydown="preventInvalidInput" 
    />
    <span v-if="bookingTimeMaxError" class="error">{{ bookingTimeMaxError }}</span>
    
    <label>Bokningsintervall (HH:MM:SS)</label>
    <input 
      v-model="localResource.bookingInterval" 
      type="text" 
      placeholder="HH:MM:SS" 
      @blur="validateBookingInterval" 
      @keydown="preventInvalidInput" 
    />
    <span v-if="bookingIntervalError" class="error">{{ bookingIntervalError }}</span>
    
    <label>Max antal bokningar</label>
    <input 
      v-model="localResource.maxBookings" 
      type="number" 
      placeholder="Ange max antal bokningar" 
      min="1" 
      @input="validateMaxBookings"
    />
    <span v-if="maxBookingsError" class="error">{{ maxBookingsError }}</span>
    
    <label>Färgkod</label>
    <input 
      type="color" 
      v-model="localResource.color" 
    />
    <div class="color-box" :style="{ backgroundColor: localResource.color || '#ffffff' }"></div>
    
    <button @click="saveResource">
      {{ selectedResourceId ? "Spara ändringar" : "Lägg till resurs" }}
    </button>
    <button v-if="selectedResourceId" @click="$emit('show-confirmation-dialog', true)">
      Ta bort
    </button>
  </div>
</template>

<script setup>
import { ref, defineProps, defineEmits, watch } from 'vue';

const props = defineProps({
  newResource: Object,
  selectedResourceId: Number,
});

const emit = defineEmits(['save-resource', 'show-confirmation-dialog']);

const localResource = ref({}); // Lokal kopia av newResource
const bookingTimeMinError = ref("");
const bookingTimeMaxError = ref("");
const bookingIntervalError = ref("");
const maxBookingsError = ref("");

// Kopiera props.newResource till localResource vid redigering
watch(
  () => props.newResource,
  (newVal) => {
    if (newVal) {
      localResource.value = {
        ...newVal,
        bookingTimeMin: newVal.BookingTimeMin || "00:30:00",
        bookingTimeMax: newVal.BookingTimeMax || "03:00:00",
        bookingInterval: newVal.bookingInterval || "00:15:00",
        maxBookings: newVal.maxBookings || 1,
      };
    }
  },
  { immediate: true, deep: true }
);

const saveResource = () => {
  if (!localResource.value.name || localResource.value.name.trim() === '') {
    alert('Namn är obligatoriskt.');
    return;
  }
  if (!isValidBookingTime(localResource.value.bookingTimeMin)) {
    bookingTimeMinError.value = "Ange en giltig tid i formatet HH:MM:SS.";
    return;
  }
  if (!isValidBookingTime(localResource.value.bookingTimeMax)) {
    bookingTimeMaxError.value = "Ange en giltig tid i formatet HH:MM:SS.";
    return;
  }
  if (!isValidBookingTime(localResource.value.bookingInterval)) {
    bookingIntervalError.value = "Ange en giltig tid i formatet HH:MM:SS.";
    return;
  }
  if (!localResource.value.maxBookings || localResource.value.maxBookings < 1) {
    maxBookingsError.value = "Max antal bokningar måste vara minst 1.";
    return;
  }
  
  // Justera max bokningstid så att den är delbar med bokningsintervallet
  const maxSec = timeToSeconds(localResource.value.bookingTimeMax);
  const intervalSec = timeToSeconds(localResource.value.bookingInterval);
  if (maxSec % intervalSec !== 0) {
    localResource.value.bookingTimeMax = secondsToTime(Math.floor(maxSec / intervalSec) * intervalSec);
  }

  bookingTimeMinError.value = "";
  bookingTimeMaxError.value = "";
  bookingIntervalError.value = "";
  maxBookingsError.value = "";
  emit('save-resource', localResource.value); // Skicka tillbaka de uppdaterade värdena
};

const validateBookingTimeMin = () => {
  if (!isValidBookingTime(localResource.value.bookingTimeMin)) {
    bookingTimeMinError.value = "Ange en giltig tid i formatet HH:MM:SS.";
  } else {
    bookingTimeMinError.value = "";
  }
};

const validateBookingTimeMax = () => {
  if (!isValidBookingTime(localResource.value.bookingTimeMax)) {
    bookingTimeMaxError.value = "Ange en giltig tid i formatet HH:MM:SS.";
  } else {
    bookingTimeMaxError.value = "";
  }
};

const validateBookingInterval = () => {
  if (!localResource.value.bookingInterval) {
    localResource.value.bookingInterval = "00:15:00";
    bookingIntervalError.value = "";
  } else if (!isValidBookingTime(localResource.value.bookingInterval)) {
    bookingIntervalError.value = "Ange en giltig tid i formatet HH:MM:SS.";
  } else {
    bookingIntervalError.value = "";
  }
};

const validateMaxBookings = () => {
  if (!localResource.value.maxBookings || localResource.value.maxBookings < 1) {
    maxBookingsError.value = "Max antal bokningar måste vara minst 1.";
  } else {
    maxBookingsError.value = "";
  }
};

const preventInvalidInput = (event) => {
  const allowedKeys = ['Backspace', 'ArrowLeft', 'ArrowRight', 'Tab'];
  if (!allowedKeys.includes(event.key) && !/^[0-9:]$/.test(event.key)) {
    event.preventDefault();
  }
};

const isValidBookingTime = (time) => {
  // Ändrat regex för att acceptera timmar med två eller fler siffror
  const regex = /^(\d{2,}):([0-5]\d):([0-5]\d)$/;
  return regex.test(time);
};

const timeToSeconds = (time) => {
  const [hours, minutes, seconds] = time.split(":").map(Number);
  return hours * 3600 + minutes * 60 + seconds;
};

const secondsToTime = (seconds) => {
  const hrs = Math.floor(seconds / 3600);
  const mins = Math.floor((seconds % 3600) / 60);
  const secs = seconds % 60;
  const pad = (n) => n.toString().padStart(2, '0');
  return `${pad(hrs)}:${pad(mins)}:${pad(secs)}`;
};
</script>

<style scoped>
.resource-form {
  padding: 20px;
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

button {
  display: block;
  margin: 10px 0;
  padding: 10px;
  background-color: #3b82f6;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

button:hover {
  background-color: #2563eb;
}

input, select {
  width: 100%;
  padding: 10px;
  margin: 5px 0;
  border: 1px solid #ccc;
  border-radius: 4px;
}

.color-box {
  width: 100px;
  height: 30px;
  border: 1px solid #ccc;
  margin-top: 5px;
}

.error {
  color: red;
  font-size: 0.9em;
}
</style>
