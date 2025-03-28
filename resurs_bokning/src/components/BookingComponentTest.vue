<script setup>
import { useFunctionsStore } from '@/stores/functionsStore';
import { ref } from 'vue';


const bookings = ref([]);
const hours = ref(generateHoursArr());
const date = ref('2025-03-16T23:30:00Z');
const snapping = ref(900000);
const funcs = useFunctionsStore();
const resource = ref({
    "id": 10,
    "name": "Vedhus",
    "description": "Ät veden!",
    "price": 15,
    "bookingTimeMin": "00:30:00",
    "bookingTimeMax": "03:00:00",
    "bookingInterval": "00:15:00",
    "maxBookings": null,
    "color": ""
});

console.log(hours.value);

function generateHoursArr() {
    let hours = [];
    for (let i = 0; i <= 23; i++) {
        hours.push((i < 10 ? '0' + i : i) + ':00');
    }
    return hours;
}

function validateTime(timeFrom, timeTo) {
    const dateStartUnix = new Date(date.value).getTime();

    const bookingTimeMin = funcs.timeToSec(resource.value.bookingTimeMin) * 1000;
    const bookingTimeMax = funcs.timeToSec(resource.value.bookingTimeMax) * 1000;
    const bookingInterval = funcs.timeToSec(resource.value.bookingInterval) * 1000;

    if (timeTo - timeFrom < bookingTimeMin) {
        timeTo = timeFrom + bookingTimeMin;
    }
    if (timeTo - timeFrom > bookingTimeMax) {
        timeTo = timeFrom + bookingTimeMax;
    }

    if ((timeTo - timeFrom) % bookingInterval !== 0) {
        timeTo = Math.round((timeTo - timeFrom) / bookingInterval)
    }

    let from = Math.round(timeFrom / snapping.value) * snapping.value;
    let to = Math.round(timeTo / snapping.value) * snapping.value;

    return {from: from, to: to};
}

function moveBooking(e) {

}

function placeBooking(e) {
    const rect = document.getElementById('bookingComponentContainer').getBoundingClientRect();
    const relativePlacement = (e.clientY -  rect.top) / rect.height;
    const dateStartUnix = new Date(date.value).getTime();
    const time = validateTime(dateStartUnix + relativePlacement * 24 * 3600000, dateStartUnix + relativePlacement * 24 * 3600000 + 3600000)
    bookings.value.push({dateFrom: new Date(time.from).toISOString(), dateTo:  new Date(time.to).toISOString()});
}

</script>

<template>
    <div class="bookingComponentContainer" id="bookingComponentContainer" @click="placeBooking">
        <div class="labelsContainer">
            <div class="label" v-for="hour in hours" :key="hour">
                {{ hour }}<div></div>
            </div>
        </div>
        <div class="bookingsContainer">
            <div class="booking" v-for="booking in bookings" :key="booking" :style="{
                    height: ((new Date(booking.dateTo).getTime() - new Date(booking.dateFrom).getTime()) / 3600000 / 24 * 100) + '%',
                    top: ((new Date(booking.dateFrom).getTime() - new Date(date).getTime()) / 3600000 / 24 * 100) + '%',
                    }">
                <div>
                    <h1>{{ booking.dateFrom }} - {{ booking.dateTo }}</h1>
                </div>
                <div class="sizeingTab">
                </div>
            </div>
        </div>

    </div>
</template>

<style scoped>
    .bookingComponentContainer {
        position: relative;
        border: 1px solid black;
        height: 100vh;
    }
    .labelsContainer, .bookingsContainer {
        position: absolute;
        width: 100%;
        height: 100%;
    }

    .label {
        display: flex;
        align-items: center;
        height: calc(100%/24);
        user-select: none;
    }
    .label div {
        margin-left: 1%;
        margin-right: 2%;
        border-bottom: dotted black 1px;
        width: 100%;
    }
    .booking {
        position: absolute;
        width: 100%;
        border: solid black 1px;
        background-color: rgba(224, 255, 255, 0.841);
    }
</style>