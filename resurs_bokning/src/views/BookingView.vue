<script setup>
import { computed, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import BookingsComponent from "@/components/BookingComponent.vue";
import { useBookingsStore } from "@/stores/bookingsStore";
import { useResourcesStore } from "@/stores/resourcesStore";
import { storeToRefs } from "pinia";
import { useFunctionsStore } from "@/stores/functionsStore";
import ConfirmationDialog from "@/components/ConfirmationDialog.vue";
import DroppDown from "@/components/DroppDown.vue";

const funcs = useFunctionsStore();

const route = useRoute();
const router = useRouter();

useResourcesStore().getResources();
const { loadedResources } = storeToRefs(useResourcesStore());
const { loadedBookings } = storeToRefs(useBookingsStore());
const selectedResource = ref({});
const date = computed(() => {
    let date = new Date(route.query.date || new Date());
    date.setHours(0,0,0);
    return funcs.getIso8601(date);
});
const booked = ref([]);
const bookingTimes = ref([]);
const user = JSON.parse(localStorage.getItem('user'));
const bookingId = ref(route.query.id ?? -1);
const promptMessage = ref('');
const loadedDays = ref(1);
const loading = ref(false);

watch(route, () => {
    //date.value = funcs.getIso8601(new Date(route.query.date || new Date()));
    bookingId.value = route.query.id ?? -1;
});

watch(bookingId, () => {
    if (bookingId.value > 0) {
        useBookingsStore().getBookings(bookingId.value)
            .then((data) => {
                useResourcesStore().getResources(data.resourceId)
                    .then((data) => {
                        selectedResource.value = data;
                    })
                    .catch((err) => {
                        console.error(err);
                    })
            })
            .catch((err) => {
                if (err == 'booking does not exist') {
                    router.push('/home');
                } else {
                    console.error(err);
                }
            });
    }
}, {immediate: true});

watch([selectedResource, loadedDays], () => {
    getBookings(loadedDays.value);
});


function getBookings(days = 1) {
    loading.value = true;
    let from = new Date(date.value);
    let to = new Date(date.value);
    from.setHours(-1,0,0);
    to.setHours(25,0,0);
    to.setDate(to.getDate() + days - 1);
    useBookingsStore().getBookings('', funcs.getIso8601(from), funcs.getIso8601(to), selectedResource.value.id)
        .then(() => {
            booked.value = loadedBookings.value;
            loading.value = false;
        });
}

function book() {
    if (bookingTimes.value.length < 1) {
        document.getElementById('bookingError').innerText = 'Finns inte några bokningar att boka'
    }
    bookingTimes.value.forEach((booking) => {
        useBookingsStore().newBooking({dateFrom: booking.dateFrom, dateTo: booking.dateTo, userId: user.id, resourceId: selectedResource.value.id}, selectedResource.value)
            .then(() => {
                getBookings(loadedDays.value);
                document.getElementById('bookingError').innerText = '';
            })
            .catch((err) => {
                let errDiv = document.getElementById('bookingError');
                errDiv.innerText = err;
            });
    });
}

function updateBooking(id) {
    let booking = bookingTimes.value.find((booking) => booking.id == id);
    useBookingsStore().updateBooking(booking.id, {dateFrom: booking.dateFrom, dateTo: booking.dateTo})
        .then(() => {
            getBookings(loadedDays.value);
            document.getElementById('bookingError').innerText = '';
        })
        .catch((err) => {
                let errDiv = document.getElementById('bookingError');
                errDiv.innerText = err;
        });
}

function removeBooking(id) {
    let booking = bookingTimes.value.find((booking) => booking.id == id);
    useBookingsStore().removeBooking(booking.id)
        .then(() => {
            getBookings(loadedDays.value);
            document.getElementById('bookingError').innerText = '';
            router.push({query: {...route.query, id: undefined}});
        })
        .catch((err) => {
                let errDiv = document.getElementById('bookingError');
                errDiv.innerText = err;
        });
}

function handleRemoveBookingClick() {
    promptMessage.value = 'Är du säker att du vill avboka?'
}

function handlePromptClick(isYes) {
    if (isYes) {
        removeBooking(bookingId.value);
    }
    promptMessage.value = '';
}
</script>

<template>
    <div class="booking-container">
        <ConfirmationDialog confirmText="Avboka" :message="promptMessage" :isOpen="!promptMessage == ''" @confirm="handlePromptClick(true)" @cancel="handlePromptClick(false)"/>
        <h2>Boka tid</h2>
        <div class="pickResource" v-if="bookingId < 1">
            <DroppDown 
                :options="loadedResources.map(resource => ({...resource, selected: resource.id === selectedResource.id, text: resource.name}))" 
                :search="true"
                placeholder="Välj en resurs..."
                @choice="(resource) => selectedResource = resource"
            />
        </div>
        <div class="booking-component" id="booking-component">
            <div v-if="selectedResource?.id == undefined" class="content-block"><h2>Välj vad du vill boka</h2></div>
            <div v-if="loading" class="content-block">
                <div class="loading-icon"></div>
            </div>
            <BookingsComponent :date="date" :bookedTimes="loadedBookings.filter((booking) => {
                    const bFrom = new Date(booking.dateFrom);
                    const bTo = new Date(booking.dateTo);
                    const from = new Date(date);
                    let to = new Date(date);
                    to.setDate(to.getDate() + loadedDays);
                    
                    return bFrom.getTime() < to.getTime() && bTo.getTime() > from.getTime() && booking.resourceId == selectedResource?.id;
                })"
                :bookingId="bookingId" 
                :resource="selectedResource"
                :allowNew="bookingId < 1"
                @bookingTimes="(bookings) => {bookingTimes = bookings}"
                @loadedDays="(d) => loadedDays = d"/>
        </div>
        <div class="description">
            {{ selectedResource.description }}
        </div>
        <div class="bookingError" id="bookingError"></div>
        <div class="buttons-container">
            <button @click="router.replace({path: '/home', query: {date: route.query.date ?? ''}})" class="return-button">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-return-left" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M14.5 1.5a.5.5 0 0 1 .5.5v4.8a2.5 2.5 0 0 1-2.5 2.5H2.707l3.347 3.346a.5.5 0 0 1-.708.708l-4.2-4.2a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L2.707 8.3H12.5A1.5 1.5 0 0 0 14 6.8V2a.5.5 0 0 1 .5-.5"/>
                </svg>
            </button>
            <button @click="book" v-if="bookingId < 1" class="book-button">Boka</button>
            <button @click="updateBooking(bookingId)" v-if="bookingId > 0" class="update-button">Updatera bokning</button>
            <button @click="handleRemoveBookingClick" v-if="bookingId > 0" class="delete-button">Avboka</button>
        </div>
    </div>
