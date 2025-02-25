<script setup>
import { ref, watchEffect, watch } from 'vue';

const props = defineProps(['from', 'to', 'selected']);
const emits = defineEmits(['selected']);
const selectedDate = ref(props.selected ? new Date(props.selected.split('-')[0], props.selected.split('-')[1] - 1, props.selected.split('-')[2]) : new Date(new Date().getFullYear(), new Date().getMonth(), new Date().getDate()));
const date = ref({
    date: selectedDate.value,
    year: selectedDate.value.getFullYear(),
    month: selectedDate.value.getMonth(),
    days: new Date(selectedDate.value.getFullYear(), selectedDate.value.getMonth() + 1, 0).getDate(),
    firstweekDay: getWeekDay(new Date(selectedDate.value.getFullYear(), selectedDate.value.getMonth()))
});

const calender = ref([]);
const months = ref([
    'Januari',
    'Februari',
    'Mars',
    'April',
    'Maj',
    'Juni',
    'Juli',
    'Augusti',
    'September',
    'Oktober',
    'November',
    'December'
]);
const days = ref([
    'Måndag',
    'Tisdag',
    'Onsdag',
    'Torsdag',
    'Fredag',
    'Lördag',
    'Söndag'
]);

function setDate(dateStr) {
    console.log('setDate called!')
    if (new Date(dateStr).getTime() + 86400000 > new Date(props.from || '1970-01-01').getTime() && new Date(dateStr).getTime() < new Date(props.to || '9999-01-01').getTime()) {
        date.value = {
        date: new Date(dateStr),
        year: new Date(dateStr).getFullYear(),
        month: new Date(dateStr).getMonth(),
        days: new Date(new Date(dateStr).getFullYear(), new Date(dateStr).getMonth() + 1, 0).getDate(),
        firstweekDay: getWeekDay(new Date(new Date(dateStr).getFullYear(), new Date(dateStr).getMonth()))
        }
        return true;
    }
    return false;
}

function getWeekDay(date) {
    let weekday = date.getDay()
    if (weekday === 0) {
        return 6;
    } else {
        return weekday - 1;
    }
}

function isDateOutOfScope(day, week) {
    if (day === '') {
        if (week[0] === '') {
            return new Date(date.value.year, date.value.month, 1).getTime() - 86400000 < new Date(props.from || '1970-01-01').getTime();
        } else {
            return new Date(date.value.year, date.value.month, date.value.days).getTime() + 86400000 > new Date(props.to || '9999-01-01').getTime();
        }
    } else {
        return (new Date(date.value.year, date.value.month, day + 1).getTime() < new Date(props.from || '1970-01-01').getTime()) || (new Date(date.value.year, date.value.month, day).getTime() > new Date(props.to || '9999-01-01').getTime());
    }
}

watch(props, () => {
    console.log('watch props called!');
    calender.value = [];
    selectedDate.value = new Date(props.selected.split('-')[0], props.selected.split('-')[1] - 1, props.selected.split('-')[2]);
    console.log(selectedDate.value, props);
    date.value = {
        date: selectedDate.value,
        year: selectedDate.value.getFullYear(),
        month: selectedDate.value.getMonth(),
        days: new Date(selectedDate.value.getFullYear(), selectedDate.value.getMonth() + 1, 0).getDate(),
        firstweekDay: getWeekDay(new Date(selectedDate.value.getFullYear(), selectedDate.value.getMonth()))
    };
});

watchEffect(() => {
    calender.value = [];
    let weekNum = 0;
    let daysLeft = date.value.days;

    while (daysLeft > 0) {
        let week = []
        for (let i=0; i < days.value.length; i++) {
            if ((i >= date.value.firstweekDay || weekNum !== 0) && daysLeft > 0) {
                week.push(date.value.days - (daysLeft - 1));
                daysLeft --;
            } else {
                week.push('');
            }
        }
        calender.value.push(week);
        weekNum ++;
    }
});
</script>

