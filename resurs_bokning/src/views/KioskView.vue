<script setup>
import { ref, computed, watch } from 'vue';
import { storeToRefs } from 'pinia';
import { useBookingsStore } from '@/stores/bookingsStore';
import { useResourcesStore } from '@/stores/resourcesStore';
import { useFunctionsStore } from '@/stores/functionsStore';
import DroppDown from '@/components/DroppDown.vue';

const funcs = useFunctionsStore();

useResourcesStore().getResources();
const { loadedResources } = storeToRefs(useResourcesStore());
const selectedResource = ref(null);
const { loadedBookings } = storeToRefs(useBookingsStore());
const bookingZoom = ref(0.03);
const weekdays = ref([
    'Söndag',
    'Måndag',
    'Tisdag',
    'Onsdag',
    'Torsdag',
    'Fredag',
    'Lördag',
]);

const dayBlocks = computed(() => {
    const now = new Date();
    const blocks = [...loadedBookings.value]
        .filter(booking => new Date(booking.dateTo).getTime() > now.getTime() && booking.resourceId == selectedResource.value?.id) // Filtrera bort avslutade bokningar
        .map((booking) => {
            const startTime = new Date(booking.dateFrom).getTime();
            const endTime = new Date(booking.dateTo).getTime();
            const resource = loadedResources.value.find(r => r.id === booking.resourceId);
            return {
                startTime,
                durationMinutes: Math.round(endTime / 60000) - Math.round(startTime / 60000),
                color: resource?.color || '#ccc',
                ...booking,
            };
        });

        const sortedBlocks = blocks.sort((a, b) => {
            const aStart = new Date(a.dateFrom).getTime();
            const bStart = new Date(b.dateFrom).getTime();
            return aStart - bStart;
        });

    return sortedBlocks;
});

watch(dayBlocks, () => {
    let timeoutTime;
    if(dayBlocks.value.length > 0) {
        if (isOngoingBooking(dayBlocks.value[0])) {
        timeoutTime = new Date(dayBlocks.value[0].dateTo).getTime() - new Date().getTime();
        } else {
            timeoutTime = new Date(dayBlocks.value[0].dateFrom).getTime() - new Date().getTime();
        }
        setTimeout(() => {
            getBookings();
        }, timeoutTime)
    }
});

// Kontrollera om en bokning är pågående
function isOngoingBooking(block) {
    const now = new Date();
    const bookingStart = new Date(block.dateFrom);
    const bookingEnd = new Date(block.dateTo);
    return now >= bookingStart && now < bookingEnd;
};

// Kontrollera om detta är nästa bokning (efter pågående)
function isNextBooking(block) {
    const now = new Date();
    const bookingStart = new Date(block.dateFrom);

    // Kontrollera att bokningen börjar efter nuvarande tid
    if (bookingStart <= now) {
        return false;
    }

    // Hitta den bokning som börjar närmast nuvarande tid
    const upcomingBookings = dayBlocks.value.filter(b => new Date(b.dateFrom) > now);

    const nextBooking = upcomingBookings.sort((a, b) => new Date(a.dateFrom) - new Date(b.dateFrom))[0];

    const isNext = nextBooking && block.id === nextBooking.id;

    return isNext;
};

let getBookingsTimoutId = -1;
function getBookings() {
    let dateTo = new Date();
    let dateFrom = new Date();
    dateFrom.setDate();
    dateTo.setDate(dateTo.getDate() + 7);

    useBookingsStore().getBookings('', funcs.getIso8601(new Date()), funcs.getIso8601(dateTo), selectedResource.value.id)
        .then(() => prepareAutoScrollToTop());

    if (getBookingsTimoutId) {
        clearTimeout(getBookingsTimoutId);
    }
    getBookingsTimoutId = setTimeout(() => {
        getBookings();
    }, 5000);
}

function prepareAutoScrollToTop() { 
    let autoScrollTimeout = -1;
    const bookingList = document.getElementById('booking-list');

    bookingList.addEventListener('scroll', () => {
        if (autoScrollTimeout) {
            clearTimeout(autoScrollTimeout);
        }
        autoScrollTimeout = setTimeout(() => {
            autoScrollToTop();
        }, 5000);
    });

    function autoScrollToTop() {
        const bookingList = document.getElementById('booking-list');
        if (bookingList.scrollTop != 0) {
            bookingList.scrollTo({top: 0, behavior: 'smooth'});
        }
    }
}

//Formatera tiden korrekt från `dateFrom` och `dateTo`
const formatBookingTime = (dateFrom, dateTo) => {
  const start = new Date(dateFrom);
  const end = new Date(dateTo);

  const formatTime = (date) => {
    return date.toLocaleTimeString('sv-SE', {
      hour: '2-digit',
      minute: '2-digit',
    });
  };

  return `${formatTime(start)} - ${formatTime(end)}`;
};

function getWeekday(dateFrom, dateTo) {
    const from = new Date(dateFrom);
    const to = new Date(dateTo);
    const wFrom = from.getDay();
    const wTo = to.getDay();
    const dFrom = from.getDate();
    const dTo = to.getDate();

    if (dFrom == dTo) {
        if (dFrom == new Date().getDate()) {
            return 'Idag';
        }
        return weekdays.value[wFrom];
    }
    return weekdays.value[wFrom] + ' - ' + weekdays.value[wTo];
}

// Kontrollera om det finns en pågående bokning
const hasOngoingBooking = computed(() => {
  return dayBlocks.value.some(isOngoingBooking);
});
</script>

