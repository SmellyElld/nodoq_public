<script setup>
import { ref, defineProps, defineEmits, watch } from 'vue';

const props = defineProps({
  newResource: Object,
  selectedResourceId: Number,
});

const emit = defineEmits(['save-resource', 'show-confirmation-dialog']);

// Lokal kopia av resursdata som kan ändras utan att påverka ursprungspropen direkt
const localResource = ref({});

// Uppdatera lokala resursobjektet när propsen ändras
watch(
  () => props.newResource,
  (newVal) => {
    if (newVal) {
      // Extrahera och formatera tidsvärdena korrekt
      localResource.value = {
        ...newVal,
        bookingTimeMin: newVal.bookingTimeMin?.slice(0, 5) || "", // Visa endast HH:MM
        bookingTimeMax: newVal.bookingTimeMax?.slice(0, 5) || "", // Visa endast HH:MM
        bookingInterval: newVal.bookingInterval?.slice(0, 5) || "", // Visa endast HH:MM
      };
    }
  },
  { immediate: true, deep: true }
);

// Sparar resursen genom att skicka data till föräldrakomponenten
const saveResource = () => {
  // Formatera tidsvärdena med sekunder innan de skickas
  emit('save-resource', {
    ...localResource.value,
    bookingTimeMin: localResource.value.bookingTimeMin + ':00', // Lägg till sekunder
    bookingTimeMax: localResource.value.bookingTimeMax + ':00', // Lägg till sekunder
    bookingInterval: localResource.value.bookingInterval + ':00', // Lägg till sekunder
  });
};

// Formaterar tidsinmatning för att stödja upp till 99 timmar
const formatTimeInput = (event, field) => {
  // Tillåt endast siffror och kolon
  let value = event.target.value.replace(/[^\d:]/g, '');
  
  if (value.includes(':')) {
    let [hours, minutes] = value.split(':');
    
    // Begränsa timmar till 99 och minuter till 59
    hours = Math.min(parseInt(hours) || 0, 99).toString().padStart(2, '0');
    minutes = Math.min(parseInt(minutes) || 0, 59).toString().padStart(2, '0');
    
    localResource.value[field] = `${hours}:${minutes}`;
  } else if (value.length >= 2) {
    // Om användaren inte har angett : än, formatera automatiskt
    const hours = Math.min(parseInt(value.substring(0, 2)) || 0, 99).toString().padStart(2, '0');
    const minutes = Math.min(parseInt(value.substring(2)) || 0, 59).toString().padStart(2, '0');
    localResource.value[field] = `${hours}:${minutes}`;
  }
};
</script>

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
      type="text" 
      placeholder="HH:MM"
      @input="formatTimeInput($event, 'bookingTimeMin')"
    />
    
    <label>Max bokningstid</label>
    <input 
      v-model="localResource.bookingTimeMax" 
      type="text" 
      placeholder="HH:MM"
      @input="formatTimeInput($event, 'bookingTimeMax')"
    />
    
    <label>Bokningsintervall</label>
    <input 
      v-model="localResource.bookingInterval" 
      type="text" 
      placeholder="HH:MM"
      @input="formatTimeInput($event, 'bookingInterval')"
    />
    
    <label>Max antal bokningar</label>
    <input v-model="localResource.maxBookings" type="number" placeholder="Ange max antal bokningar" min="1" />
    
    <label>Färgkod</label>
    <div class="color-picker-container">
      <input type="color" v-model="localResource.color" class="color-box" />
      <div class="color-preview" :style="{ backgroundColor: localResource.color }"></div>
    </div>
    
    <button @click="saveResource">
      {{ selectedResourceId ? "Spara ändringar" : "Lägg till resurs" }}
    </button>
    <button v-if="selectedResourceId" @click="$emit('show-confirmation-dialog', true)">
      Ta bort
    </button>
  </div>
</template>

<style scoped>
.resource-form {
  padding: 20px;
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  width: 100%;
  height: 100%;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  align-items: center;
  overflow-y: auto;
}

h2 {
  font-size: clamp(1.8rem, 4vw, 2.5rem);
  color: #2c3e50;
  margin-bottom: 2rem;
  text-align: center;
}

label {
  font-size: clamp(1.1rem, 2vw, 1.3rem);
  color: #333;
  margin-bottom: 0.5rem;
  width: 100%;
  text-align: center;
}

input, select {
  width: clamp(250px, 55%, 600px);
  padding: 12px;
  margin: 8px 0;
  font-size: clamp(1rem, 1.5vw, 1.3rem);
  border: 1px solid #ddd;
  border-radius: 6px;
  box-sizing: border-box;
}

button {
  width: clamp(250px, 55%, 600px);
  padding: 12px 20px;
  margin: 10px 0;
  font-size: clamp(1rem, 1.5vw, 1.2rem);
  background-color: #3b82f6;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

button:hover {
  background-color: #2563eb;
}

.color-picker-container {
  display: flex;
  align-items: center;
  gap: 10px;
  width: clamp(250px, 55%, 600px);
  margin: 8px 0;
}

.color-box {
  width: 80%;
  height: 40px;
  padding: 0;
  border: 1px solid #ddd;
  border-radius: 6px;
  cursor: pointer;
}

.color-preview {
  width: 40px;
  height: 40px;
  border: 1px solid #ddd;
  border-radius: 6px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* Responsive breakpoints */
@media (max-width: 1200px) {
  input, select, button, .color-box {
    width: 65%;
  }
}

@media (max-width: 768px) {
  .resource-form {
    padding: 15px;
  }

  input, select, button, .color-box {
    width: 80%;
  }

  h2 {
    margin-bottom: 1.5rem;
  }
}

@media (max-width: 480px) {
  input, select, button, .color-box {
    width: 95%;
  }

  .resource-form {
    padding: 15px;
  }
}

/* Säkerställ att innehållet inte överlappar */
.form-group {
  width: 100%;
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-bottom: 1rem;
}

input[type="text"][placeholder="HH:MM"] {
  font-family: monospace;
  letter-spacing: 1px;
}
</style>