</template>

<style scoped>
.booking-container {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-sizing: border-box;
    max-width: 500px;
    height: 100vh;
    margin: auto;
    padding: 20px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 6px 10px rgba(0, 0, 0, 0.1);
    font-family: Arial, sans-serif;
}

h2 {
    text-align: center;
    margin-bottom: 15px;
    color: #333;
}

.booking-component {
    position: relative;
    height: 65%;
}
.booking-component .content-block {
    display: flex;
    justify-content: center;
    align-items: center;
    position: absolute;
    top: -1%;
    left: -2%;
    bottom: -1%;
    right: -2%;
    backdrop-filter: blur(2px);
    z-index: 10;
    user-select: none;
    opacity: 1;
    transition: opacity 2s ease;
}
.booking-component .content-block h2 {
    font-weight: 550;
    cursor: pointer;
}

.resource-selector {
    margin-bottom: 20px;
}

.selectResource {
    width: 100%;
    border-radius: 5px;
    padding: 0.5rem;
    border: solid black 2px;
}

.description {
    margin-top: 1%;
    position: relative;
    border: solid black 1px;
    border-radius: 5px;
    padding: 0.5em;
    height: 10vh;
    max-height: 30%;
    overflow-y: auto;
}

.bookingError {
    display: flex;
    justify-content: center;
    color: var(--color-warning-dark);
    font-weight: 600;
}

.buttons-container {
    display: flex;
    flex-wrap: nowrap;
    flex-direction: row;
}
.book-button, .update-button, .delete-button, .return-button {
    margin-top: 0.3rem;
    margin-bottom: 0.2rem;
    font-size: medium;
    height: 3rem;
}
.return-button {
    aspect-ratio: 1/1;
    margin-right: 0.3rem;
}
.book-button {
    width: calc(100% -  3.3rem);
}
.update-button {
    width: calc(70% - 0.3rem);
    margin-right: 0.3rem;
}
.delete-button {
    width: 30%;
    background-color: var(--color-warning-light);
}
.delete-button:hover {
    background-color: var(--color-warning-dark);
}
</style>