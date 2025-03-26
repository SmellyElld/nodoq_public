<script setup>
import { computed, ref, watch } from 'vue';
import { useRouter } from 'vue-router';
import CalendarComponent from '@/components/CalendarComponent.vue';
import { storeToRefs } from 'pinia';
import { useBookingsStore } from '@/stores/bookingsStore';
import { useResourcesStore } from '@/stores/resourcesStore';

const selectedDate = ref(new Date().toISOString().split('T')[0]);
const bookings = ref([]);
const bookingIds = ref([]);
const router = useRouter();
const { loadedBookings } = storeToRefs(useBookingsStore());
const { loadedResources } = storeToRefs(useResourcesStore());
const resourceNames = computed(() => {
    return loadedResources.value?.reduce((resources, resource) => {
        resources[resource.id] = resource.name
        return resources;
    },{});
});

watch([loadedBookings, bookingIds], () => {
    console.log([...bookingIds.value])
    bookings.value = loadedBookings.value.filter((booking) => {
        return bookingIds.value.includes(booking.id);
    });
});

const handleDateSelectBookingIds = (ids) => {
    bookingIds.value = ids;
}

const handleDateSelect = (date) => {
    selectedDate.value = date;
};

const handleBookClick = () => {
    router.push({ name: 'PickResource', query: { date: selectedDate.value } });
};

</script>

<template>
    <div class="kiosk-container">
        <h2 class="title">Bokningssystem</h2>

        <CalendarComponent 
            :selectedDate="selectedDate"
            @bookingIds = "handleDateSelectBookingIds"
            @dateSelected="handleDateSelect"
        />

        <div class="bookings-list">
            <h3>Bokningar för {{ selectedDate }}</h3>
            <ul v-if="bookings.length > 0">
                    <li v-for="(booking, index) in bookings" :key="index">
                    {{ resourceNames[booking.resourceId] }}
                    <div>
                        {{ new Date(booking.dateFrom).getHours().toString().padStart(2, '0') }}:{{ new Date(booking.dateFrom).getMinutes().toString().padStart(2, '0') }} - 
                        {{ new Date(booking.dateTo).getHours().toString().padStart(2, '0') }}:{{ new Date(booking.dateTo).getMinutes().toString().padStart(2, '0') }}
                    </div>
                    </li>
            </ul>
            <p v-else>Inga bokningar för denna dag.</p>
        </div>

        <button @click="handleBookClick" class="book-button">Boka</button>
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

.bookings-list {
    margin-top: 20px;
    width: 100%;
    background: #f8f9fa;
    padding: 15px;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    text-align: center;
}

.bookings-list h3 {
    font-size: 1.5rem;
    margin-bottom: 10px;
    color: #34495e;
}

ul {
    list-style: none;
    padding: 0;
}

li {
    padding: 10px;
    background: #ffffff;
    margin: 5px 0;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    font-size: 1rem;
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
    display: block;
}

.book-button:hover {
    background-color: #2563eb;
    transform: translateY(-2px);
}

@media (max-width: 600px) {
    .kiosk-container {
        padding: 20px;
        max-width: 90%;
    }

    .title {
        font-size: 1.5rem;
    }

    .bookings-list h3 {
        font-size: 1.2rem;
    }

    li {
        font-size: 0.9rem;
    }

    .book-button {
        font-size: 1rem;
        padding: 12px;
    }
}
</style>
