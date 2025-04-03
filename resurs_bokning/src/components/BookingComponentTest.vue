<script setup>
import { useFunctionsStore } from '@/stores/functionsStore';
import { ref } from 'vue';


const bookings = ref([]);
//const reservedTimes = ref([]);
const hours = ref(generateHoursArr());
const date = ref('2025-03-31T00:00:00+03:00');
const snapping = ref(900000);
const funcs = useFunctionsStore();
const resource = ref({
    "id": 10,
    "name": "Vedhus",
    "description": "Ät veden!",
    "price": 15,
    "bookingTimeMin": "00:30:00",
    "bookingTimeMax": "06:00:00",
    "bookingInterval": "00:15:00",
    "maxBookings": null,
    "color": ""
});

const buttonPressed = ref({
    touch: false,
    mouseDown: false,
    pointerDown: false,
});

const movingBooking = ref({
    index: -1,
    adjustedStart: -1,
});
const resizingBooking = ref({
    index: -1,
});

function generateHoursArr() {
    let hours = [];
    for (let i = 0; i <= 23; i++) {
        hours.push(i.toString().padStart(2, '0') + ':00');
    }
    return hours;
}



/*
function updateReservedTimes() {
    reservedTimes.value = bookings.value.reduce((arr, booking, i) => {
        if (booking.value.length < i+1) {
            return arr
        }
        if (i == 0) {
            arr.push(booking);
            return arr
        }
        if (new Date(arr[arr.length - 1].dateTo).getTime() == new Date(bookings.value[i+1].dateTo).getTime()) {

        }
    }, []);
}
*/

function validateTime(timeFrom, timeTo, index = -1) {
    const bookingTimeMin = funcs.timeToSec(resource.value.bookingTimeMin) * 1000;
    const bookingTimeMax = funcs.timeToSec(resource.value.bookingTimeMax) * 1000;
    const bookingInterval = funcs.timeToSec(resource.value.bookingInterval) * 1000;

    if (timeTo - timeFrom < bookingTimeMin) {
        timeTo = timeFrom + bookingTimeMin;
    }
    if (timeTo - timeFrom > bookingTimeMax) {
        timeTo = timeFrom + bookingTimeMax;
    }

    let from = Math.round(timeFrom / snapping.value) * snapping.value;
    let to = Math.round(timeTo / snapping.value) * snapping.value;

    if ((to - from) % bookingInterval !== 0) {
        to = Math.round((to - from) / bookingInterval) * bookingInterval;
    }

    //console.log(new Date(to).getHours().toString().padStart(2, '0') + ':' + new Date(to).getMinutes().toString().padStart(2, '0'));

    let isValid = true;
    checkBookings()

    return isValid ? {from: from, to: to} : false;


    function checkBookings() {
        bookings.value.forEach((booking, i) => {
            if (index != i) {
                let bFrom = new Date(booking.dateFrom).getTime();
                let bTo = new Date(booking.dateTo).getTime();
                /*
                if (bFrom < to && bFrom >= from) {
                    /*
                    console.log('if1', true);
                    to = bFrom;
                    if (from - bFrom > bookingTimeMin) {
                        from = bFrom + bookingTimeMin
                    } 
                    //checkBookings()
                    
                    isValid = false
                } else if (bTo > from && bTo <= to) {
                    console.log('if2', true)
                    isValid = false;
                }
                */
               if (bFrom < to && bTo > from) {
                isValid = false;
               }
            }
        });
    }
}


function moveBooking(e, index) {
    e.preventDefault()
    const rect = document.getElementById('bookingComponentContainer').getBoundingClientRect();
    const relativePlacement = (e.clientY -  rect.top) / rect.height;
    const dateStartUnix = new Date(date.value).getTime();
    const bookingLength = new Date(bookings.value[index].dateTo).getTime() - new Date(bookings.value[index].dateFrom).getTime();
    const startTime = Math.round(dateStartUnix + relativePlacement * 24 * 3600000);
    const endTime = startTime + bookingLength;

    //calulate adjustement for moving booking if not allready calculated
    if (movingBooking.value.adjustedStart < 0) movingBooking.value.adjustedStart = startTime - new Date(bookings.value[index].dateFrom).getTime();  
    
    //
    const time = validateTime(startTime - movingBooking.value.adjustedStart, endTime - movingBooking.value.adjustedStart, index);
    if (time) bookings.value[index] = {dateFrom: funcs.getIso8601(new Date(time.from)), dateTo: funcs.getIso8601(new Date(time.to))}
}

