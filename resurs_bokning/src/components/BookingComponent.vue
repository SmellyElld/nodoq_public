<script setup>
import { useFunctionsStore } from '@/stores/functionsStore';
import { computed, onMounted, ref, toRef, watch } from 'vue';

const props = defineProps(['date', 'bookedTimes', 'bookingId', 'resource', 'isLoading', 'allowNew', 'userId']);
const emits = defineEmits(['bookingTimes', 'loadedDays']);
const funcs = useFunctionsStore();

const date = computed(() => {
    let d = new Date(props.date);
    d.setHours(0,0,0);
    return funcs.getIso8601(d);
});


const userId = computed(() => {return props.userId ?? JSON.parse(localStorage.getItem('user')).id});
const bookings = ref([]);

//Snapping in ms
const snappingOptions = [60000, 60000 * 5, 60000 * 15, 60000 * 30, 60000 * 60];
let snappingIndex = Number(localStorage.getItem('bookingCompSnapping') ?? 2);
const snapping = ref(snappingOptions[snappingIndex]);

//zoom in vh
const zoomLevel = ref(Number(localStorage.getItem('bookingCompZoom') ?? 100));

const resource = toRef(props, 'resource');
const bookedTimes = toRef(props, 'bookedTimes');
const updateBookingId = toRef(props, 'bookingId');
const hours = ref(generateHoursArr());
const loadedDays = ref(1);

const buttonPressed = ref({
    touch: false,
    mouseDown: false,
    pointerDown: false,
    pointerDownTime: -1,
});

const movingBooking = ref({
    index: -1,
    adjustedStart: -1,
});
const resizingBooking = ref({
    index: -1,
    adjustedStart: -1,
});

watch(bookedTimes, () => {
    bookings.value = bookings.value.filter((booking) => {
        if (booking.type == 'new') {
            let keepBooking = true;
            props.bookedTimes.forEach((bookedTime) => {
                const BTFrom = new Date(bookedTime.dateFrom).getTime();
                const BTTo = new Date(bookedTime.dateTo).getTime();
                const from = new Date(booking.dateFrom).getTime();
                const to = new Date(booking.dateTo).getTime();

                if (BTFrom == from && BTTo == to) {
                    keepBooking = false;
                }
            });
            return keepBooking;
        }
        return booking.type.substring(0, 3) != 'old' && booking.type != 'update';
    });
    props.bookedTimes.forEach((bookedTime) => {
        bookings.value.push({
            dateFrom: bookedTime.dateFrom, 
            dateTo: bookedTime.dateTo,
            initDateFrom: bookedTime.dateFrom,
            initDateTo: bookedTime.dateTo,
            isInitPosition: true,
            type: bookedTime.userId === (userId.value ?? -1) ? (updateBookingId.value == bookedTime.id ? 'update' : 'oldOwned') : 'old', 
            id: bookedTime.id
        });
    });
});

watch(bookings, () => {
    /*
    bookings.value = bookings.value.sort((a,b) => {
        return new Date(b.dateFrom).getTime() - new Date(a.dateFrom).getTime();
    });
    */
    emits('bookingTimes', bookings.value.filter((booking) => {
        return booking.type == 'new' || (booking.type == 'update');
    }));
}, {deep: true});

watch(resource, () => {
    bookings.value.forEach((booking, index) => {
        let timeFrom = new Date(booking.dateFrom).getTime();
        let timeTo = new Date(booking.dateTo).getTime();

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
            timeTo = timeFrom + Math.round((timeTo - timeFrom) / bookingInterval) * bookingInterval;
        }
        bookings.value[index].dateFrom = funcs.getIso8601(new Date(timeFrom));
        bookings.value[index].dateTo = funcs.getIso8601(new Date(timeTo));
    });
});


function generateHoursArr(start = 0, end = 23) {
    let hours = [];
    for (let i = start; i <= end; i++) {
        const hour = i.toString().padStart(2, '0') + ':00'
        hours.push({hour: hour, date: null});
    }
    return hours;
}


function generateDay(relativeDate) {
    let day = new Date(date.value);
    day.setDate(day.getDate() + relativeDate);

    let arr = generateHoursArr();
    arr = [{hour: '00:00', date: `${day.getDate()}/${day.getMonth() + 1}`}, ...generateHoursArr(1)]
    return arr;
}


