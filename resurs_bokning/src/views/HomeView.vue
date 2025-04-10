<script setup>
import { computed, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import CalendarComponent from '@/components/CalendarComponent.vue';
import { storeToRefs } from 'pinia';
import { useBookingsStore } from '@/stores/bookingsStore';
import { useResourcesStore } from '@/stores/resourcesStore';

const router = useRouter();
const route = useRoute();

const selectedDate = ref(route.query?.date ?? new Date().toLocaleDateString());
const bookings = ref([]);
const bookingIds = ref([]);
const { loadedBookings } = storeToRefs(useBookingsStore());
const { loadedResources } = storeToRefs(useResourcesStore());
const resources = computed(() => {
    return loadedResources.value?.reduce((resources, resource) => {
        resources[resource.id] = resource
        return resources;
    },{});
});

watch(selectedDate, () => {
    router.push({query: {date: new Date(selectedDate.value).toLocaleDateString()}})
});

watch([loadedBookings, bookingIds], () => {
    bookings.value = loadedBookings.value.filter((booking) => {
        return bookingIds.value.includes(booking.id);
    });
    bookings.value.forEach((booking, i) => {
        const dateFrom = new Date(booking.dateFrom);
        const dateTo = new Date(booking.dateTo);
        dateFrom.setHours(0,0,0);
        dateTo.setHours(0,0,0);
        const length = Math.floor((dateTo.getTime() - dateFrom.getTime()) / 86400000) + 1;
        bookings.value[i] = {...bookings.value[i], length: length}
    });
});

const handleDateSelectBookingIds = (ids) => {
    bookingIds.value = ids;
}

const handleDateSelect = (date) => {
    selectedDate.value = date;
};

const handleBookButtonClick = () => {
    router.push({ name: 'book', query: { date: selectedDate.value } });
};

const handleBookButtonClickTemp = () => {
    let resourcesString = loadedResources.value.reduce((str, booking) => {
        return str += booking.name + ':' + booking.id + ', '
    }, '');
    let resourceId = prompt('Vilket resursId?\nAlternativen är (resurs:id): ' + resourcesString);
    let userId = JSON.parse(localStorage.getItem('user')).id
    useBookingsStore().newBooking({
        dateFrom: prompt('Datum från (YYYY-MM-DDTHH:MM:SS+HH:MM)'),
        dateTo: prompt('Datum från (YYYY-MM-DDTHH:MM:SS+HH:MM)'),
        userId: userId,
        resourceId: resourceId
    }, loadedResources.value.find((resource) => resource.id == resourceId))
        .then(() => confirm('Bookning lyckades!'))
        .catch((err) => confirm('Kunde inte booka\nFelmeddelande: ' + err));
    window.location.reload();
};

const handleBookClick = (id) => {
    router.push({ name: 'book', query: { date: selectedDate.value, id: id } });
}
</script>

<template>
    <div class="kiosk-container">
        <CalendarComponent 
            :selectedDate="selectedDate"
            @bookingIds = "handleDateSelectBookingIds"
            @dateSelected="handleDateSelect"
        />

        <div class="bookings-list">
            <h3>Bokningar för {{ selectedDate }}</h3>
            <ul v-if="bookings.length > 0">
                    <li v-for="(booking, index) in bookings.sort((a, b) => new Date(a.dateFrom).getTime() - new Date(b.dateFrom).getTime())" :key="index" 
                        :style="{borderColor: resources[booking.resourceId]?.color}" 
                        class="booking"
                        @click="handleBookClick(booking.id)">
                    {{ resources[booking.resourceId]?.name }}
                    <div>
                        <span v-if="booking.length > 1 && !(new Date(booking.dateFrom).setHours(0,0,0) === new Date(selectedDate).setHours(0,0,0))">{{ new Date(booking.dateFrom).getMonth() + 1 }}/{{ new Date(booking.dateFrom).getDate() }}</span> {{ new Date(booking.dateFrom).getHours().toString().padStart(2, '0') }}:{{ new Date(booking.dateFrom).getMinutes().toString().padStart(2, '0') }} - 
                        <span v-if="booking.length > 1 && !(new Date(booking.dateTo).setHours(0,0,0) === new Date(selectedDate).setHours(0,0,0))">{{ new Date(booking.dateTo).getMonth() + 1 }}/{{ new Date(booking.dateTo).getDate() }}</span> {{ new Date(booking.dateTo).getHours().toString().padStart(2, '0') }}:{{ new Date(booking.dateTo).getMinutes().toString().padStart(2, '0') }}
                    </div>
                    </li>
            </ul>
            <p v-else>Inga bokningar för denna dag.</p>
        </div>

        <button @click="handleBookButtonClick" class="book-button">Boka (Endast demo)</button>
        <button @click="handleBookButtonClickTemp" class="book-button">Boka (Temporär lösning)</button>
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

.booking {
    padding: 8px;
    background: #ffffff;
    margin: 10px 0;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    font-size: 1rem;
    border: 0.25rem solid black;
    transition: transform 0.2s cubic-bezier(0.075, 0.82, 0.165, 1), box-shadow 0.2s cubic-bezier(0.075, 0.82, 0.165, 1);
    cursor: pointer;
}

.booking:hover {
    transform: translateY(-2px);
    box-shadow: 0px 2px 5px rgba(128, 128, 128, 0.651);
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
    .booking:hover {
        transform: none;
        box-shadow: none;
    }
}
</style>
