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
    <input v-model="localResource.bookingTimeMin" type="time" />
    
    <label>Max bokningstid</label>
    <input v-model="localResource.bookingTimeMax" type="time" />
    
    <label>Bokningsintervall</label>
    <input v-model="localResource.bookingInterval" type="time" />
    
    <label>Max antal bokningar</label>
    <input v-model="localResource.maxBookings" type="number" placeholder="Ange max antal bokningar" min="1" />
    
    <label>Färgkod</label>
    <input type="color" v-model="localResource.color" class="color-box" />
    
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

// Kopiera props.newResource till localResource vid redigering
watch(
  () => props.newResource,
  (newVal) => {
    if (newVal) {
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

const saveResource = () => {
  emit('save-resource', {
    ...localResource.value,
    bookingTimeMin: localResource.value.bookingTimeMin + ':00', // Lägg till sekunder
    bookingTimeMax: localResource.value.bookingTimeMax + ':00', // Lägg till sekunder
    bookingInterval: localResource.value.bookingInterval + ':00', // Lägg till sekunder
  });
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
  width: 20%; 
}

button:hover {
  background-color: #2563eb;
  width: 20%;
}

input, select {
  width: 55%;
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