function extendLoadedHours() {
    loadedDays.value = hours.value.length / 24 + 1;
    hours.value = [...hours.value, ...generateDay(loadedDays.value)];
    emits('loadedDays', loadedDays.value);
}


function validateTime(timeFrom, timeTo, index = -1) {
    const bookingTimeMin = funcs.timeToSec(resource.value.bookingTimeMin) * 1000;
    const bookingTimeMax = funcs.timeToSec(resource.value.bookingTimeMax) * 1000;
    const bookingInterval = funcs.timeToSec(resource.value.bookingInterval) * 1000;
    let isValid = true;

    if (timeTo - timeFrom < bookingTimeMin) {
        isValid = false;
    }
    if (timeTo - timeFrom > bookingTimeMax) {
        isValid = false;
    }
    if (timeFrom < new Date(date.value).getTime()) {
        isValid = false;
    }

    if (timeTo > new Date(date.value).getTime() + 86400000 * loadedDays.value) {
        isValid = false;
    }

    let from = Math.round(timeFrom / snapping.value) * snapping.value;
    let to = Math.round(timeTo / snapping.value) * snapping.value;

    if ((to - from) % bookingInterval !== 0) {
        to = from + Math.round((to - from) / bookingInterval) * bookingInterval;
    }
    checkBookings()

    return isValid ? {from: from, to: to} : false;


    function checkBookings() {
        bookings.value.forEach((booking, i) => {
            if (index != i) {
                let bFrom = new Date(booking.dateFrom).getTime();
                let bTo = new Date(booking.dateTo).getTime();
        
                if ((bFrom < to + bookingTimeMin && bTo + bookingTimeMin > from) && (bFrom != to && bTo != from)) {
                    isValid = false;
                }
            }
        });
    }
}


function moveBooking(e, index) {
    if (bookings.value[index].type.substring(0, 3) == 'old') return;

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
    if (time) {
        bookings.value[index] = {...bookings.value[index], dateFrom: funcs.getIso8601(new Date(time.from)), dateTo: funcs.getIso8601(new Date(time.to))}
        if ((new Date(bookings.value[index].dateFrom).getTime() !== new Date(bookings.value[index].initDateFrom).getTime()) || (new Date(bookings.value[index].dateTo).getTime() !== new Date(bookings.value[index].initDateTo).getTime())) {
            bookings.value[index].isInitPosition = false;
        } else {
            bookings.value[index].isInitPosition = true;
        }
    }
}


function resizeBooking(e, index) {
    if (bookings.value[index].type.substring(0, 3) == 'old') return;

    e.preventDefault()
    const rect = document.getElementById('bookingComponentContainer').getBoundingClientRect();
    const relativePlacement = (e.clientY -  rect.top) / rect.height;
    const dateStartUnix = new Date(date.value).getTime();
    const endTime = Math.round(dateStartUnix + relativePlacement * 24 * 3600000)
    //const bookingLength = new Date(bookings.value[index].dateTo).getTime() - new Date(bookings.value[index].dateFrom).getTime();
    
    //calulate adjustement for resizing booking if not allready calculated
    if (resizingBooking.value.adjustedStart < 0) resizingBooking.value.adjustedStart = new Date(bookings.value[index].dateTo).getTime() - endTime;  
    
    const time = validateTime(new Date(bookings.value[index].dateFrom).getTime(), endTime + resizingBooking.value.adjustedStart, index);
    if (time) {bookings.value[index] = {...bookings.value[index], dateFrom: funcs.getIso8601(new Date(time.from)), dateTo: funcs.getIso8601(new Date(time.to))};
        if ((new Date(bookings.value[index].dateFrom).getTime() !== new Date(bookings.value[index].initDateFrom).getTime()) || (new Date(bookings.value[index].dateTo).getTime() !== new Date(bookings.value[index].initDateTo).getTime())) {
            bookings.value[index].isInitPosition = false;
        } else {
            bookings.value[index].isInitPosition = true;
        }
    }
}


