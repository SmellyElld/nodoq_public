<script setup>
import { useBookingsStore } from '@/stores/bookingsStore';
import { useFunctionsStore } from '@/stores/functionsStore';
import { useResourcesStore } from '@/stores/resourcesStore';
import { storeToRefs } from 'pinia';
import { ref, computed, defineProps, defineEmits, watch } from 'vue';

const props = defineProps({
    selectedDate: {
        type: String,
        required: true
    }
});

const loading = ref(false);
const loadedMonths = ref([]);
const currentMonth = ref(new Date(props.selectedDate).getMonth());
const currentYear = ref(new Date(props.selectedDate).getFullYear());
const bookingsStore = useBookingsStore();
const { loadedBookings } = storeToRefs(bookingsStore);
const funcs = useFunctionsStore();
const user = computed(() => {
    return JSON.parse(localStorage.getItem('user'));
});
const calenderFromDate = ref();
const calenderToDate = ref();

const emit = defineEmits(['dateSelected', 'bookingIds']);
const bookings = ref([]);
const resourceColors = ref([]);

const calendarDays = computed(() => {
    const calenderLength = 6*7;
    const days = [];
    const firstDay = new Date(currentYear.value, currentMonth.value, 1);
    const lastDay = new Date(currentYear.value, currentMonth.value + 1, 0);
    const lastDayPrevMonth = new Date(currentYear.value, currentMonth.value, 0);

    const startWeekDay = firstDay.getDay();
    const adjustedStart = startWeekDay === 0 ? 6 : startWeekDay - 1;

    for (let i = adjustedStart - 1; i >= 0; i--) {
        const day = lastDayPrevMonth.getDate() - i;
        const prevDate = new Date(currentYear.value, currentMonth.value - 1, day);
        const dayStr = `${prevDate.getFullYear()}-${String(prevDate.getMonth() + 1).padStart(2, '0')}-${String(prevDate.getDate()).padStart(2, '0')}`;
        days.push({day, date: dayStr, type: 'prev'});
    }

    for (let day = 1; day <= lastDay.getDate(); day++) {
        const dayStr = `${currentYear.value}-${String(currentMonth.value + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        days.push({ day, date: dayStr, type: 'current'});
    }

    const prevDaysLength = days.length;
    for (let i = prevDaysLength; i < calenderLength; i++) {
        const day = i - prevDaysLength + 1;
        const nextDate = new Date(currentYear.value, currentMonth.value + 1, day);
        const dayStr = `${nextDate.getFullYear()}-${String(nextDate.getMonth() + 1).padStart(2, '0')}-${String(nextDate.getDate()).padStart(2, '0')}`;
        days.push({ day, date: dayStr, type: 'next'});
    }
    return days;
});

const weekDays = computed(() => ['Mån', 'Tis', 'Ons', 'Tors', 'Fre', 'Lör', 'Sön']);

watch([calendarDays], () => {
    calenderFromDate.value = new Date(calendarDays.value[0].date);
    calenderToDate.value = new Date(calendarDays.value[calendarDays.value.length - 1].date);        
    getBookings()
}, {immediate: true});

watch([props, bookings], () => {
    let ids = bookings.value[props.selectedDate]?.reduce((ids, booking) => {
        if ('id' in booking) {
            ids.push(booking.id);
        }
        return ids
    }, []);
    ids = ids == undefined ? [] : ids
    emit('bookingIds', ids);
});

function getBookings() {
    if (!loadedMonths.value.includes(funcs.getIso8601(calenderFromDate.value)+funcs.getIso8601(calenderToDate.value))) {
        loading.value = true;
    }
    loadedMonths.value.push(funcs.getIso8601(calenderFromDate.value)+funcs.getIso8601(calenderToDate.value));
    bookingsStore.getBookings('', funcs.getIso8601(calenderFromDate.value), funcs.getIso8601(calenderToDate.value), '', user.value.id)
        .then(() => {
            let data = loadedBookings.value;
            bookings.value = data.reduce((bookingsArr, booking) => {
                const dateFrom = new Date(booking.dateFrom);
                const dateTo = new Date(booking.dateTo);
                dateFrom.setHours(0,0,0);
                dateTo.setHours(0,0,0);
                const length = Math.floor((dateTo.getTime() - dateFrom.getTime()) / 86400000) + 1;

                let date = new Date(dateFrom);
                const position = date.toLocaleDateString() in bookingsArr ? bookingsArr[date.toLocaleDateString()].length : 0;
                for (let i=1; i <= length; i++) {
                    let type
                    if (length <= 1) {
                        type = 'alone';
                    } else if (i === 1) {
                        type = 'first';
                    } else if (i > 1 && i < length){
                        type = 'middle';
                    } else {
                        type = 'last';
                    }

                    if (!(date.toLocaleDateString() in bookingsArr)) {
                        bookingsArr[date.toLocaleDateString()] = [];
                        for (let it = 0; it < position; it++) {
                            bookingsArr[date.toLocaleDateString()].push({})
                        }
                    }
                    bookingsArr[date.toLocaleDateString()].push({...booking, date: date, type: type});
                    date.setDate(date.getDate() + 1);
                }
                return bookingsArr;
            }, {});
        })
        .catch((err) => console.error(err));
        useResourcesStore().getResources()
            .then((data) => {
                loading.value = false;
                resourceColors.value = data.reduce((resources, resource) => {
                    resources[resource.id] = resource.color;
                    return resources;
                }, {});
            });
}


function changeMonth(direction) {
    if (direction === 'prev') {
            if (currentMonth.value === 0) {
                currentMonth.value = 11;
                currentYear.value -= 1;
            } else {
                currentMonth.value -= 1;
            }
    } else {
        if (currentMonth.value === 11) {
            currentMonth.value = 0;
            currentYear.value += 1;
        } else {
            currentMonth.value += 1;
        }
    }
}

function onDayClick(date) {
    emit('dateSelected', date);
}
</script>

<template>
    <div class="user-bookings-page">
        <div class="calendar-nav">
            <button class="nav-button" @click="changeMonth('prev')">&lt;</button>
            <h2>{{ new Date(currentYear, currentMonth).toLocaleString('default', { month: 'long' }).toString()[0].toUpperCase() + new Date(currentYear, currentMonth).toLocaleString('default', { month: 'long', year: 'numeric' }).toString().slice(1) }}</h2>
            <button class="nav-button" @click="changeMonth('next')">&gt;</button>
        </div>

        <div class="weekdays">
            <div v-for="day in weekDays" :key="day" class="weekday">
                {{ day }}
            </div>
        </div>
        <div class="calendar-grid">
            <div v-if="loading" class="content-block"><div class="loading-icon"></div></div>
            <div 
                v-for="(day, index) in calendarDays" 
                :key="day ? day.date : `empty-${index}`"
                class="day" 
                :class="{ selected: props.selectedDate === day?.date, currentMonth: day.type === 'current' }"
                @click="() => {
                    if (day.type !== 'current') {
                        changeMonth(day.type);
                    }
                    onDayClick(day.date);
                }"
            >
                {{ day?.day || '' }}
                <div 
                    v-for="booking in bookings[day.date]"
                    :key="booking"
                    :class = "[
                        'booking',
                        'resourceId' in booking ? 'placeholder' : '',
                        booking.type
                    ]"
                    :style="{
                        backgroundColor: resourceColors[booking.resourceId],
                    }"
                ></div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.user-bookings-page {
    width: 100%;
    padding: 20px;
    font-family: 'Inter', sans-serif;
    color: #333;
    background-color: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    box-sizing: content-box;
}

.content-block {
    display: flex;
    justify-content: center;
    align-items: center;
    position: absolute;
    border-radius: 5%;
    top: -3%;
    left: -5%;
    bottom: -5%;
    right: -5%;
    backdrop-filter: blur(8px);
    background-size: 200% 200%;
    background-image: linear-gradient(
        45deg,
        rgba(236, 236, 236, 0.451) 0%,
        rgba(129, 129, 129, 0.519) 25%, 
        rgba(239, 239, 239, 0.7) 50%,
        rgba(129, 129, 129, 0.519) 75%,
        rgba(236, 236, 236, 0.451) 100%
    );
    z-index: 10;
    user-select: none;
    animation: moveGradient 2s linear infinite, fadeIn 0.1s ease-in normal;
}
@keyframes moveGradient {
    0% {background-position: 100% 0%;}
  100% {background-position: 0% 100%;}
}
@keyframes fadeIn {
    0% {opacity: 0;}
    100% {opacity: 1;}
}

.calendar-nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding: 10px;
    background-color: #f8f9fa;
    border-radius: 8px;
}

.nav-button {
    padding: 10px 20px;
    background-color: #3b82f6;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.nav-button:hover {
    background-color: #2563eb;
}

.weekdays {
    display: grid;
    box-sizing: border-box;
    grid-template-columns: repeat(7, calc(100%/7 - 5px));
    font-weight: bold;
    text-align: center;
    margin-bottom: 10px;
    color: #4b5563;
    gap: 5px;
}

.weekday {
    padding: 10px;
}

.calendar-grid {
    position: relative;
    display: grid;
    box-sizing: border-box;
    grid-template-columns: repeat(7, calc(100%/7 - 5px));
    grid-template-rows: repeat(6, 4rem);
    gap: 5px;
    margin-bottom: 30px;
}

.day {
    text-align: center;
    border-radius: 8px;
    cursor: pointer;
    user-select: none;
    padding: 10px;
    font-size: 0.9rem;
}

.day:hover {
    background-color: #f0f4f8;
}

.day:not(.currentMonth) {
    background-color: #dbdddf;
}

.day.selected {
    background-color: #3b82f6;
    color: white;
    font-weight: bold;
}

.booking{
    width: 100%;
    height: 5px;
    border-radius: 7px;
    margin-bottom: 2px;
}

.booking.first {
    width: 200%;
}
.booking.last {
    width: 200%;
    margin-left: -100%;
}
.booking.middle {
    width: 300%;
    margin-left: -100%;
}

/*Ignore bookings on edge of new week*/
.day:nth-child(7n) .booking.middle {
    width: 200%;
    margin-left: -100%;
}
.day:nth-child(7n) .booking.first {
    width: 100%;
}
.day:nth-child(7n-6) .booking.last {
    width: 100%;
    margin-left: 0;
}
.day:nth-child(7n-6) .booking.middle {
    width: 200%;
    margin-right: -100%;
    margin-left: 0;
}
</style>