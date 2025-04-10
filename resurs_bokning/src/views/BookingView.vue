<script setup>
import { onMounted, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import BookingsComponent from "@/components/BookingComponent.vue";
import { useBookingsStore } from "@/stores/bookingsStore";
import { useResourcesStore } from "@/stores/resourcesStore";
import { storeToRefs } from "pinia";
import { useFunctionsStore } from "@/stores/functionsStore";
import ConfirmationDialog from "@/components/ConfirmationDialog.vue";

const funcs = useFunctionsStore();

const route = useRoute();
const router = useRouter();

useResourcesStore().getResources();
const { loadedResources } = storeToRefs(useResourcesStore());
const { loadedBookings } = storeToRefs(useBookingsStore());
const selectedResource = ref({});
const date = ref(funcs.getIso8601(new Date(route.query.date || new Date())));
const booked = ref([]);
const bookingTimes = ref([]);
const user = JSON.parse(localStorage.getItem('user'));
const bookingId = ref(route.query.id ?? -1);
const promptMessage = ref('');
const length = ref('');

/*booked.value = [
    {
        id: 1,
        resourceId: 1,
        dateFrom: '2025-04-04T10:15:00+03:00',
        dateTo: '2025-04-04T11:15:00+03:00',
        userId: 1,
        price: null,
    },
    {
        id: 2,
        resourceId: 1,
        dateFrom: '2025-04-04T11:15:00+03:00',
        dateTo: '2025-04-04T12:30:00+03:00',
        userId: null,
        price: null,
    },
    {
        id: 3,
        resourceId: 1,
        dateFrom: '2025-04-04T00:15:00+03:00',
        dateTo: '2025-04-04T01:15:00+03:00',
        userId: null,
        price: null,
    },
    {
        id: 4,
        resourceId: 1,
        dateFrom: '2025-04-04T05:00:00+03:00',
        dateTo: '2025-04-04T07:15:00+03:00',
        userId: null,
        price: null,
    },
    {
        id: 5,
        resourceId: 1,
        dateFrom: '2025-04-04T19:00:00+03:00',
        dateTo: '2025-04-04T21:30:00+03:00',
        userId: null,
        price: null,
    },
]*/

watch(route, () => {
    date.value = funcs.getIso8601(new Date(route.query.date || new Date()));
    bookingId.value = route.query.id ?? -1;
    console.log(loadedResources.value);
});

watch(bookingId, () => {
    console.log(bookingId.value);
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

watch(selectedResource, () => {
    getBookings();
});

watch(booked, () => {
    const bookingComp = document.getElementById('booking-component');
    bookingComp.scrollTo(0, 100);
});

function getBookings(days = 0) {
    let from = new Date(date.value);
    let to = new Date(date.value);
    from.setHours(-1,0,0);
    to.setHours(25,0,0);
    to.setDate(to.getDate() + days);
    useBookingsStore().getBookings('', funcs.getIso8601(from), funcs.getIso8601(to), selectedResource.value.id).then((data) => booked.value = data);
}

function book() {
    console.log(bookingTimes.value);
    if (bookingTimes.value.length < 1) {
        document.getElementById('bookingError').innerText = 'Finns inte några bokningar att boka'
    }
    bookingTimes.value.forEach((booking) => {
        useBookingsStore().newBooking({dateFrom: booking.dateFrom, dateTo: booking.dateTo, userId: user.id, resourceId: selectedResource.value.id}, selectedResource.value)
            .then(() => {
                getBookings();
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
            getBookings(length.value);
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
            getBookings(length.value);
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
        <ConfirmationDialog confirmText="Avboka" :message="promptMessage" :isOpen="!promptMessage == ''" @confirm="handlePromptClick(true)" @cancel="handlePromptClick(false)" />
        <h2>Boka tid</h2>
        <div class="pickResource" v-if="bookingId < 1">
            <select v-model="selectedResource" class="selectResource" :style="{borderColor: selectedResource.color}">
                <option v-for="resource in loadedResources" :key="resource" :value="resource" :style="{backgroundColor: resource?.color}" :selected="resource?.id == selectedResource.id">{{ resource?.name }}</option>
            </select>
        </div>
        <div v-if="selectedResource.id" class="booking-component" id="booking-component">
            <BookingsComponent :date="date" :bookedTimes="booked" :bookingId="bookingId" :resource="selectedResource" @bookingTimes="(bookings) => {bookingTimes = bookings}" @length=""/>
        </div>
        <div class="description">
            {{ selectedResource.description }}
        </div>
        <button @click="book" v-if="bookingId < 1">Boka</button>
        <button @click="updateBooking(bookingId)" v-if="bookingId > 0">Updatera bokning</button>
        <button @click="handleRemoveBookingClick" v-if="bookingId > 0">Avboka</button>
        <div class="bookingError" id="bookingError"></div>
    </div>
</template>

<style scoped>
.booking-container {
    max-width: 500px;
    margin: auto;
    padding: 20px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 6px 10px rgba(0, 0, 0, 0.1);
    font-family: Arial, sans-serif;
}
.booking-component {
    height: 70vh;
}
h2 {
    text-align: center;
    margin-bottom: 15px;
    color: #333;
}

.prompt {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-around;
    position: fixed;
    top: calc(50vh - 10vh);
    left: calc(50vw - 25vw);
    height: 20vh;
    width: 50vw;
    z-index: 2000;
    background-color: rgba(255, 28, 28, 0.925);
    border-radius: 5px;
    padding: 0.5rem;
    text-align: center;
    color: white;
    font-size: 1.1rem;
    font-weight: 800;

}

.resource-selector {
    margin-bottom: 20px;
}
.cancel-button, .booking-button {
    padding: 10px 20px;
    margin: 10px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
}
.cancel-button {
    background: #dc3545;
    color: white;
}
.cancel-button:hover {
    background: #c82333;
}

.booking-button {
    background: #28a745;
    color: white;
}
.booking-button:hover {
    background: #218838;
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
    height: 3vh;
    color: #dd0017;
    font-weight: 600;
}
</style>
