<script setup>
import { computed, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import BookingsComponent from "@/components/BookingComponent.vue";
import { useBookingsStore } from "@/stores/bookingsStore";
import { useResourcesStore } from "@/stores/resourcesStore";
import { storeToRefs } from "pinia";
import { useFunctionsStore } from "@/stores/functionsStore";
import DroppDown from "@/components/DroppDown.vue";

const props = defineProps(['userId']);

const funcs = useFunctionsStore();
const route = useRoute();
const router = useRouter();

useResourcesStore().getResources();
const { loadedResources } = storeToRefs(useResourcesStore());
const { loadedBookings } = storeToRefs(useBookingsStore());
const selectedResource = ref({});
const inputDate = ref();
const date = computed(() => {
    let date = new Date(inputDate.value || new Date());
    date.setHours(0,0,0);
    return funcs.getIso8601(date);
});
const booked = ref([]);
const bookingTimes = ref([]);
const user = computed(() => {return {id: props.userId}});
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
        useBookingsStore().newBooking({dateFrom: booking.dateFrom, dateTo: booking.dateTo, userId: user.value.id, resourceId: selectedResource.value.id}, selectedResource.value)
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


function handleRemoveBookingClick() {
    promptMessage.value = 'Är du säker att du vill avboka?'
}

</script>

<template>
    <div class="booking-container">
        <div class="top-container">
            <div class="pickResource" v-if="bookingId < 1">
                <DroppDown 
                    :options="loadedResources.map(resource => ({...resource, selected: resource.id === selectedResource.id, text: resource.name}))" 
                    :search="true"
                    placeholder="Välj en resurs..."
                    @choice="(resource) => selectedResource = resource"
                />
            </div>
            <div class="pick-date">
                <input type="date" v-model="inputDate">
            </div>
        </div>
        <div class="booking-component" id="booking-component">
            <div v-if="selectedResource?.id == undefined || !inputDate" class="content-block"><h2>Välj vad du vill boka och när</h2></div>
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
                :userId="user.id"
                @bookingTimes="(bookings) => {bookingTimes = bookings}"
                @loadedDays="(d) => loadedDays = d"/>
        </div>
        <div class="bookingError" id="bookingError"></div>
        <div class="buttons-container">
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
    height: 100%;
    margin: auto;
    padding: 20px;
    padding-top: 0;
    padding-bottom: 0;
    background: #ffffff;
    border-radius: 12px;
    font-family: Arial, sans-serif;
}

h2 {
    text-align: center;
    margin-bottom: 15px;
    color: #333;
}

.booking-component {
    flex: 1;
    position: relative;
    min-height: 0;
}

.booking-component .content-block {
    display: flex;
    justify-content: center;
    align-items: center;
    position: absolute;
    top: -0.1%;
    left: -2%;
    bottom: 0;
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

.top-container {
    display: flex;
    width: 100%;
}

.pickResource {
    flex: 2;
}

.pick-date {
    flex: 1;
    margin-top: 0.5rem;
    margin-bottom: 0.05rem;
}

.pick-date input {
    margin: 0;
    font-family: inherit;
    font-size: large;
    width: 100%;
    height: 97%;
    border: 0.15rem gray solid;
    border-radius: 0.25rem;
    padding: 0.5rem;   
}

.pick-date input:active, .pick-date input:focus-visible {
    border: 0.15rem gray solid;
    border-radius: 0.25rem;
    outline: none;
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
    width: 100%;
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