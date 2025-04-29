<script setup>
import { useBookingsStore } from '@/stores/bookingsStore';
import { useResourcesStore } from '@/stores/resourcesStore';
import DroppDown from '@/components/DroppDown.vue';
import { ref, watch } from 'vue';
import { storeToRefs } from 'pinia';
import { useFunctionsStore } from '@/stores/functionsStore';
import ConfirmationDialog from './ConfirmationDialog.vue';

const props = defineProps(['userId']);
const bookingsStore = useBookingsStore();
const resourcesStore = useResourcesStore();
const funcs = useFunctionsStore();
resourcesStore.getResources();
const { loadedResources } = storeToRefs(resourcesStore);
const bookings = ref([]);
const dateFrom = ref(new Date(new Date().getTime() - 604800000).toLocaleDateString());
const dateTo = ref(new Date(new Date().getTime() + 604800000).toLocaleDateString());
const selectedResource = ref();
const bookingToDelete = ref(-1);

watch([selectedResource, dateFrom, dateTo], (newVal, oldVal) => {
    let from = new Date(dateFrom.value);
    let to = new Date(dateTo.value);

    if (from.getTime() > to.getTime()) {
        if (newVal[1] == oldVal[1]) {
            from = to;
        } else {
            to = from;
        }
    }

    dateFrom.value = from.toLocaleDateString();
    dateTo.value = to.toLocaleDateString();

    if (selectedResource.value) {
        getBookings(from, to);
    }
});

function getBookings(dFrom, dTo){
    if (!(dFrom && dTo)) {
        dFrom = new Date(dateFrom.value);
        dTo = new Date(dateTo.value);
    }
    dFrom.setHours(0,0,0);
    dTo.setHours(23,59,59);

    bookingsStore.getBookings('', funcs.getIso8601(dFrom), funcs.getIso8601(dTo), selectedResource.value.id, props.userId)
        .then((data) => bookings.value = data)
        .catch((err) => console.error(err));
}

function deleteBooking(id) {
    bookingsStore.removeBooking(id)
        .then(() => getBookings())
        .catch((err) => console.error(err));
}

function formatTime(dateString) {
    let date = new Date(dateString);
    return `${date.getDate()}/${date.getMonth() + 1} ${String(date.getHours()).padStart(2, '0')}:${String(date.getMinutes()).padStart(2, '0')}`
}

function getBookingPrice(booking) {
    const from  = new Date(booking.dateFrom).getTime();
    const to = new Date(booking.dateTo).getTime();
    const lengthHours = (to - from) / 3600000;

    return (Math.round(lengthHours * booking.price * 100)/100).toFixed(2);
}
</script>

<template>
<div class="component-container">
    <div class="inputs-container">
        <DroppDown 
            :options="loadedResources.map(resource => ({...resource, selected: resource.id === selectedResource?.id, text: resource.name}))" 
            :search="true"
            placeholder="Välj en resurs..."
            @choice="(resource) => selectedResource = resource"
        />
        <div>
            <input type="date" v-model="dateFrom" id="dateFrom" autocomplete="off"> -
            <input type="date" v-model="dateTo" id="dateTo" autocomplete="off">
        </div>
    </div>
    <div class="bookings-container">
        <ul>
            <li v-for="booking in bookings" :key="booking.id" class="booking">
                <div class="booking-id">Id: {{ booking.id }}</div>
                <div class="booking-time">
                    {{ formatTime(booking.dateFrom) }} - {{ formatTime(booking.dateTo) }}
                </div>
                <div class="booking-price">
                    <div>Pris/t: {{ `${booking.price.toFixed(2)}€` }}</div>
                    <div>Pris: {{ `${getBookingPrice(booking)}€` }}</div>
                </div>
                <div class="buttons-container">
                    <button @click="bookingToDelete = booking.id">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                            <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5"/>
                        </svg>
                    </button>
                </div>
            </li>
        </ul>
    </div>
</div>
<ConfirmationDialog 
    title="Avboka?"
    message="Är du säker att du vill avboka bokningen?"
    confirm-text="Avboka"
    :is-open="bookingToDelete > 0"
    @cancel="() => bookingToDelete = -1"
    @confirm="() => {deleteBooking(bookingToDelete); bookingToDelete = -1}"
/>
</template>

<style scoped>
    .component-container {
        display: flex;
        flex-direction: column;
        height: 99%;
    }

    .inputs-container input{
        margin-top: 0.3rem;
        font-family: inherit;
        padding: 0.8rem;
        border-radius: 0.5rem;
    }

    .bookings-container {
        flex: 1;
        overflow-y: auto;
    }

    ul {
        list-style: none;
        padding: 0;
    }

    .booking {
        height: 5rem;
        display: flex;
        flex-direction: row;
        align-items: center;
        padding: 8px;
        background: #ffffff;
        margin: 10px 0;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        font-size: 1rem;
        border: 0.1rem solid black;
    }

    .booking-id, .booking-time, .booking-price {
        display: flex;
        align-items: center;
        height: 100%;
        padding: 0.8rem;
        margin-right: 1.2rem;
        border-radius: 0.4rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        border: 0.1rem solid rgba(0, 0, 0, 0.4);
    }

    .booking-price {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .buttons-container {
        height: 60%;
        margin-left: auto;
    }

    button {
        height: 100%;
        aspect-ratio: 1/1;
        background-color: red;
    }
</style>