<template>
    <div class="calenderContainer month">
        <div class="month">
            <div class="calenderNav">
                <div id="goBackButton" @click="setDate(new Date(date.year, date.month - 1, new Date(new Date(date.date).getFullYear(), date.month, 0).getDate()))">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8"/>
                    </svg>
                </div>
                <h3>{{ months[date.month] }} {{ date.year }}</h3>
                <div id="goForwardButton" @click="setDate(new Date(date.year, date.month + 1, 1))">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
                    </svg>
                </div>
            </div>
            <div class="calender">
                <ul class="calenderHead">
                    <li v-for="day in days" :key="day">{{ day.slice(0,3) }}</li>
                </ul>
                <ul class="month">
                    <li v-for="week in calender" :key="week">
                        <ul class="week">
                            <li v-for="day in week" :key="day" 
                                :class="{
                                    'outOfScope': day === '', 
                                    'calenderDay': true, 
                                    'selected': selectedDate.getTime() === new Date(date.year, date.month, day).getTime() && day !== '', 
                                    'dateOutOfScope': isDateOutOfScope(day, week),
                                }" 
                                @click="() => {
                                    if(day !== ''){
                                        if (setDate(new Date(date.year, date.month, day))) {
                                            selectedDate = new Date(date.year, date.month, day);
                                            console.log('selectedDate got set!', date, day, selectedDate.toLocaleDateString());
                                        }
                                    }
                                }"><div>{{ day }}</div>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</template>

<style scoped>
    .calenderContainer {
        user-select: none;
        outline: 0.1em rgb(66, 100, 134) solid;
        border-radius: 0.5em;
        padding: 0.5em;
        margin: auto;
    }
    ul {
        padding: 0;
        margin: 0;
        list-style-type: none;
    }
    .calenderNav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 0.2em;
        margin-bottom: 1em;
    }
    .calenderNav div {
        cursor: pointer;
        width: 2em;
        height: 2em;
        aspect-ratio: 1/1;
        margin-left: 1em;
        margin-right: 1em;
    }
    .calenderNav svg {
        fill: black;
    }
    .calenderNav h3 {
        cursor: pointer;
        padding: 0.5em;
        padding-left: 0.8em;
        padding-right: 0.8em;
        margin: 0;
        border-radius: 0.3em;
    }
    .calenderNav h3:hover {
        outline: 0.05em rgb(66, 100, 134) solid;
    }
    ul.calenderHead {
        display: flex;
        justify-content: center;
        cursor: default;
        user-select: none;
    }
    ul.calenderHead li {
        width: 100%;
        font-weight: bold;
    }
    ul.month {
        display: flex;
        flex-direction: column;
    }
    ul.week {
        display: flex;
        justify-content: center;
    }
    ul.week li {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        aspect-ratio: 1 / 1;
    }
    li.calenderDay div {
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 100%;
        width: 80%;
        aspect-ratio: 1 / 1;
        user-select: none;
        transition: all 0.1s cubic-bezier(0.075, 0.82, 0.165, 1), box-shadow 0.3s cubic-bezier(0.075, 0.82, 0.165, 1);
    }
    li.calenderDay:not(.outOfScope):not(.dateOutOfScope) div:hover, ul.calenderMonths li:not(.outOfScope):not(.dateOutOfScope) div:hover{
        outline: 0.1em rgb(66, 100, 134) solid;
        background-color: rgb(248, 253, 255);
        user-select: none;
        cursor: pointer;
        box-shadow: 0 0.1em 0.4em rgba(0, 0, 0, 0.329);
    }
    li.calenderDay.selected div {
    outline: 0.1em #424242 solid;
    box-shadow: 0 0.1em 0.4em rgba(0, 0, 0, 0.329);
    background-color: #f0b103; /* Adjust selected day background */

    }
    li.calenderDay.dateOutOfScope, .calenderMonths li.dateOutOfScope {
        background-color: rgba(128, 128, 128, 0.132);
        color:rgba(192, 192, 192, 0.53);
    }
    ul.calenderMonths {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        width: 100%;
    }
    ul.calenderMonths li {
        display: flex;
        justify-content: center;
        align-items: center;
        flex: 1 1 calc(33.33% - 10px);
        width: calc(33.33% - 10px);
        aspect-ratio: 1.6/1;
        box-sizing: border-box;
    }
    .calenderMonths li div {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 80%;
        height: 80%;
        border-radius: 0.8em;
        transition: all 0.1s cubic-bezier(0.075, 0.82, 0.165, 1), box-shadow cubic-bezier(0.455, 0.03, 0.515, 0.955) cubic-bezier(0.075, 0.82, 0.165, 1);
    }
    .calender {
        border-radius: 0.5em;
        overflow: hidden;
    }
</style>