function placeBooking(e) {
    if (props.allowNew) {
        const rect = document.getElementById('bookingComponentContainer').getBoundingClientRect();
        const relativePlacement = (e.clientY -  rect.top) / rect.height;
        const dateStartUnix = new Date(date.value).getTime();

        const length = 3600000 > funcs.timeToSec(resource.value.bookingTimeMax) * 1000 ? funcs.timeToSec(resource.value.bookingTimeMax) * 1000 : 3600000;

        const time = validateTime(Math.round(dateStartUnix + relativePlacement * 24 * 3600000), Math.round(dateStartUnix + relativePlacement * 24 * 3600000 + length));
        if (time) bookings.value.push({
            dateFrom: funcs.getIso8601(new Date(time.from)), 
            dateTo: funcs.getIso8601(new Date(time.to)), 
            type: 'new',
        });
    }
}


function removeBooking(index) {
    if (bookings.value[index].type == 'update') {
        bookings.value = [...bookings.value, {...bookings.value[index], type: 'removed'}];
    } else {
        bookings.value.splice(index, 1);
    }
}


function changeSnapping() {
    if (snappingIndex >= snappingOptions.length - 1) {
        snappingIndex = 0;
    } else {
        snappingIndex += 1;
    }
    localStorage.setItem('bookingCompSnapping', snappingIndex);
    snapping.value = snappingOptions[snappingIndex];
}


function changeZoom(by) {
    if (zoomLevel.value + by < 50) {
        return;
    }

    const scroll = document.getElementById('scroll-container');

    // Find the center of the viewport relative to the scroll container
    const centerBefore = scroll.scrollTop + scroll.clientHeight / 2;
    const centerRatio = centerBefore / scroll.scrollHeight;

    if (by == null) {
        zoomLevel.value = 100;
    }

    // Update zoom level
    zoomLevel.value += by;
    localStorage.setItem('bookingCompZoom', zoomLevel.value);

    // After zoom, adjust scroll
    requestAnimationFrame(() => {
        const newCenter = scroll.scrollHeight * centerRatio;
        scroll.scrollTop = newCenter - scroll.clientHeight / 2;
    });
}

onMounted(() => {
    const bookingComponent = document.getElementById('bookingComponentContainer');
    bookingComponent.addEventListener("pointermove", (e) => {
        if (e.buttons >= 1) {
            if (movingBooking.value.index >= 0) {
                document.getElementById('bookingComponent').style.cursor = 'move';
                moveBooking(e, movingBooking.value.index);
            } else if (resizingBooking.value.index >= 0) {
                document.getElementById('bookingComponent').style.cursor = 'ns-resize';
                resizeBooking(e, resizingBooking.value.index);
            }
        }
    });

    let clicks = 0;
    let lastClickTime = -1;

    bookingComponent.addEventListener('pointerdown', () => {
        buttonPressed.value.pointerDown = true;
    });

    bookingComponent.addEventListener('pointerup', (e) => {
        document.getElementById('bookingComponent').style.cursor = "default"
        movingBooking.value.index = -1;
        movingBooking.value.adjustedStart = -1;
        resizingBooking.value.index = -1;
        resizingBooking.value.adjustedStart = -1;
        clicks += 1;
        if (clicks >= 2) {
            if (Date.now() <= lastClickTime + 800) {
                placeBooking(e);
            }
            clicks = 0;
        }
        lastClickTime = Date.now();
    });
});


function handlePointerDown(e, index, type) {
    if (type == 'move') {
        movingBooking.value.index = index;
    } else {
        resizingBooking.value.index = index;
    }
}


function getBookingStyle(booking) {
    let height = ((new Date(booking.dateTo).getTime() - new Date(booking.dateFrom).getTime()) / 3600000 / 24 * zoomLevel.value);
    let top = ((new Date(booking.dateFrom).getTime() - new Date(date.value).getTime()) / 3600000 / 24 * zoomLevel.value);
    let maxHeight = zoomLevel.value * loadedDays.value - top;

    if (top < 0) {
        height = height + top;
        top = 0;
        maxHeight = zoomLevel.value * loadedDays.value;
    }

    return {
        height: height + 'vh',
        top: top + 'vh',
        maxHeight: maxHeight + 'vh',
        borderColor: booking.type !== 'old' ? resource.value.color : '',
    }
}

</script>

