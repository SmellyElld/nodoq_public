<script setup>
import BookingComponentTest from '@/components/BookingComponentTest.vue';
import { useBookingsStore } from '@/stores/bookingsStore';
import { useResourcesStore } from '@/stores/resourcesStore';
import { useUserStore } from '@/stores/userStore';
</script>

<!--
<template>
    <button @click="console.log(useResourcesStore().getResources())">Get resources</button>
    <button @click="console.log(useResourcesStore().newResource({
        name: 'Bastu 25',
        price: 0,
        bookingTimeMin: '00:30:00',
        bookingTimeMax: '01:00:00',
        bookingInterval: '00:05:00',
        maxBookings: null,
    }))">New resource</button>
    <button @click="console.log(useResourcesStore().updateResource(50, {
        maxBookings: -1,
    }))">Update resource</button>
    <button @click="console.log(useResourcesStore().deleteResource(1))">Delete resource</button>
    <br>
    <button @click="console.log(useBookingsStore().getBookings('','2020-01-01T00:00:00+00:00', '2025-03-13T08:32:00+00:00'))">Get bookings</button>
    <button @click="console.log(useBookingsStore().getBookings(75))">Get booking</button>
    <button @click="() => {
        useResourcesStore().getResources(2)
            .then((resource) => {
                useBookingsStore().newBooking({
                    resourceId: 4,
                    dateFrom: '2025-03-14T10:32:00+00:00',
                    dateTo: '2025-03-14T11:32:00+00:00',
                    }, resource)
                    .then((data) => {
                        console.log(data);
                    })
            })

    }">new Booking</button>
        <button @click="() => {
        useResourcesStore().getResources(4)
            .then((resource) => {
                useBookingsStore().updateBooking(6, {
                    resourceId: 4,
                    dateFrom: '2025-03-14T10:32:00+00:00',
                    dateTo: '2025-03-14T11:32:00+00:00',
                    }, resource)
                    .then((data) => {
                        console.log(data);
                    })
            })

    }">update Booking</button>
    <button @click="console.log(useBookingsStore().removeBooking(76))">Delete booking</button>
    <button @click="useUserStore().newUser({
        firstname: 'Johan',
        lastname: 'Svensson',
        email: 'johan.svensson@gmail.com',
        password: 'Abcd1234',
        apartment: '33 öst',
        role: 'luser'
    }).then((data) => console.log(data));
    ">New user</button>
        <button @click="useUserStore().updateUser({
        firstname: 'Johan',
        lastname: 'Svensson',
        email: 'johan.svensson@gmail.com',
        password: 'Abcd1234',
        apartment: '33 öst',
        role: 'user'
    }, 13).then((data) => console.log(data));
    ">Update user</button>
    <button @click="useUserStore().getUsers().then((data) => console.log(data))">Get users</button>
    <button @click="useUserStore().deleteUser(13).then((data) => console.log(data))">Delete user</button>
    <button @click="useUserStore().setCurrentUserPassword('Abcd1234').then((data) => console.log(data))">Set current user's password</button>
</template>
-->

<template>
    <BookingComponentTest />
</template>
<style scoped>

</style>-