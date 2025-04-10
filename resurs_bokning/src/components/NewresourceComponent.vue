<template>
  <div class="resource-form">
    <h2>{{ selectedResourceId ? "Redigera Resurs" : "Ny Resurs" }}</h2>
    
    <label>Namn</label>
    <input v-model="localResource.name" type="text" placeholder="Ange namn" />
    
    <label>Pris</label>
    <input v-model="localResource.price" type="number" placeholder="Ange pris" />
    
    <label>Beskrivning</label>
    <input v-model="localResource.description" type="text" placeholder="Ange beskrivning" />
    
    <label>Minsta bokningstid</label>
    <input 
      v-model="localResource.bookingTimeMin" 
      type="time" 
      @change="formatTime('bookingTimeMin')" 
    />
    <span v-if="bookingTimeMinError" class="error">{{ bookingTimeMinError }}</span>
    
    <label>Max bokningstid</label>
    <input 
      v-model="localResource.bookingTimeMax" 
      type="time" 
      @change="formatTime('bookingTimeMax')" 
    />
    <span v-if="bookingTimeMaxError" class="error">{{ bookingTimeMaxError }}</span>
    
    <label>Bokningsintervall</label>
    <input 
      v-model="localResource.bookingInterval" 
      type="time" 
      @change="formatTime('bookingInterval')" 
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
      class="color-box"
    />
    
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
        bookingTimeMin: newVal.BookingTimeMin || "00:30",
        bookingTimeMax: newVal.BookingTimeMax || "03:00",
        bookingInterval: newVal.bookingInterval || "00:15",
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
    bookingTimeMinError.value = "Ange en giltig tid i formatet HH:MM.";
    return;
  }
  if (!isValidBookingTime(localResource.value.bookingTimeMax)) {
    bookingTimeMaxError.value = "Ange en giltig tid i formatet HH:MM.";
    return;
  }
  if (!isValidBookingTime(localResource.value.bookingInterval)) {
    bookingIntervalError.value = "Ange en giltig tid i formatet HH:MM.";
    return;
  }
  if (!localResource.value.maxBookings || localResource.value.maxBookings < 1) {
    maxBookingsError.value = "Max antal bokningar måste vara minst 1.";
    return;
  }
  
  // Lägg till sekunder (":00") om de saknas
  localResource.value.bookingTimeMin = ensureSeconds(localResource.value.bookingTimeMin);
  localResource.value.bookingTimeMax = ensureSeconds(localResource.value.bookingTimeMax);
  localResource.value.bookingInterval = ensureSeconds(localResource.value.bookingInterval);

  bookingTimeMinError.value = "";
  bookingTimeMaxError.value = "";
  bookingIntervalError.value = "";
  maxBookingsError.value = "";
  emit('save-resource', localResource.value); // Skicka tillbaka de uppdaterade värdena
};

const formatTime = (field) => {
  const time = localResource.value[field];
  localResource.value[field] = ensureSeconds(time); // Lägg till ":00" om det saknas
};

const validateMaxBookings = () => {
  if (!localResource.value.maxBookings || localResource.value.maxBookings < 1) {
    maxBookingsError.value = "Max antal bokningar måste vara minst 1.";
  } else {
    maxBookingsError.value = "";
  }
};

const isValidBookingTime = (time) => {
  const regex = /^(\d{1,2}):([0-5]\d)(:[0-5]\d)?$/; // Tillåt HH:MM eller HH:MM:SS
  return regex.test(time);
};

const ensureSeconds = (time) => {
  if (!time.includes(':')) return time + ':00';
  const parts = time.split(':');
  if (parts.length === 2) return time + ':00'; // Lägg till sekunder om de saknas
  return time; // Returnera oförändrat om sekunder redan finns
};
</script>

<style scoped>
.resource-form {
  padding: 20px;
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  width: 90%; /* Minska bredden */
  max-width: 800px; /* Minska maxbredden */
  margin: 0 auto; /* Centrera formuläret */
  display: flex; /* Lägg till flexbox */
  flex-direction: column; /* Vertikal layout */
  align-items: center; /* Centrera horisontellt */
  justify-content: center; /* Centrera vertikalt */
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
  width: 100%; /* Se till att knapparna tar upp all tillgänglig bredd */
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
  border: none;
  cursor: pointer;
  padding: 0;
  margin-top: 5px;
}

.error {
  color: red;
  font-size: 0.9em;
}
</style>