<template>
    <div class="kiosk-container">
        <div class="status-container" v-if="selectedResource" :class="{ 'ongoing-booking': hasOngoingBooking }"></div>
        <!-- Resource Selection -->
        <div v-if="!selectedResource" class="resource-selection">
            <h2>Kiosk vy</h2>
            <div class="dropdown-container">
                <div class="pickResource" v-if="!selectedResource?.bookingId">
                    <DroppDown 
                        :options="loadedResources.map(resource => ({...resource, selected: resource.id === selectedResource?.id, text: resource.name}))" 
                        :search="true"
                        placeholder="Välj en resurs..."
                        @choice="(resource) => {selectedResource = resource; getBookings()}"
                    />
                </div>
            </div>
        </div>

        <!-- Booking Schedule -->
        <div v-else class="booking-section">
            <h3>Bokningsläge för {{ selectedResource.name }}</h3>
            <div class="booking-list" id="booking-list">
                <TransitionGroup name="booking-animation">
                    <div
                        v-for="(block) in dayBlocks" :key="block.id"
                        class="booking-card"
                        :class="{ 
                            'ongoing-booking': isOngoingBooking(block),
                            'next-booking': isNextBooking(block)
                        }"
                        :style="{
                            height: Math.round(block.durationMinutes * bookingZoom) + 'rem',
                            outlineColor: block.color, // Dynamisk ramfärg baserat på resursens färgkod
                        }"
                    >
                        <div class="weekday">
                            {{ getWeekday(block.dateFrom, block.dateTo) }}
                        </div>
                        <div class="time">
                            {{ formatBookingTime(block.dateFrom, block.dateTo) }}
                        </div>
                        <div 
                            v-if="isOngoingBooking(block) || isNextBooking(block)" 
                            class="label"
                            :class="{ongoing: isOngoingBooking(block), next: isNextBooking(block)}"
                        >
                            {{ isOngoingBooking(block) ? 'PÅGÅENDE' : 'NÄSTA' }}
                        </div>
                    </div>
                </TransitionGroup>
            </div>
        </div>
    </div>
</template>

<style scoped>
.kiosk-container {
  position: relative;
  margin: auto;
  padding: 1.5rem;
  padding-top: 2rem;
  background: #ffffff;
  font-family: 'Inter', sans-serif;
  text-align: center;
  color: #333;
  height: calc(100vh);
}

.status-container {
  position: absolute;
  left: 0.625rem;
  bottom: 0.625rem;
  width: calc(100% - 1.25rem);
  height: calc(100% - 1.25rem);
  outline: green solid 2.5rem;
  border-radius: 2rem;
  transition: outline-color 0.5s linear;
}
.status-container.ongoing-booking {
    outline-color: red;
}

h2 {
  font-size: 2.5rem;
  font-weight: 700;
  margin-bottom: 20px;
  color: #2c3e50;
}

h3 {
  font-size: 1.8rem;
  font-weight: 600;
  margin-bottom: 1.5rem;
  color: #34495e;
}

.back-button {
  position: absolute;
  top: 40px;
  left: 40px;
  padding: 10px 20px;
  background-color: #f8f9fa;
  border: 1px solid #ccc;
  border-radius: 4px;
  cursor: pointer;
  font-size: 1rem;
}

.booking-section {
    display: flex;
    flex-direction: column;
    height: 100%;
    position: relative;
}

.booking-list {
    margin: auto;
    max-width: 1000px;
    width: 100%;
    flex: 1;
    padding: 10px;
    border-radius: 12px;
    background-color: #f8f9fa;
    overflow-y: scroll;
    scrollbar-width: none;
    -ms-overflow-style: none;
}
.booking-list::-webkit-scrollbar {
  display: none;
}

.full-day {
  position: relative;
  height: 100%;
}

.booking-card {
    display: flex;
    overflow: hidden;
    flex-direction: row;
    justify-content: space-between;
    position: relative;
    width: calc(100% - 20px);
    margin-bottom: 0.9rem;
    left: 10px;
    background-color: #ffffff;
    border-radius: 8px; /* Rundade hörn */
    align-items: center;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    outline: 2px solid; /* Dynamisk ramfärg */
    padding: 5px;
    min-height: 3rem;
    max-height: 40rem;
    transition: all 1s ease, opacity 0.2s ease;
    box-sizing: border-box;
    opacity: 1;
}

.booking-animation-enter-from, .booking-animation-leave-to {
    height: 0;
}
.booking-animation-leave-active {
    min-height: 0rem;
    max-height: 0rem;
}

.booking-card.ongoing-booking {
  border-color: #007bff; /* Blå ram för pågående bokning */
  background-color: #e7f3ff;
  z-index: 10;
}

.booking-card.next-booking {
  z-index: 5;
}

.booking-card .time-bar {
  display: none; /* Ta bort strecket ovanför tiden */
}

.time {
    margin-right: 6rem;
    font-size: 1.2rem;
    font-weight: bold;
    color: #333;
    margin-bottom: 2px;
}
.weekday {
    margin-left: 2rem;
    font-size: 1rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 2px;
}

.booking-title {
  font-size: 0.8rem;
  color: #555;
  text-align: center;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  width: 100%;
}

.label {
    position: absolute;
    right: 0.5rem;
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 0.7rem;
    font-weight: bold;
    color: white;
    transition: all 1s ease;
}

.label.ongoing {
    background-color: #007bff;
}
.label.next {
    background-color: #28a745;
}

.search-container {
  margin-bottom: 20px;
  max-width: 500px;
  margin-left: auto;
  margin-right: auto;
}

.search-input {
  width: 100%;
  padding: 12px;
  font-size: 1rem;
  border: 1px solid #ccc;
  border-radius: 4px;
}

.dropdown-container {
  margin-bottom: 20px;
  max-width: 500px;
  margin-left: auto;
  margin-right: auto;
}
</style>