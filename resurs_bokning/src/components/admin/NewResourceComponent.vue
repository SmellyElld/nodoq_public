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
watch(() => props.newResource, (newVal) => {
  if (newVal) {
    // Extrahera och formatera tidsvärdena korrekt
    localResource.value = {
      ...newVal,
      bookingTimeMin: newVal.bookingTimeMin?.slice(0, 5) || "", // Visa endast HH:MM
      bookingTimeMax: newVal.bookingTimeMax?.slice(0, 5) || "", // Visa endast HH:MM
      bookingInterval: newVal.bookingInterval?.slice(0, 5) || "", // Visa endast HH:MM
    };
  }
},{ immediate: true, deep: true });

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
    <input v-model="localResource.name" type="text" placeholder="Ange namn" autocomplete="off"/>
    
    <label>Pris per timme</label>
    <input v-model="localResource.price" type="number" placeholder="Ange pris" autocomplete="off"/>
    
    <label>Beskrivning</label>
    <textarea v-model="localResource.description" style="" placeholder="Ange beskrivning"></textarea>
    
    <label>Minsta bokningstid</label>
    <input 
      v-model="localResource.bookingTimeMin" 
      type="text" 
      placeholder="HH:MM"
      autocomplete="off"
      @input="formatTimeInput($event, 'bookingTimeMin')"
    />
    
    <label>Max bokningstid</label>
    <input 
      v-model="localResource.bookingTimeMax" 
      type="text" 
      placeholder="HH:MM"
      autocomplete="off"
      @input="formatTimeInput($event, 'bookingTimeMax')"
    />
    
    <label>Bokningsintervall</label>
    <input 
      v-model="localResource.bookingInterval" 
      type="text" 
      placeholder="HH:MM"
      autocomplete="off"
      @input="formatTimeInput($event, 'bookingInterval')"
    />
    
    <label>Max antal bokningar</label>
    <input v-model="localResource.maxBookings" type="number" placeholder="Ange max antal bokningar" min="1" autocomplete="off"/>
    
    <label>Färgkod</label>
    <input type="color" v-model="localResource.color" class="color-box" autocomplete="off"/>
    
    <div class="buttons-container">
      <button v-if="!selectedResourceId" @click="saveResource" class="add-button">Lägg till</button>
      <button v-if="selectedResourceId" @click="saveResource">Spara ändringar</button>
      <button v-if="selectedResourceId" @click="$emit('show-confirmation-dialog', true)">Ta bort</button>
    </div>
  </div>
</template>

<style scoped>
.resource-form {
  background: white;
  width: 100%;
  height: 100%;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  align-items: center;
}

h2 {
  font-weight: bold;
  color: #34495e;
  margin-bottom: 1rem;
  text-align: center;
}

label {
  color: #333;
  width: 100%;
  text-align: center;
}

textarea {
  font-family: inherit;
  resize: none;
  min-height: 20rem;
}

input, select, textarea {
  width: clamp(250px, 55%, 600px);
  padding: 12px;
  margin-top: 0.3rem;
  margin-bottom: 1rem;
  border: 1px solid #ddd;
  border-radius: 6px;
  box-sizing: border-box;
}

.buttons-container {
  margin-top: auto;
  display: flex;
  justify-content: space-between;
  width: 100%;
}

button {
  width: calc(50% - 0.5rem);
  height: 3rem;
  margin: 0 5px;
  padding: 12px 20px;
  border: none;
}

.add-button {
  width: 100%;
}

.color-box {
  min-height: 2rem;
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
  input, select, button, .color-box, textarea {
    width: 65%;
  }
}

@media (max-width: 750px) {
  input, select, button, .color-box, textarea {
    width: 100%;
  }

  h2 {
    margin-bottom: 1.5rem;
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