<template>
    <div class="controls-container">
        <button @click="changeSnapping" class="snapping-button">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-magnet-fill" viewBox="0 0 16 16">
                <path d="M15 12h-4v3h4zM5 12H1v3h4zM0 8a8 8 0 1 1 16 0v8h-6V8a2 2 0 1 0-4 0v8H0z"/>
            </svg>
            {{ Math.round(snapping / 60000) }} m
        </button>
        <button @click="changeZoom(null)" class="zoom-button">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-counterclockwise" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M8 3a5 5 0 1 1-4.546 2.914.5.5 0 0 0-.908-.417A6 6 0 1 0 8 2z"/>
                <path d="M8 4.466V.534a.25.25 0 0 0-.41-.192L5.23 2.308a.25.25 0 0 0 0 .384l2.36 1.966A.25.25 0 0 0 8 4.466"/>
            </svg>
        </button>
        <button @click="changeZoom(-20)" class="zoom-button">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-zoom-out" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M6.5 12a5.5 5.5 0 1 0 0-11 5.5 5.5 0 0 0 0 11M13 6.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0"/>
                <path d="M10.344 11.742q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1 6.5 6.5 0 0 1-1.398 1.4z"/>
                <path fill-rule="evenodd" d="M3 6.5a.5.5 0 0 1 .5-.5h6a.5.5 0 0 1 0 1h-6a.5.5 0 0 1-.5-.5"/>
            </svg>
        </button>
        <button @click="changeZoom(20)" class="zoom-button">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-zoom-in" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M6.5 12a5.5 5.5 0 1 0 0-11 5.5 5.5 0 0 0 0 11M13 6.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0"/>
                <path d="M10.344 11.742q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1 6.5 6.5 0 0 1-1.398 1.4z"/>
                <path fill-rule="evenodd" d="M6.5 3a.5.5 0 0 1 .5.5V6h2.5a.5.5 0 0 1 0 1H7v2.5a.5.5 0 0 1-1 0V7H3.5a.5.5 0 0 1 0-1H6V3.5a.5.5 0 0 1 .5-.5"/>
            </svg>
        </button>
    </div>
    <div class="scroll-container" id="scroll-container">
        <div class="bookingComponentContainer" id="bookingComponentContainer" :style="{height: zoomLevel + 'vh'}">
            <div class="labelsContainer" :style="{height: loadedDays * zoomLevel + 'vh', top: zoomLevel / 48 * -1 + 'vh'}">
                <div class="label" v-for="hour in hours" :key="hour" :style="{height: zoomLevel / 24 + 'vh'}">
                    {{ hour.hour }}<div></div><div v-if="hour.date" class="date">{{ hour.date }}</div><div v-if="hour.date"></div>
                </div>
                <button class="load-more-button" @click="extendLoadedHours">Ladda in mera</button>
            </div>
            <div class="bookingsContainer" id="bookingComponent"
                :style="{height: loadedDays * zoomLevel + 'vh'}"
            >
                <div class="booking" v-for="(booking, index) in bookings" :key="booking" :style="getBookingStyle(booking)"
                        :data-index="index"
                        :class="[booking.type]">
                    <div class="bookingContent"
                        @pointerdown="(e) => handlePointerDown(e, index, 'move')"
                        @touchmove="(e) => e.preventDefault()">
                        <div class="status" v-if="!(booking.type == 'old')">
                            <div v-if="booking.type == 'new' || !booking.isInitPosition">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-circle" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                                </svg>
                            </div>
                            <div v-else>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-circle" viewBox="0 0 16 16">
                                    <path d="M2.5 8a5.5 5.5 0 0 1 8.25-4.764.5.5 0 0 0 .5-.866A6.5 6.5 0 1 0 14.5 8a.5.5 0 0 0-1 0 5.5 5.5 0 1 1-11 0"/>
                                    <path d="M15.354 3.354a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="time">
                            <span v-if="new Date(booking.dateFrom).toLocaleDateString() != new Date(date).toLocaleDateString()">{{ `${new Date(booking.dateFrom).getDate()}/${new Date(booking.dateFrom).getMonth() + 1}` }}</span>  {{ new Date(booking.dateFrom).getHours().toString().padStart(2, '0') + ':' + new Date(booking.dateFrom).getMinutes().toString().padStart(2, '0') }} - 
                            <span v-if="new Date(booking.dateTo).toLocaleDateString() != date && new Date(booking.dateFrom).toLocaleDateString() != new Date(booking.dateTo).toLocaleDateString()">{{ `${new Date(booking.dateTo).getDate()}/${new Date(booking.dateTo).getMonth() + 1}` }}</span>  {{ new Date(booking.dateTo).getHours().toString().padStart(2, '0') + ':' + new Date(booking.dateTo).getMinutes().toString().padStart(2, '0') }}
                        </div>
                        <div class="deleteButton" @click="removeBooking(index)" v-if="booking.type.substring(0, 3) == 'new'">x</div>
                    </div>
                    <div 
                        class="sizeingTab"
                        @pointerdown="(e) => handlePointerDown(e, index, 'resize')"
                        @touchmove="(e) => e.preventDefault()">
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
    .scroll-container {
        height: calc(100% - 2rem);
        overflow-y: scroll;
        overflow-x: hidden;
    }
    .bookingComponentContainer {
        user-select: none;
        position: relative;
        height: 100vh;
        margin-top: 1rem;
    }
    .labelsContainer, .bookingsContainer {
        position: absolute;
        width: 100%;
        height: 100vh;
    }
    .labelsContainer {
        top: calc(100vh/48 * -1);
    }
    .label {
        display: flex;
        align-items: center;
        height: calc(100vh/24);
        user-select: none;
        white-space: nowrap;
    }
    .label div:not(.date) {
        margin-left: 1%;
        margin-right: 2%;
        border-bottom: dotted black 1px;
        width: 100%;
    }
    .label div.date {
        margin-right: 1%;
    }
    .label:nth-child(24n + 1):not(:nth-child(1)) {
        font-weight: 700;
    }
    .label:nth-child(24n + 1):not(:nth-child(1)) div:not(.date) {
        border-bottom: dotted black 2px;
    }
    .bookingsContainer {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .booking {
        position: absolute;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        border: solid black 0.2rem;
        background-color: rgba(255, 255, 255, 0.738);
        -webkit-backdrop-filter: blur(1.5px);
        backdrop-filter: blur(1.5px);
        box-shadow: 0px 3px 5px rgba(128, 128, 128, 0.333);
        user-select: none;
        border-radius: 0.5rem;
    }

    .booking.new {
        border-bottom: 0;
    }

    .booking.old {
        background-color: rgba(91, 91, 91, 0.395);
        border-width: 0.1rem;
    }

    .booking.oldOwned .bookingContent, .booking.old .bookingContent{
        cursor: default;
    }

    .bookingContent{
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 100%;
        width: 100%;
        overflow: hidden;
        cursor: move;
        z-index: 500;
    }

    .bookingContent .time {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
    }

    .status {
        width: 1rem;
        aspect-ratio: 1/1;
        margin-left: 0.5rem;
    }

    .deleteButton {
        width: 1rem;
        aspect-ratio: 1/1;
        cursor: pointer;
        margin-right: 0.5rem;
    }

    .sizeingTab {
        position: relative;
        width: calc(100% + 0.4rem);
        /*margin-bottom: calc(-1rem/2);*/
        height: 1.5rem;
        max-height: 30%;
        background-color: #3b82f6;
        cursor: ns-resize;
        z-index: 1000;
        border-radius: 0 0 0.5rem 0.5rem;
        border: solid 0.2rem;
        border-bottom: solid 0.2rem;
        border-top: 0;
        border-color: inherit;
    }

    .old .sizeingTab, .oldOwned .sizeingTab {
        display: none;
    }

    .load-more-button {
        margin-top: calc((100vh/24)/2 + 0.2rem);
        margin-bottom: 0.2rem;
        width: 100%;
        height: 3rem;
    }

    .controls-container {
        display: flex;
    }

    .snapping-button {
        width: 15%;
        min-width: 4rem;
        text-align: left;
        padding-left: 0.4rem;
        padding-top: 0.2rem;
        padding-bottom: 0.2rem;
        margin-right: auto;
    }

    .zoom-button {
        aspect-ratio: 1/1;
        padding-left: 0.4rem;
        padding-top: 0.2rem;
        padding-bottom: 0.2rem;
        margin-left: 0.3rem;
    }
</style>