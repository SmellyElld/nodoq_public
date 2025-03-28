<template>
  <div class="resource-form">
    <h2>{{ selectedResourceId ? "Redigera Resurs" : "Ny Resurs" }}</h2>
    
    <label>Namn</label>
    <input v-model="resource.name" type="text" placeholder="Ange namn" />
    
    <label>Pris</label>
    <input v-model="resource.price" type="number" placeholder="Ange pris" />
    
    <label>Beskrivning</label>
    <input v-model="resource.description" type="text" placeholder="Ange beskrivning" />
    
    <label>Minsta bokningstid (HH:MM:SS)</label>
    <input v-model="resource.BookingTimeMin" type="text" placeholder="HH:MM:SS" />
    
    <label>Max bokningstid (HH:MM:SS)</label>
    <input v-model="resource.BookingTimeMax" type="text" placeholder="HH:MM:SS" />
    
    <label>Bokningsintervall (HH:MM:SS)</label>
    <input v-model="resource.bookingInterval" type="text" placeholder="HH:MM:SS" />
    
    <label>Färgkod</label>
    <input type="color" v-model="resource.color" />
    <div class="color-box" :style="{ backgroundColor: resource.color || '#ffffff' }"></div>
    
    <button @click="saveResource">
      {{ selectedResourceId ? "Spara ändringar" : "Lägg till resurs" }}
    </button>
    <button v-if="selectedResourceId" @click="$emit('show-confirmation-dialog', true)">
      Ta bort
    </button>
  </div>
</template>

<script setup>
import { ref, watch, defineProps, defineEmits } from 'vue';

const props = defineProps({
  selectedResourceId: Number,
  newResource: Object,
});

const emit = defineEmits(['update:newResource', 'save-resource', 'show-confirmation-dialog']);

const resource = ref({
  name: '',
  price: '',
  description: '',
  BookingTimeMin: '00:30:00',
  BookingTimeMax: '03:00:00',
  bookingInterval: '00:15:00',
  color: '#ffffff',
});

watch(
  () => props.newResource,
  (newVal) => {
    if (newVal) {
      resource.value = { ...newVal };
    } else {
      resource.value = {
        name: '',
        price: '',
        description: '',
        BookingTimeMin: '00:30:00',
        BookingTimeMax: '03:00:00',
        bookingInterval: '00:15:00',
        color: '#ffffff',
      };
    }
  },
  { immediate: true }
);

const saveResource = () => {
  emit('save-resource', resource.value);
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
</style>
