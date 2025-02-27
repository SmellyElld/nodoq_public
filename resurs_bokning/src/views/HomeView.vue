<script setup>
import { ref } from 'vue';
import CalendarComponent from '@/components/CalendarComponent.vue';
import { RouterLink } from 'vue-router';
import { useBookingsStore } from '@/stores/bookings';

const store = useBookingsStore();
const selectedDate = ref(new Date().toISOString().split('T')[0]);

const handleDateSelect = (date) => {
  store.onDayClick(date);
  selectedDate.value = date;
};
</script>

<template>
  <div class="kiosk-container">
    <h2 class="title">Bokningssystem</h2>

    <CalendarComponent 
      :selected="selectedDate" 
      @selected="handleDateSelect"
    />

    <div class="resources">
      <h2 class="resources-title">Resurser</h2>
      <div v-for="resource in store.facilities" :key="resource.id" class="resource">
        <h3 class="resource-name">{{ resource.name }}</h3>
        <p class="resource-description">{{ resource.description }}</p>
      </div>
    </div>

    <router-link :to="{ name: 'PickResource', query: { date: selectedDate.value } }" class="book-button">
      Boka
    </router-link>
  </div>
</template>

<style scoped>
.kiosk-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 30px;
  max-width: 500px;
  margin: 0 auto;
  background: #ffffff;
  border-radius: 16px;
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
  font-family: 'Inter', sans-serif;
  color: #333;
}

.title {
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 20px;
  color: #2c3e50;
}

.resources {
  margin-top: 30px;
  width: 100%;
  text-align: center;
}

.resources-title {
  font-size: 1.5rem;
  font-weight: 600;
  margin-bottom: 20px;
  color: #34495e;
}

.resource {
  padding: 20px;
  margin-bottom: 15px;
  background: #ffffff;
  border-radius: 12px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.resource:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

.resource-name {
  font-size: 1.2rem;
  font-weight: 600;
  margin-bottom: 10px;
  color: #2c3e50;
}

.resource-description {
  font-size: 1rem;
  color: #666;
  line-height: 1.5;
}

.book-button {
  width: 100%;
  padding: 15px;
  margin-top: 30px;
  background-color: #3b82f6;
  color: white;
  border: none;
  border-radius: 12px;
  font-size: 1.1rem;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.3s ease, transform 0.3s ease;
  text-align: center;
  text-decoration: none;
}

.book-button:hover {
  background-color: #2563eb;
  transform: translateY(-2px);
}

/* Responsive Design */
@media (max-width: 600px) {
  .kiosk-container {
    padding: 20px;
    max-width: 90%;
  }

  .title {
    font-size: 1.8rem;
  }

  .resources-title {
    font-size: 1.3rem;
  }

  .resource {
    padding: 15px;
  }

  .resource-name {
    font-size: 1.1rem;
  }

  .resource-description {
    font-size: 0.9rem;
  }

  .book-button {
    padding: 12px;
    font-size: 1rem;
  }
}
</style>