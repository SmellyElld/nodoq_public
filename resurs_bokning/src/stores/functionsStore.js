import { defineStore } from 'pinia';

export const useFunctionsStore = defineStore('functions', () => {

    function isValidISO8601WithTimezone(dateString) {
        const date = new Date(dateString);
        return !isNaN(date.getTime()) && dateString.includes("+");      
    }

    function isValidTime(time) {
        const regex = /^\d+:(?:[0-5]\d):(?:[0-5]\d)$/;
        return regex.test(time);
    }

    function timeToSec(time) {
        let timeArr = time.split(':');
        return timeArr[0]*3600 + timeArr[1]*60 + timeArr[2];
    }

    function validateEmail(email) {
        const regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        return regex.test(email);
    }

    return {
        isValidISO8601WithTimezone,
        isValidTime,
        timeToSec,
        validateEmail,
    };
});