function resizeBooking(e, index) {
    e.preventDefault()
    const rect = document.getElementById('bookingComponentContainer').getBoundingClientRect();
    const relativePlacement = (e.clientY -  rect.top) / rect.height;
    const dateStartUnix = new Date(date.value).getTime();
    //const bookingLength = new Date(bookings.value[index].dateTo).getTime() - new Date(bookings.value[index].dateFrom).getTime();
    const time = validateTime(new Date(bookings.value[index].dateFrom).getTime(), Math.round(dateStartUnix + relativePlacement * 24 * 3600000), index);
    if (time) bookings.value[index] = {dateFrom: funcs.getIso8601(new Date(time.from)), dateTo: funcs.getIso8601(new Date(time.to))}
}

function placeBooking(e) {
    const rect = document.getElementById('bookingComponentContainer').getBoundingClientRect();
    const relativePlacement = (e.clientY -  rect.top) / rect.height;
    const dateStartUnix = new Date(date.value).getTime();
    const time = validateTime(Math.round(dateStartUnix + relativePlacement * 24 * 3600000), Math.round(dateStartUnix + relativePlacement * 24 * 3600000 + 3600000));
    if (time) bookings.value.push({dateFrom: funcs.getIso8601(new Date(time.from)), dateTo: funcs.getIso8601(new Date(time.to))});
}

document.addEventListener("pointermove", (e) => {
    if (e.buttons >= 1) {
        if (movingBooking.value.index >= 0) {
            document.getElementById('bookingComponentContainer').style.cursor = 'move';
            moveBooking(e, movingBooking.value.index);
        } else if (resizingBooking.value.index >= 0) {
            document.getElementById('bookingComponentContainer').style.cursor = 'ns-resize';
            resizeBooking(e, resizingBooking.value.index);
        }
    }
});

document.addEventListener('pointerdown', () => {
    buttonPressed.value.pointerDown = true;
});
document.addEventListener('pointerup', () => {
    document.getElementById('bookingComponentContainer').style.cursor = "default"
    movingBooking.value.index = -1;
    movingBooking.value.adjustedStart = -1;
    resizingBooking.value.index = -1;
});


function handlePointerDown(e, index, type) {
    if (type == 'move') {
        movingBooking.value.index = index;
    } else {
        resizingBooking.value.index = index;
    }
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
            <div class="booking" v-for="(booking, index) in bookings" :key="booking" :style="{
                    height: ((new Date(booking.dateTo).getTime() - new Date(booking.dateFrom).getTime()) / 3600000 / 24 * 100) + '%',
                    top: ((new Date(booking.dateFrom).getTime() - new Date(date).getTime()) / 3600000 / 24 * 100) + '%',
                    }"
                    :data-index="index">
                <div 
                    class="bookingTime"
                    @pointerdown="(e) => handlePointerDown(e, index, 'move')"
                    @touchmove="(e) => e.preventDefault()">
                    <h1>
                        {{ new Date(booking.dateFrom).getHours().toString().padStart(2, '0') + ':' + new Date(booking.dateFrom).getMinutes().toString().padStart(2, '0')}} - 
                        {{ new Date(booking.dateTo).getHours().toString().padStart(2, '0') + ':' + new Date(booking.dateTo).getMinutes().toString().padStart(2, '0')}}
                    </h1>
                </div>
                <div 
                    class="sizeingTab"
                    @pointerdown="(e) => handlePointerDown(e, index, 'resize')"
                    @touchmove="(e) => e.preventDefault()">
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
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        width: 100%;
        border: solid black 1px;
        background-color: rgba(224, 255, 255, 0.841);
        user-select: none;
    }
    .booking .bookingTime{
        height: 100%;
        overflow: hidden;
        cursor: move;
    }
    .sizeingTab {
        margin-bottom: calc(-1rem/2);
        min-height: 1rem;
        background-color: blue;
        cursor: ns-resize;
        z-index: 1000;
    }
</style>